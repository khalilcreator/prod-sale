<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of published blogs.
     */
    public function index()
    {
        $blogs = Blog::published()
            ->with('user')
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        return view('blogs.index', compact('blogs'));
    }

    /**
     * Display the specified blog.
     */
    public function show(Blog $blog)
    {
        // Only show published blogs to non-admin users
        if (!$blog->isPublished() && !auth()->user()?->isAdmin()) {
            abort(404);
        }

        // Increment view count
        $blog->incrementViews();

        return view('blogs.show', compact('blog'));
    }

    /**
     * Show the form for creating a new blog.
     */
    public function __construct()
    {
        // $this->middleware('admin')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Show the form for creating a new blog.
     */
    public function create()
    {
        return view('blogs.create');
    }

    /**
     * Store a newly created blog.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
            'category_id' => 'required|exists:categories,id',
        ]);

        $blog = auth()->user()->blogs()->create([
            'title' => $validated['title'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'featured_image' => $validated['featured_image'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
            'category_id' => $validated['category_id'],
            ]);

        return redirect()->route('blogs.show', $blog)
            ->with('success', 'Blog created successfully!');
    }
    
    /**
     * Preview the blog post.
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
                                ]);
        
        // Create a temporary blog instance for preview
        $blog = new Blog([
            'title' => $validated['title'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'featured_image' => $validated['featured_image'],
            'status' => 'draft',
            'user_id' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now(),
            'category_id' => $validated['category_id'],
        ]);
        
        return view('blogs.show', compact('blog') + ['isPreview' => true]);
    }

    /**
     * Show the form for editing the specified blog.
     */
    public function edit(Blog $blog)
    {
        // Only allow users to edit their own blogs
        if ($blog->user_id !== auth()->id()) {
            abort(403);
        }

        return view('blogs.edit', compact('blog'));
    }

    /**
     * Update the specified blog.
     */
    public function update(Request $request, Blog $blog)
    {
        // Only allow users to update their own blogs
        if ($blog->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
            'category_id' => 'required|exists:categories,id',
        ]);

        $blog->update([
            'title' => $validated['title'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'featured_image' => $validated['featured_image'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' && !$blog->published_at ? now() : $blog->published_at,
            'category_id' => $validated['category_id'],
        ]);

        return redirect()->route('blogs.show', $blog)
            ->with('success', 'Blog updated successfully!');
    }

    /**
     * Remove the specified blog.
     */
    public function destroy(Blog $blog)
    {
        // Only allow users to delete their own blogs
        if ($blog->user_id !== auth()->id()) {
            abort(403);
        }

        $blog->delete();

        return redirect()->route('blogs.index')
            ->with('success', 'Blog deleted successfully!');
    }

    /**
     * Display user's own blogs.
     */
    public function myBlogs()
    {
        $blogs = auth()->user()->blogs()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('blogs.my-blogs', compact('blogs'));
    }
    public function category(Category $category)
    {
        $blogs = $category->blogs()->published()->latest()->paginate(10);
        return view('blogs.index', compact('blogs', 'category'));
    }
}
