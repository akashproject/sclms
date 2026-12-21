<script>
    if (! window.__chapterMediaToggleInitialized) {
        window.__chapterMediaToggleInitialized = true;

        function toggleChapterTypeFields(selectEl) {
            const targetId = selectEl.dataset.target;
            const container = targetId ? document.getElementById(targetId) : null;
            if (! container) {
                return;
            }

            const isPdf = selectEl.value === 'pdf';

            container.querySelectorAll('.chapter-pdf-group').forEach(function (group) {
                group.classList.toggle('d-none', ! isPdf);
                group.querySelectorAll('input, select, textarea').forEach(function (input) {
                    input.disabled = ! isPdf;
                });
            });

            container.querySelectorAll('.chapter-video-group').forEach(function (group) {
                group.classList.toggle('d-none', isPdf);
                group.querySelectorAll('input, select, textarea').forEach(function (input) {
                    input.disabled = isPdf;
                });
            });
        }

        function previewChapterThumbnail(inputEl) {
            const previewId = inputEl.dataset.previewTarget;
            const previewEl = previewId ? document.getElementById(previewId) : null;
            if (! previewEl || ! inputEl.files || ! inputEl.files[0]) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                previewEl.src = event.target.result;
                previewEl.classList.remove('d-none');
            };
            reader.readAsDataURL(inputEl.files[0]);
        }

        document.addEventListener('change', function (event) {
            if (! event.target || ! event.target.classList) {
                return;
            }

            if (event.target.classList.contains('chapter-type-select')) {
                toggleChapterTypeFields(event.target);
            } else if (event.target.classList.contains('chapter-thumbnail-input')) {
                previewChapterThumbnail(event.target);
            }
        });

        document.querySelectorAll('.chapter-type-select').forEach(toggleChapterTypeFields);
    }
</script>
