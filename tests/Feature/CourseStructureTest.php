<?php

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Institute;
use App\Models\Module;
use App\Models\User;
use Database\Seeders\AccountsCourseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->institute = Institute::create([
        'name' => 'Apex Learning',
        'subdomain' => 'apex',
    ]);

    $this->otherInstitute = Institute::create([
        'name' => 'Other Academy',
        'subdomain' => 'other',
    ]);

    Role::firstOrCreate(['name' => 'super-admin']);
    Role::firstOrCreate(['name' => 'institute-admin']);

    $this->instituteAdmin = User::factory()->create([
        'institute_id' => $this->institute->id,
    ]);
    $this->instituteAdmin->assignRole('institute-admin');

    $this->superAdmin = User::factory()->create(['institute_id' => null]);
    $this->superAdmin->assignRole('super-admin');
});

test('one course can have multiple ordered modules within the same institute', function () {
    $moduleOne = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Module 1: Fundamentals',
    ]);
    $moduleTwo = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Module 2: Practice',
    ]);
    $foreignModule = Module::factory()->create([
        'institute_id' => $this->otherInstitute->id,
        'title' => 'Foreign Module',
    ]);

    $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-course', [
            'title' => 'Complete Finance Diploma',
            'code' => 'FIN-100',
            'course_type' => Course::TYPE_MULTI_MODULE,
            'module_ids' => [$moduleTwo->id, $moduleOne->id],
            'status' => 'published',
        ])
        ->assertRedirect(route('institute-courses', ['institute' => 'apex']));

    $course = Course::where('code', 'FIN-100')->first();
    expect($course)->not->toBeNull()
        ->and($course->course_type)->toBe(Course::TYPE_MULTI_MODULE)
        ->and($course->modules()->count())->toBe(2)
        ->and($course->modules->pluck('id')->all())->toBe([$moduleTwo->id, $moduleOne->id]);

    // Update module order via curriculum action
    $this->actingAs($this->instituteAdmin)
        ->put("http://apex.sclms.local/courses/{$course->uuid}/module-order", [
            'module_id' => $moduleOne->id,
            'order' => 0,
        ])
        ->assertRedirect();

    $course->refresh();
    expect($course->modules->pluck('id')->all())->toBe([$moduleOne->id, $moduleTwo->id]);

    // Cannot attach foreign institute module
    $this->actingAs($this->superAdmin)
        ->post("http://apex.sclms.local/courses/{$course->uuid}/attach-module", [
            'module_id' => $foreignModule->id,
        ])
        ->assertSessionHasErrors('module_id');

    // Create & attach third module inline from course curriculum
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/courses/{$course->uuid}/create-module", [
            'title' => 'Module 3: Capstone',
            'code' => 'MOD-CAP',
            'status' => 'active',
        ])
        ->assertRedirect();

    $course->refresh();
    expect($course->modules()->count())->toBe(3);

    // Detach removes link without deleting reusable module
    $this->actingAs($this->instituteAdmin)
        ->delete("http://apex.sclms.local/courses/{$course->uuid}/detach-module", [
            'module_id' => $moduleTwo->id,
        ])
        ->assertRedirect();

    expect($course->modules()->count())->toBe(2)
        ->and(Module::find($moduleTwo->id))->not->toBeNull();
});

