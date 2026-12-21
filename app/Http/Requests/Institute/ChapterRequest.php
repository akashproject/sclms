<?php

namespace App\Http\Requests\Institute;

use App\Http\Requests\Institute\Concerns\ResolvesRequestInstitute;
use App\Models\Chapter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class ChapterRequest extends FormRequest
{
    use ResolvesRequestInstitute;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Resolve the existing chapter when updating, if any.
     */
    protected function existingChapter(): ?Chapter
    {
        return null;
    }

    /**
     * Get the validation rules for creating or updating a module chapter.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $type = (string) $this->input('type');

        $fileRules = ['nullable', 'file'];
        if ($type === Chapter::TYPE_PDF) {
            $fileRules[] = 'mimes:pdf';
            $fileRules[] = 'max:20480';
        } elseif ($type === Chapter::TYPE_VIDEO) {
            $fileRules[] = 'mimes:mp4,webm,ogg,mov,m4v,avi';
            $fileRules[] = 'max:102400';
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(Chapter::ALLOWED_TYPES)],
            'description' => ['nullable', 'string'],
            'thumbnail_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'content_file' => $fileRules,
            'video_url' => ['nullable', 'url', 'max:500'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_preview' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Enforce strict PDF vs Video media rules on the chapter.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $type = (string) $this->input('type');
                if (! in_array($type, Chapter::ALLOWED_TYPES, true)) {
                    return;
                }

                $existing = $this->existingChapter();
                $hasUpload = $this->hasFile('content_file');
                $videoUrl = trim((string) $this->input('video_url', ''));

                if ($type === Chapter::TYPE_PDF) {
                    $hasExistingPdf = $existing !== null
                        && $existing->type === Chapter::TYPE_PDF
                        && ! empty($existing->content_path);

                    if (! $hasUpload && ! $hasExistingPdf) {
                        $validator->errors()->add('content_file', 'A PDF file is required for a PDF chapter.');
                    }

                    if ($videoUrl !== '') {
                        $validator->errors()->add('video_url', 'PDF chapters cannot accept a video URL. Only PDF content is allowed.');
                    }
                }

                if ($type === Chapter::TYPE_VIDEO) {
                    $hasExistingVideo = $existing !== null
                        && $existing->type === Chapter::TYPE_VIDEO
                        && (! empty($existing->content_path) || ! empty($existing->video_url));

                    if (! $hasUpload && $videoUrl === '' && ! $hasExistingVideo) {
                        $validator->errors()->add('video_url', 'Please provide a video URL or upload a video file.');
                    }
                }
            },
        ];
    }

    /**
     * Custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.in' => 'A chapter can only be of type PDF or Video.',
            'content_file.mimes' => $this->input('type') === Chapter::TYPE_PDF
                ? 'Only PDF files (.pdf) are allowed for PDF chapters.'
                : 'Only supported video files (mp4, webm, ogg, mov, m4v, avi) are allowed for Video chapters.',
        ];
    }
}
