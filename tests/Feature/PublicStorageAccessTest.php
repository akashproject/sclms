<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('public storage media files are accessible across main and subdomain hosts while dotfiles and missing paths return 404', function () {
    Storage::fake('public');

    $image = UploadedFile::fake()->image('thumb.jpg', 120, 120);
    $storedPath = $image->store('chapters/thumbnails', 'public');

    $this->get('/storage/'.$storedPath)
        ->assertOk();

    $this->get('http://icaeduskillls.sclms.local/storage/'.$storedPath)
        ->assertOk();

    // Hidden files and path traversal or nonexistent paths are blocked
    Storage::disk('public')->put('.gitignore', "*\n!.gitignore\n");

    $this->get('/storage/.gitignore')->assertNotFound();
    $this->get('/storage/../.env')->assertNotFound();
    $this->get('/storage/chapters/thumbnails/missing.jpg')->assertNotFound();
});

test('signed local private disk urls remain accessible through private-storage endpoint', function () {
    $path = 'private-docs/test-report-'.uniqid().'.txt';
    Storage::disk('local')->put($path, 'confidential');

    try {
        $signedUrl = Storage::disk('local')->temporaryUrl($path, now()->addMinutes(5));

        expect($signedUrl)->toContain('/private-storage/');
        $this->get($signedUrl)->assertOk();
    } finally {
        Storage::disk('local')->delete($path);
    }
});
