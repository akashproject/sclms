<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Institute\Concerns\ResolvesInstituteContext;
use App\Http\Requests\Institute\StoreChapterRequest;
use App\Http\Requests\Institute\UpdateChapterRequest;
use App\Models\Chapter;
use App\Models\Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ChapterController extends Controller
{
    use ResolvesInstituteContext;

    /**
     * Store a newly created PDF or Video chapter under the given module.
     */
    public function create(StoreChapterRequest $request, mixed $institute, ?string $uuid = null): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $moduleUuid = $uuid ?: (string) $request->route('uuid');

        $module = Module::where('uuid', $moduleUuid)
            ->where('institute_id', $instituteId)
            ->firstOrFail();

        $validated = $request->validated();
        $defaultOrder = ((int) ($module->chapters()->max('order') ?? 0)) + 1;

        $payload = $this->buildChapterPayload(
            $validated,
            $module->id,
            $defaultOrder,
            $request->file('content_file'),
            $request->file('thumbnail_image'),
        );

        Chapter::create($payload);

        return $this->redirectAfterChapterAction($request, $subdomainParam, $module->uuid, 'Chapter added successfully.');
    }

    /**
     * Update an existing chapter inside the institute.
     */
    public function update(UpdateChapterRequest $request, mixed $institute, ?string $uuid = null): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $chapterUuid = $uuid ?: (string) $request->route('uuid');

        $chapter = $this->findInstituteChapter($chapterUuid, $instituteId);
        $moduleUuid = (string) $chapter->module?->uuid;
        $validated = $request->validated();

        $payload = $this->buildChapterPayload(
            $validated,
            $chapter->module_id,
            $chapter->order,
            $request->file('content_file'),
            $request->file('thumbnail_image'),
            $chapter,
        );

        $chapter->update($payload);

        return $this->redirectAfterChapterAction($request, $subdomainParam, $moduleUuid, 'Chapter updated successfully.');
    }

    /**
     * Soft delete a chapter inside the institute.
     */
    public function delete(Request $request, mixed $institute, ?string $uuid = null): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $chapterUuid = $uuid ?: (string) $request->route('uuid');

        $chapter = $this->findInstituteChapter($chapterUuid, $instituteId);
        $moduleUuid = (string) $chapter->module?->uuid;

        $chapter->delete();

        return $this->redirectAfterChapterAction($request, $subdomainParam, $moduleUuid, 'Chapter deleted successfully.');
    }

    /**
     * Locate a chapter whose parent module belongs to the active institute.
     */
    private function findInstituteChapter(string $uuid, int $instituteId): Chapter
    {
        return Chapter::with('module')
            ->where('uuid', $uuid)
            ->whereHas('module', fn ($query) => $query->where('institute_id', $instituteId))
            ->firstOrFail();
    }

    /**
     * Build sanitized attributes for a PDF or Video chapter and store uploaded media cleanly.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildChapterPayload(
        array $validated,
        int $moduleId,
        int $fallbackOrder,
        ?UploadedFile $uploadedFile = null,
        ?UploadedFile $thumbnailFile = null,
        ?Chapter $existing = null
    ): array {
        $type = (string) $validated['type'];
        $contentPath = $existing?->content_path;
        $thumbnailPath = $existing?->thumbnail_image;
        $videoUrl = null;
        if ($type === Chapter::TYPE_VIDEO) {
            $videoUrl = array_key_exists('video_url', $validated)
                ? $validated['video_url']
                : $existing?->video_url;
        }

        if ($existing !== null && $existing->type !== $type) {
            if (! $uploadedFile instanceof UploadedFile) {
                $this->deleteStoredFile($existing->content_path);
                $contentPath = null;
            }
        }

        if ($uploadedFile instanceof UploadedFile) {
            $this->deleteStoredFile($existing?->content_path);
            $directory = $type === Chapter::TYPE_PDF ? 'chapters/pdfs' : 'chapters/videos';
            $storedPath = $uploadedFile->store($directory, 'public');
            $contentPath = '/storage/'.$storedPath;
        }

        if ($thumbnailFile instanceof UploadedFile) {
            $this->deleteStoredFile($existing?->thumbnail_image);
            $storedThumbnail = $thumbnailFile->store('chapters/thumbnails', 'public');
            $thumbnailPath = '/storage/'.$storedThumbnail;
        }

        $description = array_key_exists('description', $validated)
            ? $validated['description']
            : $existing?->description;

        return [
            'module_id' => $moduleId,
            'title' => (string) $validated['title'],
            'type' => $type,
            'description' => $description,
            'thumbnail_image' => $thumbnailPath,
            'content_path' => $contentPath,
            'video_url' => $videoUrl,
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'order' => isset($validated['order']) ? (int) $validated['order'] : $fallbackOrder,
            'is_preview' => (bool) ($validated['is_preview'] ?? false),
        ];
    }

    /**
     * Remove a previously stored local public disk chapter file if present.
     */
    private function deleteStoredFile(?string $publicPath): void
    {
        if (! empty($publicPath) && str_starts_with($publicPath, '/storage/')) {
            Storage::disk('public')->delete(substr($publicPath, 9));
        }
    }

    /**
     * Redirect safely back to either the originating course curriculum tab or module chapters view.
     */
    private function redirectAfterChapterAction(
        Request $request,
        string $subdomainParam,
        string $moduleUuid,
        string $message
    ): RedirectResponse {
        $returnTo = (string) $request->input('return_to', '');

        if ($returnTo !== '') {
            $isRelative = str_starts_with($returnTo, '/') && ! str_starts_with($returnTo, '//');
            $parsedHost = parse_url($returnTo, PHP_URL_HOST);

            if ($isRelative || ($parsedHost !== null && $parsedHost === $request->getHost())) {
                return redirect()->to($returnTo)->with('success', $message);
            }
        }

        return redirect()
            ->route('institute-view-module', ['institute' => $subdomainParam, 'uuid' => $moduleUuid, 'tab' => 'chapters'])
            ->with('success', $message);
    }
}
