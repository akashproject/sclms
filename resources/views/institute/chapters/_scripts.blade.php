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

        document.addEventListener('change', function (event) {
            if (event.target && event.target.classList && event.target.classList.contains('chapter-type-select')) {
                toggleChapterTypeFields(event.target);
            }
        });

        document.querySelectorAll('.chapter-type-select').forEach(toggleChapterTypeFields);
    }
</script>
