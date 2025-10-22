@extends('layouts.blog')

@section('title', 'Edit Blog')
@section('description', 'Update your blog post.')

@push('styles')
    <script src="https://cdn.tiny.cloud/1/YOUR-API-KEY/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            tinymce.init({
                selector: '#content',
                plugins: 'code table lists link image media preview fullscreen',
                toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | code | table | link image media | preview fullscreen',
                height: 500,
                menubar: false,
                skin: 'oxide',
                content_css: 'default',
                images_upload_url: '{{ route("image.upload") }}',
                images_upload_credentials: true,
                file_picker_types: 'image',
                automatic_uploads: true,
                paste_data_images: true,
                setup: function(editor) {
                    // Sync TinyMCE content with the hidden textarea before form submission
                    editor.on('change', function() {
                        editor.save();
                    });
                }
            });

            // Handle preview button click
            document.getElementById('preview-btn').addEventListener('click', function(e) {
                e.preventDefault();
                
                // Save the current content from TinyMCE
                tinymce.get('content').save();
                
                // Submit the form to the preview route
                const form = document.querySelector('form');
                const formData = new FormData(form);
                
                // Create a temporary form for preview
                const tempForm = document.createElement('form');
                tempForm.method = 'POST';
                tempForm.action = '{{ route("blogs.preview") }}';
                tempForm.style.display = 'none';
                
                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                tempForm.appendChild(csrfToken);
                
                // Add form data
                for (let [key, value] of formData.entries()) {
                    if (key === '_method') continue;
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = value;
                    tempForm.appendChild(input);
                }
                
                document.body.appendChild(tempForm);
                tempForm.submit();
            });
        });
    </script>
@endpush

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h1 style="font-size: 2rem; font-weight: 700; color: #333; margin: 0;">Edit Blog</h1>
        <p style="color: #666; margin: 0.5rem 0 0 0;">Update your blog post</p>
    </div>
    
    <div class="card-body">
        <form method="POST" action="{{ route('blogs.update', $blog) }}">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title" class="form-label">Blog Title <span style="color: #dc3545;">*</span></label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    class="form-input @error('title') border-danger @enderror" 
                    value="{{ old('title', $blog->title) }}" 
                    required 
                    placeholder="Enter an engaging title for your blog"
                >
                @error('title')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="excerpt" class="form-label">Excerpt</label>
                <textarea 
                    id="excerpt" 
                    name="excerpt" 
                    class="form-textarea @error('excerpt') border-danger @enderror" 
                    placeholder="Write a brief summary of your blog (optional)"
                >{{ old('excerpt', $blog->excerpt) }}</textarea>
                @error('excerpt')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="content" class="form-label">Content <span style="color: #dc3545;">*</span></label>
                <textarea 
                    id="content" 
                    name="content" 
                    class="form-textarea @error('content') border-danger @enderror" 
                    rows="15"
                    required 
                    placeholder="Write your blog content here..."
                    style="display: none;"
                >{{ old('content', $blog->content) }}</textarea>
                @error('content')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="featured_image" class="form-label">Featured Image URL</label>
                <input 
                    type="url" 
                    id="featured_image" 
                    name="featured_image" 
                    class="form-input @error('featured_image') border-danger @enderror" 
                    value="{{ old('featured_image', $blog->featured_image) }}" 
                    placeholder="https://example.com/image.jpg"
                >
                @error('featured_image')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status" class="form-label">Publish Status <span style="color: #dc3545;">*</span></label>
                <select 
                    id="status" 
                    name="status" 
                    class="form-select @error('status') border-danger @enderror" 
                    required
                >
                    <option value="">Select Status</option>
                    <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Save as Draft</option>
                    <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>Publish Now</option>
                </select>
                @error('status')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('blogs.show', $blog) }}" class="btn btn-secondary">Cancel</a>
                <button type="button" id="preview-btn" class="btn btn-outline-primary">Preview</button>
                <button type="submit" class="btn btn-primary">Update Blog</button>
            </div>
        </form>
    </div>
</div>

<style>
    .border-danger {
        border-color: #dc3545 !important;
    }
</style>
@endsection