test('every active module is globally active as a single-module course without an opt-in toggle', function () {
    // Module views no longer expose opt-in standalone toggle
    $this->actingAs($this->instituteAdmin)
        ->get('http://apex.sclms.local/add-module')
        ->assertSuccessful()
        ->assertDontSee('Offer this single Module as a standalone Course');

    $response = $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-module', [
            'code' => 'MOD-SOLO',
            'title' => 'GST Return Mastery',
            'description' => 'Focused GST e-filing training module.',
            'status' => 'active',
            'standalone_price' => '199.00',
            'standalone_status' => 'published',
        ]);

    $module = Module::where('code', 'MOD-SOLO')->first();
    expect($module)->not->toBeNull();

    $response->assertRedirect(route('institute-view-module', [
        'institute' => 'apex',
        'uuid' => $module->uuid,
        'tab' => 'chapters',
    ]));

    $course = $module->standaloneCourse;
    expect($course)->not->toBeNull()
        ->and($course->course_type)->toBe(Course::TYPE_SINGLE_MODULE)
        ->and($course->title)->toBe('GST Return Mastery')
        ->and((float) $course->price)->toBe(199.0)
        ->and($course->status)->toBe('published')
        ->and($course->modules->pluck('id')->all())->toBe([$module->id]);

    // Deactivating module sets its single-module course to draft, re-activating restores published status
    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/update-module', [
            'uuid' => $module->uuid,
            'code' => 'MOD-SOLO',
            'title' => 'GST Return Mastery',
            'status' => 'inactive',
            'standalone_price' => '199.00',
            'standalone_status' => 'published',
        ])
        ->assertRedirect();

    $course->refresh();
    expect($course->status)->toBe('draft');

    // Deleting and restoring module syncs standalone course soft-delete state
    $this->actingAs($this->instituteAdmin)
        ->delete('http://apex.sclms.local/delete-module', ['uuid' => $module->uuid])
        ->assertRedirect();

    $this->assertSoftDeleted('modules', ['id' => $module->id]);
    $this->assertSoftDeleted('courses', ['id' => $course->id]);

    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/restore-module', ['uuid' => $module->uuid])
        ->assertRedirect();

    $this->assertNotSoftDeleted('modules', ['id' => $module->id]);
    $this->assertNotSoftDeleted('courses', ['id' => $course->id]);
});

test('single-module course creation auto-provisions one module and enforces single-module limit', function () {
    $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-course', [
            'title' => 'Excel Crash Course',
            'code' => 'XLS-101',
            'course_type' => Course::TYPE_SINGLE_MODULE,
            'status' => 'published',
        ])
        ->assertRedirect(route('institute-courses', ['institute' => 'apex']));

    $course = Course::where('code', 'XLS-101')->first();
    expect($course)->not->toBeNull()
        ->and($course->isSingleModule())->toBeTrue()
        ->and($course->modules()->count())->toBe(1);

    $secondModule = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Extra Module',
    ]);

    // Cannot attach or create a second module while course_type is single_module
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/courses/{$course->uuid}/attach-module", [
            'module_id' => $secondModule->id,
        ])
        ->assertSessionHasErrors('module_id');

    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/courses/{$course->uuid}/create-module", [
            'title' => 'Unauthorized Second Module',
            'status' => 'active',
        ])
        ->assertSessionHasErrors('title');

    expect($course->modules()->count())->toBe(1);

    // Switching course to multi_module enables attaching multiple modules, and switching back with >1 fails
    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/update-course', [
            'uuid' => $course->uuid,
            'title' => 'Excel Mastery Multi',
            'course_type' => Course::TYPE_MULTI_MODULE,
            'status' => 'published',
        ])
        ->assertRedirect(route('institute-courses', ['institute' => 'apex']));

    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/courses/{$course->uuid}/attach-module", [
            'module_id' => $secondModule->id,
        ])
        ->assertRedirect();

    expect($course->modules()->count())->toBe(2);

    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/update-course', [
            'uuid' => $course->uuid,
            'title' => 'Excel Mastery Multi',
            'course_type' => Course::TYPE_SINGLE_MODULE,
            'status' => 'published',
        ])
        ->assertSessionHasErrors('course_type');
});

