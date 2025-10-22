@extends('layouts.blog')

@section('title', 'My Blogs')
@section('description', 'Manage your blog posts.')

@section('content')
<div style="text-align: center; margin-bottom: 3rem; color: white;">
    <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">My Blogs</h1>
    <p style="font-size: 1.1rem; opacity: 0.9;">Manage your blog posts and track their performance</p>
</div>

<div style="text-align: center; margin-bottom: 2rem;">
    <a href="{{ route('blogs.create') }}" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.75rem 1.5rem;">Write New Blog</a>
</div>

@if($blogs->count() > 0)
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
        @foreach($blogs as $blog)
            <div class="card">
                @if($blog->featured_image)
                    <div style="height: 200px; background-image: url('{{ $blog->featured_image }}'); background-size: cover; background-position: center;"></div>
                @else
                    <div style="height: 200px; background: linear-gradient(45deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">📝</div>
                @endif
                
                <div class="card-body">
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; color: #333;">
                        <a href="{{ route('blogs.show', $blog) }}" style="color: inherit; text-decoration: none;">
                            {{ $blog->title }}
                        </a>
                    </h3>
                    
                    @if($blog->excerpt)
                        <p style="color: #666; margin-bottom: 1rem;">{{ Str::limit($blog->excerpt, 150) }}</p>
                    @endif
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span class="text-muted text-small">👁️ {{ $blog->views_count }} views</span>
                        </div>
                        <div>
                            @if($blog->status === 'published')
                                <span class="badge badge-success">Published</span>
                            @elseif($blog->status === 'draft')
                                <span class="badge badge-warning">Draft</span>
                            @else
                                <span class="badge badge-danger">Archived</span>
                            @endif
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="text-muted text-small">
                            {{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}
                        </span>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">Edit</a>
                            <form method="POST" action="{{ route('blogs.destroy', $blog) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this blog?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: #dc3545; color: white; padding: 0.25rem 0.75rem; font-size: 0.875rem;">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pagination">
        {{ $blogs->links() }}
    </div>
@else
    <div class="card" style="text-align: center; padding: 3rem;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">📝</div>
        <h2 style="margin-bottom: 1rem; color: #333;">No Blogs Yet</h2>
        <p style="color: #666; margin-bottom: 2rem;">Start sharing your thoughts and ideas with our community!</p>
        <a href="{{ route('blogs.create') }}" class="btn btn-primary">Write Your First Blog</a>
    </div>
@endif
@endsection
