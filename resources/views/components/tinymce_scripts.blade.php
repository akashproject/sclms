<script>
    if (window.jQuery && $.fn && $.fn.DataTable && $('#zero_config').length) {
        $('#zero_config').DataTable();
    }

    if (typeof Dropzone !== 'undefined') {
        Dropzone.options.dropzonewidget = {
            maxFilesize: 150,
            success: function (file, response) {
                var html = '<div class="file-content text-center"><a href="#imageBox" class="image-thumbnail open-popup-link" data-id="' + response.id + '"><img src="' + `${globalUrl}` + response.path + '/' + response.filename + '" alt="" style="width:100%"><span> ' + response.name + ' </span></a><a target="_blank" href="' + `${globalUrl}` + 'administrator/view-file/' + response.id + '" style="display:block">Edit</a></div>';
                $('.image-thumbnail-container').prepend(html);
            }
        };
    }

    (function () {
        if (typeof tinymce === 'undefined') {
            return;
        }

        let generatedEditorSeq = 0;

        function isElementVisible(el) {
            return Boolean(el.offsetWidth || el.offsetHeight || el.getClientRects().length);
        }

        function initTinyMceEditors(scopeEl) {
            const root = scopeEl || document;
            const targets = root.querySelectorAll('textarea.editor');

            targets.forEach(function (textarea) {
                if (! isElementVisible(textarea)) {
                    return;
                }

                if (! textarea.id) {
                    generatedEditorSeq += 1;
                    textarea.id = 'tinymce_editor_' + generatedEditorSeq;
                }

                if (tinymce.get(textarea.id)) {
                    return;
                }

                const height = parseInt(textarea.dataset.editorHeight || '', 10)
                    || (textarea.rows && textarea.rows <= 4 ? 220 : 320);

                tinymce.init({
                    target: textarea,
                    height: height,
                    menubar: true,
                    branding: false,
                    plugins: 'lists link image media table code fullscreen preview wordcount charmap searchreplace visualblocks help',
                    toolbar: 'undo redo | blocks formatselect fontselect fontsizeselect | bold italic underline strikethrough | forecolor backcolor removeformat | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table | charmap visualblocks searchreplace code fullscreen preview | help',
                    setup: function (editor) {
                        editor.on('change keyup input undo redo', function () {
                            editor.save();
                        });
                    }
                });
            });
        }

        window.initTinyMceEditors = initTinyMceEditors;

        document.addEventListener('DOMContentLoaded', function () {
            initTinyMceEditors(document);
        });

        if (document.readyState === 'interactive' || document.readyState === 'complete') {
            initTinyMceEditors(document);
        }

        document.addEventListener('shown.bs.tab', function (event) {
            const selector = event.target && (event.target.getAttribute('data-bs-target') || event.target.getAttribute('href'));
            const pane = selector && selector.startsWith('#') ? document.querySelector(selector) : document;
            initTinyMceEditors(pane || document);
        });

        document.addEventListener('shown.bs.collapse', function (event) {
            initTinyMceEditors(event.target || document);
        });

        document.addEventListener('submit', function () {
            if (typeof tinymce !== 'undefined') {
                tinymce.triggerSave();
            }
        }, true);
    })();
</script>
