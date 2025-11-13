<?php

namespace App\Http\Controllers\ADMIN;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Categories;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //select * from user
        //compact: ngelempar variabel ke view
        //apa yang disebutin di variabel, dipanggil di return view
        $datas = Blog::with('category')->get();
        $title = "Data Blog";
        return view('admin.blog.index', compact('datas', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New Blog";
        $categories = Categories::get();
        return view('admin.blog.create', compact('title', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Blog::create([
            'category_id' => $request -> category_id,
            'title' => $request -> title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
        ]);

        Alert::success('Success','Success Create New Blog!');
        return redirect()->to('admin/blog');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $edit = Blog::find($id);
        $categories = Categories::get();
        $title = "Edit Blog";
        return view('admin.blog.edit', compact('edit', 'title', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // ✅ Validate input
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
        ]);

        // ✅ Find the existing record
        $blog = Blog::findOrFail($id);

        // ✅ Update fields
        $blog->category_id = $validated['category_id'];
        $blog->title = $validated['title'];
        $blog->content = $validated['content'];
        $blog->slug = Str::slug($validated['title']);

        // ✅ Save changes
        $blog->save();

        // ✅ Redirect back to index with a success message
        return redirect()
            ->route('blog.index')
            ->with('success', 'Blog post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Blog::find($id)->delete();
        return redirect()->to('admin/blog');
    }
}