test('module can have multiple ordered chapters that can be ONLY PDF or Video', function () {
    Storage::fake('public');

    $module = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Core Accounting',
    ]);

    $pdfFile = UploadedFile::fake()->create('chapter-notes.pdf', 512, 'application/pdf');
    $videoFile = UploadedFile::fake()->create('demo-lecture.mp4', 1024, 'video/mp4');

    // Add PDF chapter
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Chapter 1: PDF Handout',
            'type' => Chapter::TYPE_PDF,
            'content_file' => $pdfFile,
            'duration_minutes' => 15,
            'order' => 1,
            'is_preview' => '1',
        ])
        ->assertRedirect();

    // Add Video URL chapter
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Chapter 2: Live Recording',
            'type' => Chapter::TYPE_VIDEO,
            'video_url' => 'https://videos.example.com/lesson-2.mp4',
            'duration_minutes' => 45,
            'order' => 2,
        ])
        ->assertRedirect();

    // Add Uploaded Video file chapter
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Chapter 3: Uploaded MP4',
            'type' => Chapter::TYPE_VIDEO,
            'content_file' => $videoFile,
            'order' => 3,
        ])
        ->assertRedirect();

    $chapters = $module->chapters()->get();
    expect($chapters)->toHaveCount(3)
        ->and($chapters[0]->isPdf())->toBeTrue()
        ->and($chapters[0]->is_preview)->toBeTrue()
        ->and($chapters[1]->isVideo())->toBeTrue()
        ->and($chapters[1]->video_url)->toBe('https://videos.example.com/lesson-2.mp4')
        ->and($chapters[2]->isVideo())->toBeTrue()
        ->and($chapters[2]->content_path)->not->toBeNull();

    Storage::disk('public')->assertExists(str_replace('/storage/', '', (string) $chapters[0]->content_path));
    Storage::disk('public')->assertExists(str_replace('/storage/', '', (string) $chapters[2]->content_path));

    // Update chapter: switch PDF chapter to Video removes old stored PDF
    $oldPdfRelative = str_replace('/storage/', '', (string) $chapters[0]->content_path);
    $this->actingAs($this->instituteAdmin)
        ->put("http://apex.sclms.local/chapters/{$chapters[0]->uuid}", [
            'title' => 'Chapter 1: Converted Video',
            'type' => Chapter::TYPE_VIDEO,
            'video_url' => 'https://videos.example.com/chapter-1.mp4',
            'order' => 1,
        ])
        ->assertRedirect();

    $chapters[0]->refresh();
    expect($chapters[0]->isVideo())->toBeTrue()
        ->and($chapters[0]->content_path)->toBeNull()
        ->and($chapters[0]->video_url)->toBe('https://videos.example.com/chapter-1.mp4');
    Storage::disk('public')->assertMissing($oldPdfRelative);

    // Delete chapter soft-deletes it
    $this->actingAs($this->instituteAdmin)
        ->delete("http://apex.sclms.local/chapters/{$chapters[1]->uuid}")
        ->assertRedirect();

    $this->assertSoftDeleted('chapters', ['id' => $chapters[1]->id]);
});

test('chapters reject any format other than PDF or Video and reject mismatched uploads', function (string $invalidType) {
    $module = Module::factory()->create([
        'institute_id' => $this->institute->id,
    ]);

    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Unsupported Format Chapter',
            'type' => $invalidType,
        ])
        ->assertSessionHasErrors('type');
})->with(['text', 'audio', 'quiz', 'image', 'html']);

test('chapters enforce strict PDF and Video media validation rules', function () {
    Storage::fake('public');

    $module = Module::factory()->create([
        'institute_id' => $this->institute->id,
    ]);

    // PDF chapter without PDF file fails
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Missing PDF',
            'type' => Chapter::TYPE_PDF,
        ])
        ->assertSessionHasErrors('content_file');

    // PDF chapter given an mp4 file or video_url fails
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Wrong File For PDF',
            'type' => Chapter::TYPE_PDF,
            'content_file' => UploadedFile::fake()->create('clip.mp4', 200, 'video/mp4'),
            'video_url' => 'https://example.com/video.mp4',
        ])
        ->assertSessionHasErrors(['content_file', 'video_url']);

    // Video chapter without video URL or video file fails
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Empty Video',
            'type' => Chapter::TYPE_VIDEO,
        ])
        ->assertSessionHasErrors('video_url');

    // Video chapter given a PDF file fails
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Wrong PDF For Video',
            'type' => Chapter::TYPE_VIDEO,
            'content_file' => UploadedFile::fake()->create('doc.pdf', 200, 'application/pdf'),
        ])
        ->assertSessionHasErrors('content_file');
});

