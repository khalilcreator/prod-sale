@extends('layouts.blog')

@section('title', 'Write New Blog')
@section('description', 'Share your thoughts and ideas with our community.')

@section('content')
<script src="https://cdn.tiny.cloud/1/y1xw272ob2envodkc3nop3p2ylovjqhhn792oor56arzko5b/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>
  tinymce.init({
    selector: 'textarea',
    plugins: [
      // Core editing features
      'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
      // Your account includes a free trial of TinyMCE premium features
      // Try the most popular premium features until Nov 3, 2025:
      'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'advtemplate', 'ai', 'uploadcare', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
    ],
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
    tinycomments_mode: 'embedded',
    tinycomments_author: 'Author name',
    mergetags_list: [
      { value: 'First.Name', title: 'First Name' },
      { value: 'Email', title: 'Email' },
    ],
    ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
    uploadcare_public_key: '8199e3851042a5a37a56',
  });
</script>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h1 style="font-size: 2rem; font-weight: 700; color: #333; margin: 0;">Write New Blog</h1>
        <p style="color: #666; margin: 0.5rem 0 0 0;">Share your thoughts and ideas with our community</p>
    </div>
    
    <div class="card-body">
        <form method="POST" action="{{ route('blogs.store') }}">
            @csrf
            
            <div class="form-group">
                <label for="title" class="form-label">Blog Title <span style="color: #dc3545;">*</span></label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    class="form-input @error('title') border-danger @enderror" 
                    value="{{ old('title') }}" 
                    required 
                    placeholder="Enter an engaging title for your blog"
                >
                @error('title')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>
            
             <!-- In your blog create/edit form -->
            <div class="form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $blog->category_id ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="excerpt" class="form-label">Excerpt</label>
                <textarea 
                    id="excerpt" 
                    name="excerpt" 
                    class="form-textarea @error('excerpt') border-danger @enderror" 
                    placeholder="Write a brief summary of your blog (optional)"
                >{{ old('excerpt') }}</textarea>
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
                >{{ old('content') }}</textarea>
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
                    value="{{ old('featured_image') }}" 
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
                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Save as Draft</option>
                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Publish Now</option>
                </select>
                @error('status')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Blog</button>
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
