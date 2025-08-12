<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->get();
        return view('admin.blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blogs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \Log::info('Blog creation request received');
        // Log the request for debugging
        \Log::info('Blog creation request received', [
            'has_file' => $request->hasFile('featured_image'),
            'title' => $request->input('title'),
            'method' => $request->method(),
            'all_data' => $request->all()
        ]);

        try {
            $request->validate([
                'title' => 'required|max:255',
                'excerpt' => 'required',
                'content' => 'required',
                'featured_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240', // Increased max size to 10MB
                'author' => 'required|max:255',
                'status' => 'required|in:published,draft'
            ]);

            // Check if file was uploaded
            if (!$request->hasFile('featured_image')) {
                return back()->withErrors(['featured_image' => 'Please select an image file.'])->withInput();
            }

            $file = $request->file('featured_image');
            
            // Additional file validation
            if (!$file->isValid()) {
                return back()->withErrors(['featured_image' => 'The uploaded file is not valid.'])->withInput();
            }

            $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $uploadPath = public_path('uploads/blogs');
            
            // Create directory if it doesn't exist
            if (!file_exists($uploadPath)) {
                if (!mkdir($uploadPath, 0755, true)) {
                    return back()->withErrors(['featured_image' => 'Failed to create upload directory.'])->withInput();
                }
            }
            
            // Check if directory is writable
            if (!is_writable($uploadPath)) {
                return back()->withErrors(['featured_image' => 'Upload directory is not writable.'])->withInput();
            }
            
            // Move the uploaded file
            if (!$file->move($uploadPath, $imageName)) {
                return back()->withErrors(['featured_image' => 'Failed to save the uploaded file.'])->withInput();
            }

            $blog = Blog::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'excerpt' => $request->excerpt,
                'content' => $request->content,
                'featured_image' => 'uploads/blogs/' . $imageName,
                'author' => $request->author,
                'status' => $request->status,
                'published_at' => $request->status === 'published' ? now() : null
            ]);

            \Log::info('Blog created successfully', ['blog_id' => $blog->id]);

            return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error creating blog', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error creating blog', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->withErrors(['error' => 'Error creating blog: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        return view('admin.blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'required',
            'content' => 'required',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author' => 'required|max:255',
            'status' => 'required|in:published,draft'
        ]);

        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'author' => $request->author,
            'status' => $request->status,
        ];

        if ($request->hasFile('featured_image')) {
            // Delete old image
            if (file_exists(public_path($blog->featured_image))) {
                unlink(public_path($blog->featured_image));
            }
            
            $imageName = time() . '.' . $request->featured_image->extension();
            $request->featured_image->move(public_path('uploads/blogs'), $imageName);
            $data['featured_image'] = 'uploads/blogs/' . $imageName;
        }

        if ($request->status === 'published' && $blog->status === 'draft') {
            $data['published_at'] = now();
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully!');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog moved to trash successfully!');
    }

    /**
     * Show trashed blogs.
     */
    public function trash()
    {
        $trashedBlogs = Blog::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return view('admin.blogs.trash', compact('trashedBlogs'));
    }

    /**
     * Restore a soft deleted blog.
     */
    public function restore($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();
        return redirect()->route('admin.blogs.trash')->with('success', 'Blog restored successfully!');
    }

    /**
     * Permanently delete a blog.
     */
    public function forceDelete($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        
        // Delete the featured image file
        if (file_exists(public_path($blog->featured_image))) {
            unlink(public_path($blog->featured_image));
        }
        
        $blog->forceDelete();
        return redirect()->route('admin.blogs.trash')->with('success', 'Blog permanently deleted!');
    }

    /**
     * Handle image upload for CKEditor
     */
    public function uploadImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            
            // Validate the file
            $request->validate([
                'upload' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $imageName = time() . '_' . uniqid() . '.' . $file->extension();
            $uploadPath = public_path('uploads/blogs/editor');
            
            // Create directory if it doesn't exist
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $file->move($uploadPath, $imageName);
            $imageUrl = asset('uploads/blogs/editor/' . $imageName);

            return response()->json([
                'url' => $imageUrl,
                'uploaded' => true
            ]);
        }

        return response()->json([
            'uploaded' => false,
            'error' => [
                'message' => 'No file uploaded'
            ]
        ], 400);
    }
}