test('cannot manage modules or chapters belonging to another institute', function () {
    $foreignModule = Module::factory()->create([
        'institute_id' => $this->otherInstitute->id,
    ]);

    $foreignChapter = Chapter::factory()->create([
        'module_id' => $foreignModule->id,
    ]);

    $this->actingAs($this->superAdmin)
        ->get("http://apex.sclms.local/view-module/{$foreignModule->uuid}")
        ->assertNotFound();

    $this->actingAs($this->superAdmin)
        ->post("http://apex.sclms.local/modules/{$foreignModule->uuid}/chapters", [
            'title' => 'Cross Tenant Chapter',
            'type' => Chapter::TYPE_VIDEO,
            'video_url' => 'https://example.com/hack.mp4',
        ])
        ->assertNotFound();

    $this->actingAs($this->superAdmin)
        ->delete("http://apex.sclms.local/chapters/{$foreignChapter->uuid}")
        ->assertNotFound();
});

test('course curriculum and module Blade views render cleanly with chapters', function () {
    $module = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Tally Prime Basics',
        'code' => 'MOD-TP-1',
    ]);

    $chapter = Chapter::factory()->pdf()->create([
        'module_id' => $module->id,
        'title' => 'GST Cheat Sheet PDF',
        'order' => 1,
    ]);

    $course = Course::factory()->create([
        'institute_id' => $this->institute->id,
        'course_type' => Course::TYPE_MULTI_MODULE,
        'title' => 'Master Tally & GST',
        'code' => 'CRS-TP',
    ]);
    $course->modules()->attach($module->id, ['order' => 1]);

    $this->actingAs($this->instituteAdmin)
        ->get('http://apex.sclms.local/modules')
        ->assertSuccessful()
        ->assertSee('Tally Prime Basics')
        ->assertSee('1 Chapter');

    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/view-module/{$module->uuid}?tab=chapters")
        ->assertSuccessful()
        ->assertSee($chapter->title)
        ->assertSee('PDF');

    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/view-course/{$course->uuid}?tab=curriculum")
        ->assertSuccessful()
        ->assertSee('Master Tally & GST')
        ->assertSee('Tally Prime Basics')
        ->assertSee('GST Cheat Sheet PDF');
});

test('accounts course seeder idempotently seeds accounts course with excel, tally, gst, and sap modules and chapters', function () {
    Storage::fake('public');

    $this->seed(AccountsCourseSeeder::class);
    $this->seed(AccountsCourseSeeder::class);

    $accountsCourse = Course::where('institute_id', $this->institute->id)
        ->where('code', 'CRS-ACCOUNTS')
        ->first();

    expect($accountsCourse)->not->toBeNull()
        ->and($accountsCourse->title)->toBe('Accounts Course')
        ->and($accountsCourse->course_type)->toBe(Course::TYPE_MULTI_MODULE)
        ->and($accountsCourse->modules->pluck('title')->all())->toBe([
            'Advance Excel',
            'Tally',
            'GST',
            'SAP',
        ]);

    // Each module also exists as an active standalone Single-Module Course
    foreach (['MOD-ADV-EXCEL', 'MOD-TALLY', 'MOD-GST', 'MOD-SAP'] as $moduleCode) {
        $module = Module::where('institute_id', $this->institute->id)->where('code', $moduleCode)->first();
        expect($module)->not->toBeNull()
            ->and($module->chapters()->whereIn('type', [Chapter::TYPE_PDF, Chapter::TYPE_VIDEO])->count())->toBe(4)
            ->and($module->chapters()->whereNotIn('type', [Chapter::TYPE_PDF, Chapter::TYPE_VIDEO])->count())->toBe(0)
            ->and($module->standaloneCourse)->not->toBeNull()
            ->and($module->standaloneCourse->course_type)->toBe(Course::TYPE_SINGLE_MODULE);
    }
});

