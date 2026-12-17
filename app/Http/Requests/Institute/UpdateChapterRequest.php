<?php

namespace App\Http\Requests\Institute;

use App\Models\Chapter;

class UpdateChapterRequest extends ChapterRequest
{
    /**
     * Resolve the existing chapter belonging to the active institute.
     */
    protected function existingChapter(): ?Chapter
    {
        $uuid = (string) $this->route('uuid');
        $instituteId = $this->resolveInstituteId();

        return Chapter::query()
            ->where('uuid', $uuid)
            ->whereHas('module', fn ($query) => $query->where('institute_id', $instituteId))
            ->first();
    }
}
