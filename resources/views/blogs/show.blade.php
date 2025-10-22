@extends('layouts.blog')

@section('title', $blog->title)
@section('description', $blog->excerpt ?: Str::limit(strip_tags($blog->content), 160))

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    @if($blog->featured_image)
        <div style="height: 300px; background-image: url('{{ $blog->featured_image }}'); background-size: cover; background-position: center;"></div>
    @else
        <div style="height: 200px; background: linear-gradient(45deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-size: 4rem;">📝</div>
    @endif
    
    <div class="card-body" style="padding: 2rem;">
        <div style="margin-bottom: 2rem;">
            <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; color: #333; line-height: 1.2;">
                {{ $blog->title }}
            </h1>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <span class="text-muted">By <strong>{{ $blog->user->name }}</strong></span>
                    <span class="text-muted">•</span>
                    <span class="text-muted">{{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span class="text-muted">👁️ {{ $blog->views_count }} views</span>
                </div>
            </div>
            
            @if($blog->excerpt)
                <div style="font-size: 1.1rem; color: #666; font-style: italic; padding: 1rem; background: #f8f9fa; border-left: 4px solid #667eea; margin-bottom: 2rem;">
                    {{ $blog->excerpt }}
                </div>
            @endif
        </div>
        
        <div style="line-height: 1.8; font-size: 1.1rem;">
            {!! nl2br(e($blog->content)) !!}
        </div>
    </div>
    
    <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            @if(auth()->check() && auth()->user()->id === $blog->user_id)
                <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-secondary" style="margin-right: 0.5rem;">Edit</a>
                <form method="POST" action="{{ route('blogs.destroy', $blog) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this blog?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" style="background: #dc3545; color: white;">Delete</button>
                </form>
            @endif
        </div>
        <div>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary">← Back to Blogs</a>
        </div>
    </div>
</div>

@if($blog->user->blogs()->published()->count() > 1)
    <div style="margin-top: 3rem;">
        <h3 style="text-align: center; color: white; margin-bottom: 2rem;">More from {{ $blog->user->name }}</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            @foreach($blog->user->blogs()->published()->where('id', '!=', $blog->id)->take(3)->get() as $relatedBlog)
                <div class="card">
                    <div class="card-body">
                        <h4 style="margin-bottom: 0.5rem;">
                            <a href="{{ route('blogs.show', $relatedBlog) }}" style="color: inherit; text-decoration: none;">
                                {{ $relatedBlog->title }}
                            </a>
                        </h4>
                        <p class="text-muted text-small">{{ $relatedBlog->published_at->format('M d, Y') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