test('chapters support description and thumbnail image upload, display, replacement, and validation', function () {
    Storage::fake('public');

    $module = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Financial Modeling',
    ]);

    $course = Course::factory()->create([
        'institute_id' => $this->institute->id,
        'course_type' => Course::TYPE_MULTI_MODULE,
        'title' => 'Corporate Finance',
    ]);
    $course->modules()->attach($module->id, ['order' => 1]);

    $firstThumb = UploadedFile::fake()->image('chapter-thumb-1.jpg', 320, 180);

    // Create chapter with description and thumbnail image
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Valuation Walkthrough',
            'type' => Chapter::TYPE_VIDEO,
            'video_url' => 'https://videos.example.com/valuation.mp4',
            'description' => 'Step-by-step DCF model overview.',
            'thumbnail_image' => $firstThumb,
            'order' => 1,
        ])
        ->assertRedirect();

    $chapter = Chapter::where('module_id', $module->id)->firstOrFail();
    expect($chapter->description)->toBe('Step-by-step DCF model overview.')
        ->and($chapter->thumbnail_image)->toStartWith('/storage/chapters/thumbnails/');

    $firstThumbRelative = substr((string) $chapter->thumbnail_image, 9);
    Storage::disk('public')->assertExists($firstThumbRelative);

    // Both module view and course curriculum view render thumbnail and description
    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/view-module/{$module->uuid}?tab=chapters")
        ->assertSuccessful()
        ->assertSee('Step-by-step DCF model overview.')
        ->assertSee((string) $chapter->thumbnail_image, false)
        ->assertSee('name="thumbnail_image"', false);

    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/view-course/{$course->uuid}?tab=curriculum")
        ->assertSuccessful()
        ->assertSee('Step-by-step DCF model overview.')
        ->assertSee((string) $chapter->thumbnail_image, false);

    // Update description only keeps existing thumbnail intact
    $this->actingAs($this->instituteAdmin)
        ->put("http://apex.sclms.local/chapters/{$chapter->uuid}", [
            'title' => 'Valuation Walkthrough Updated',
            'type' => Chapter::TYPE_VIDEO,
            'video_url' => 'https://videos.example.com/valuation.mp4',
            'description' => 'Updated DCF summary.',
        ])
        ->assertRedirect();

    $chapter->refresh();
    expect($chapter->description)->toBe('Updated DCF summary.')
        ->and($chapter->thumbnail_image)->toBe('/storage/'.$firstThumbRelative);
    Storage::disk('public')->assertExists($firstThumbRelative);

    // Replace thumbnail deletes previous file from disk
    $secondThumb = UploadedFile::fake()->image('chapter-thumb-2.png', 320, 180);

    $this->actingAs($this->instituteAdmin)
        ->put("http://apex.sclms.local/chapters/{$chapter->uuid}", [
            'title' => 'Valuation Walkthrough Updated',
            'type' => Chapter::TYPE_VIDEO,
            'video_url' => 'https://videos.example.com/valuation.mp4',
            'description' => 'Final DCF summary.',
            'thumbnail_image' => $secondThumb,
        ])
        ->assertRedirect();

    $chapter->refresh();
    $secondThumbRelative = substr((string) $chapter->thumbnail_image, 9);
    Storage::disk('public')->assertMissing($firstThumbRelative);
    Storage::disk('public')->assertExists($secondThumbRelative);

    // Invalid non-image file is rejected on thumbnail_image
    $this->actingAs($this->instituteAdmin)
        ->post("http://apex.sclms.local/modules/{$module->uuid}/chapters", [
            'title' => 'Invalid Thumbnail Chapter',
            'type' => Chapter::TYPE_VIDEO,
            'video_url' => 'https://videos.example.com/bad-thumb.mp4',
            'thumbnail_image' => UploadedFile::fake()->create('not-an-image.pdf', 100, 'application/pdf'),
        ])
        ->assertSessionHasErrors('thumbnail_image');
});

