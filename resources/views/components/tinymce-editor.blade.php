@props([
    'id' => 'tinymce-editor',
    'name' => 'description',
    'value' => '',
    'height' => 400,
    'required' => false,
])

<div x-data="tinymceEditor()" x-init="initEditor()">
    <textarea 
        {{ $attributes->merge(['class' => 'form-control']) }}
        id="{{ $id }}"
        name="{{ $name }}"
        style="display: none;"
        @if($required) required @endif
    >{{ old($name, $value) }}</textarea>
</div>

@once
@push('styles')
<style>
    .tox-tinymce {
        border-radius: 0.375rem;
        border-color: #d1d5db !important;
    }
    .tox .tox-promotion,
    .tox .tox-statusbar__branding {
        display: none !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    function tinymceEditor() {
        return {
            editor: null,
            
            initEditor() {
                tinymce.init({
                    selector: '#{{ $id }}',
                    height: {{ $height }},
                    menubar: false,
                    language: 'fr_FR',
                    plugins: [
                        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                        'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                        'insertdatetime', 'media', 'table', 'help', 'wordcount'
                    ],
                    toolbar: 'undo redo | blocks | ' +
                        'bold italic forecolor | alignleft aligncenter ' +
                        'alignright alignjustify | bullist numlist outdent indent | ' +
                        'link image | removeformat | help',
                    content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 14px }',
                    branding: false,
                    promotion: false,
                    setup: (editor) => {
                        this.editor = editor;
                        
                        // Synchroniser avec le textarea lors de la soumission du formulaire
                        editor.on('change', () => {
                            tinymce.triggerSave();
                        });
                    }
                });
            },
            
            destroy() {
                if (this.editor) {
                    tinymce.remove('#{{ $id }}');
                }
            }
        }
    }
</script>
@endpush
@endonce
