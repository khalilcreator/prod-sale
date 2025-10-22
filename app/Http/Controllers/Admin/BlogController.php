<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of all blogs for admin.
     */
    public function index(Request $request)
    {
        $query = Blog::with('user');

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by author
        if ($request->has('author') && $request->author !== '') {
            $query->where('user_id', $request->author);
        }

        // Search by title
        if ($request->has('search') && $request->search !== '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $blogs = $query->orderBy('created_at', 'desc')->paginate(15);
        $authors = User::select('id', 'name')->get();

        return view('admin.blogs.index', compact('blogs', 'authors'));
    }

    /**
     * Display the specified blog for admin.
     */
    public function show(Blog $blog)
    {
        $blog->load('user');
        return view('admin.blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing any blog (admin privilege).
     */
    public function edit(Blog $blog)
    {
        $blog->load('user');
        return view('admin.blogs.edit', compact('blog'));
    }

    /**
     * Update the specified blog (admin privilege).
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',
        ]);

        $blog->update([
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'featured_image' => $request->featured_image,
            'status' => $request->status,
            'published_at' => $request->published_at,
        ]);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully!');
    }

    /**
     * Remove the specified blog (admin privilege).
     */
    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully!');
    }

    /**
     * Bulk actions on blogs.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:publish,unpublish,archive,delete',
            'blog_ids' => 'required|array',
            'blog_ids.*' => 'exists:blogs,id',
        ]);

        $blogs = Blog::whereIn('id', $request->blog_ids);

        switch ($request->action) {
            case 'publish':
                $blogs->update([
                    'status' => 'published',
                    'published_at' => now(),
                ]);
                $message = 'Selected blogs have been published.';
                break;

            case 'unpublish':
                $blogs->update(['status' => 'draft']);
                $message = 'Selected blogs have been unpublished.';
                break;

            case 'archive':
                $blogs->update(['status' => 'archived']);
                $message = 'Selected blogs have been archived.';
                break;

            case 'delete':
                $blogs->delete();
                $message = 'Selected blogs have been deleted.';
                break;
        }

        return redirect()->route('admin.blogs.index')
            ->with('success', $message);
    }

    /**
     * Admin dashboard with blog statistics.
     */
    public function dashboard()
    {
        $stats = [
            'total_blogs' => Blog::count(),
            'published_blogs' => Blog::published()->count(),
            'draft_blogs' => Blog::draft()->count(),
            'archived_blogs' => Blog::archived()->count(),
            'total_views' => Blog::sum('views_count'),
            'recent_blogs' => Blog::with('user')->latest()->take(5)->get(),
            'top_authors' => User::withCount('blogs')->orderBy('blogs_count', 'desc')->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