test('tinymce editor script and description editor class render across admin and institute panels and persist rich text', function () {
    $module = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Taxation & GST',
        'description' => '<p>Initial <strong>GST</strong> syllabus.</p>',
    ]);

    $chapter = Chapter::factory()->create([
        'module_id' => $module->id,
        'title' => 'Input Tax Credit',
        'description' => '<p>Claiming <em>ITC</em> accurately.</p>',
    ]);

    $course = Course::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Chartered Bookkeeping',
    ]);
    $course->modules()->attach($module->id, ['order' => 0]);

    // Admin panel layouts include TinyMCE 5.10.0, shared init helper, and editor class on description fields
    $this->actingAs($this->superAdmin)
        ->get(route('admin-add-page'))
        ->assertSuccessful()
        ->assertSee('tinymce.min.js')
        ->assertSee('initTinyMceEditors')
        ->assertSee('class="form-control editor"', false)
        ->assertSee('id="description"', false);

    $this->actingAs($this->superAdmin)
        ->get(route('admin-add-menu'))
        ->assertSuccessful()
        ->assertSee('tinymce.min.js')
        ->assertSee('initTinyMceEditors')
        ->assertSee('editor')
        ->assertSee('id="description"', false);

    // Institute Module Add & View pages enable TinyMCE on module, add-chapter, and edit-chapter descriptions
    $this->actingAs($this->instituteAdmin)
        ->get('http://apex.sclms.local/add-module')
        ->assertSuccessful()
        ->assertSee('tinymce.min.js')
        ->assertSee('initTinyMceEditors')
        ->assertSee('shown.bs.tab')
        ->assertSee('shown.bs.collapse')
        ->assertSee('form-control editor', false);

    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/view-module/{$module->uuid}?tab=chapters")
        ->assertSuccessful()
        ->assertSee('tinymce.min.js')
        ->assertSee('initTinyMceEditors')
        ->assertSee("id=\"chapter-add-description-{$module->uuid}\"", false)
        ->assertSee("id=\"chapter-edit-description-{$chapter->uuid}\"", false)
        ->assertSee('Claiming ITC accurately.');

    // Institute Course Add & View pages enable TinyMCE on course and inline module descriptions
    $this->actingAs($this->instituteAdmin)
        ->get('http://apex.sclms.local/add-course')
        ->assertSuccessful()
        ->assertSee('tinymce.min.js')
        ->assertSee('initTinyMceEditors')
        ->assertSee('name="description"', false);

    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/view-course/{$course->uuid}?tab=curriculum")
        ->assertSuccessful()
        ->assertSee('tinymce.min.js')
        ->assertSee('initTinyMceEditors')
        ->assertSee("id=\"course-inline-module-description-{$course->uuid}\"", false)
        ->assertSee('Initial GST syllabus.');

    // Persisting HTML description on Module and Chapter saves cleanly and renders readable text
    $richModuleHtml = '<p>Updated <strong>Advanced GST</strong> module notes.</p>';
    $richChapterHtml = '<p>Revised <strong>GSTR-2B</strong> reconciliation guide.</p>';

    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/update-module', [
            'uuid' => $module->uuid,
            'title' => 'Taxation & GST',
            'status' => 'active',
            'description' => $richModuleHtml,
        ])
        ->assertRedirect();

    $this->actingAs($this->instituteAdmin)
        ->put("http://apex.sclms.local/chapters/{$chapter->uuid}", [
            'title' => 'Input Tax Credit',
            'type' => Chapter::TYPE_VIDEO,
            'video_url' => 'https://videos.example.com/itc.mp4',
            'description' => $richChapterHtml,
        ])
        ->assertRedirect();

    $module->refresh();
    $chapter->refresh();

    expect($module->description)->toBe($richModuleHtml)
        ->and($chapter->description)->toBe($richChapterHtml);

    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/view-module/{$module->uuid}?tab=chapters")
        ->assertSuccessful()
        ->assertSee('Revised GSTR-2B reconciliation guide.');

    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/view-course/{$course->uuid}?tab=curriculum")
        ->assertSuccessful()
        ->assertSee('Updated Advanced GST module notes.');
});
