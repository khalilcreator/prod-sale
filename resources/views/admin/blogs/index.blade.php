@extends('layouts.blog')

@section('title', 'Admin - Manage Blogs')
@section('description', 'Admin panel for managing all blogs.')

@section('content')
<div style="text-align: center; margin-bottom: 3rem; color: white;">
    <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">Manage Blogs</h1>
    <p style="font-size: 1.1rem; opacity: 0.9;">Admin panel for managing all blog posts</p>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.blogs.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="search" class="form-label">Search</label>
                <input 
                    type="text" 
                    id="search" 
                    name="search" 
                    class="form-input" 
                    value="{{ request('search') }}" 
                    placeholder="Search by title..."
                >
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="author" class="form-label">Author</label>
                <select id="author" name="author" class="form-select">
                    <option value="">All Authors</option>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ request('author') == $author->id ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Bulk Actions -->
@if($blogs->count() > 0)
    <form method="POST" action="{{ route('admin.blogs.bulk-action') }}" id="bulk-form" style="margin-bottom: 2rem;">
        @csrf
        <div class="card">
            <div class="card-body">
                <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                    <div>
                        <select name="action" class="form-select" style="width: auto;">
                            <option value="">Bulk Actions</option>
                            <option value="publish">Publish</option>
                            <option value="unpublish">Unpublish</option>
                            <option value="archive">Archive</option>
                            <option value="delete">Delete</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-secondary" onclick="return confirm('Are you sure?')">Apply</button>
                </div>
            </div>
        </div>
    </form>
@endif

<!-- Blogs List -->
@if($blogs->count() > 0)
    <div style="display: grid; gap: 1rem; margin-bottom: 2rem;">
        @foreach($blogs as $blog)
            <div class="card">
                <div class="card-body">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 1rem;">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                                <input type="checkbox" name="blog_ids[]" value="{{ $blog->id }}" form="bulk-form" style="margin: 0;">
                                <h3 style="margin: 0; font-size: 1.25rem;">
                                    <a href="{{ route('admin.blogs.show', $blog) }}" style="color: inherit; text-decoration: none;">
                                        {{ $blog->title }}
                                    </a>
                                </h3>
                            </div>
                            
                            @if($blog->excerpt)
                                <p style="color: #666; margin-bottom: 0.5rem;">{{ Str::limit($blog->excerpt, 100) }}</p>
                            @endif
                            
                            <div style="display: flex; gap: 1rem; align-items: center;">
                                <span class="text-muted text-small">by {{ $blog->user->name }}</span>
                                <span class="text-muted text-small">•</span>
                                <span class="text-muted text-small">{{ $blog->created_at->format('M d, Y') }}</span>
                                <span class="text-muted text-small">•</span>
                                <span class="text-muted text-small">👁️ {{ $blog->views_count }} views</span>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                            <div style="margin-right: 1rem;">
                                @if($blog->status === 'published')
                                    <span class="badge badge-success">Published</span>
                                @elseif($blog->status === 'draft')
                                    <span class="badge badge-warning">Draft</span>
                                @else
                                    <span class="badge badge-danger">Archived</span>
                                @endif
                            </div>
                            
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">Edit</a>
                                <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this blog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="background: #dc3545; color: white; padding: 0.25rem 0.75rem; font-size: 0.875rem;">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pagination">
        {{ $blogs->appends(request()->query())->links() }}
    </div>
@else
    <div class="card" style="text-align: center; padding: 3rem;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">📝</div>
        <h2 style="margin-bottom: 1rem; color: #333;">No Blogs Found</h2>
        <p style="color: #666; margin-bottom: 2rem;">No blogs match your current filters.</p>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-primary">Clear Filters</a>
    </div>
@endif

<script>
    // Select all checkbox functionality
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllBtn = document.createElement('button');
        selectAllBtn.type = 'button';
        selectAllBtn.className = 'btn btn-secondary';
        selectAllBtn.textContent = 'Select All';
        selectAllBtn.style.marginLeft = '1rem';
        
        selectAllBtn.addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('input[name="blog_ids[]"]');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            
            checkboxes.forEach(cb => cb.checked = !allChecked);
            selectAllBtn.textContent = allChecked ? 'Select All' : 'Deselect All';
        });
        
        const bulkForm = document.getElementById('bulk-form');
        if (bulkForm) {
            bulkForm.querySelector('.card-body > div').appendChild(selectAllBtn);
        }
    });
</script>
@endsection
