@extends('layouts.blog')

@section('title', 'Admin Dashboard')
@section('description', 'Admin panel for managing blogs and users.')

@section('content')
<div style="text-align: center; margin-bottom: 3rem; color: white;">
    <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">Admin Dashboard</h1>
    <p style="font-size: 1.1rem; opacity: 0.9;">Manage blogs, users, and monitor platform activity</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
    <div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📝</div>
            <h3 style="font-size: 2rem; font-weight: 700; color: #667eea; margin-bottom: 0.5rem;">{{ $stats['total_blogs'] }}</h3>
            <p style="color: #666; margin: 0;">Total Blogs</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">✅</div>
            <h3 style="font-size: 2rem; font-weight: 700; color: #28a745; margin-bottom: 0.5rem;">{{ $stats['published_blogs'] }}</h3>
            <p style="color: #666; margin: 0;">Published</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📄</div>
            <h3 style="font-size: 2rem; font-weight: 700; color: #ffc107; margin-bottom: 0.5rem;">{{ $stats['draft_blogs'] }}</h3>
            <p style="color: #666; margin: 0;">Drafts</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">👁️</div>
            <h3 style="font-size: 2rem; font-weight: 700; color: #17a2b8; margin-bottom: 0.5rem;">{{ number_format($stats['total_views']) }}</h3>
            <p style="color: #666; margin: 0;">Total Views</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0; color: #333;">Recent Blogs</h3>
        </div>
        <div class="card-body">
            @if($stats['recent_blogs']->count() > 0)
                @foreach($stats['recent_blogs'] as $blog)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid #e9ecef;">
                        <div>
                            <h4 style="margin: 0; font-size: 1rem;">
                                <a href="{{ route('admin.blogs.show', $blog) }}" style="color: inherit; text-decoration: none;">
                                    {{ Str::limit($blog->title, 40) }}
                                </a>
                            </h4>
                            <p style="margin: 0; color: #666; font-size: 0.875rem;">by {{ $blog->user->name }}</p>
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
                @endforeach
            @else
                <p style="color: #666; text-align: center; margin: 0;">No blogs yet</p>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0; color: #333;">Top Authors</h3>
        </div>
        <div class="card-body">
            @if($stats['top_authors']->count() > 0)
                @foreach($stats['top_authors'] as $author)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid #e9ecef;">
                        <div>
                            <h4 style="margin: 0; font-size: 1rem;">{{ $author->name }}</h4>
                            <p style="margin: 0; color: #666; font-size: 0.875rem;">{{ $author->email }}</p>
                        </div>
                        <div>
                            <span class="badge badge-primary">{{ $author->blogs_count }} blogs</span>
                        </div>
                    </div>
                @endforeach
            @else
                <p style="color: #666; text-align: center; margin: 0;">No authors yet</p>
            @endif
        </div>
    </div>
</div>

<div style="text-align: center;">
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.75rem 1.5rem;">Manage All Blogs</a>
</div>
@endsection
