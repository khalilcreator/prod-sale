@extends('layouts.blog')

@section('title', 'All Blogs')
@section('description', 'Discover our latest blog posts and insights from our community.')

@section('content')
<div class="header-section" style="text-align: center; margin-bottom: 3rem; color: white;">
    <h1 style="font-size: 3rem; font-weight: 700; margin-bottom: 1rem;">Blog Hub</h1>
    <p style="font-size: 1.2rem; opacity: 0.9;">Discover amazing stories, insights, and knowledge from our community</p>
</div>

@if($blogs->count() > 0)
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
        @foreach($blogs as $blog)
            <div class="card">
                @if($blog->featured_image)
                    <div style="height: 200px; background: linear-gradient(45deg, #667eea, #764ba2); background-image: url('{{ $blog->featured_image }}'); background-size: cover; background-position: center;"></div>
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
                            <span class="text-muted text-small">By {{ $blog->user->name }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span class="text-muted text-small">👁️ {{ $blog->views_count }}</span>
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="text-muted text-small">
                            {{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}
                        </span>
                        <span class="badge badge-success">Published</span>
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
        <p style="color: #666; margin-bottom: 2rem;">Be the first to share your story with our community!</p>
        @auth
            <a href="{{ route('blogs.create') }}" class="btn btn-primary">Write Your First Blog</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-primary">Join Us to Start Writing</a>
        @endauth
    </div>
@endif
@endsection
