<?php

namespace App\Http\Controllers\ADMIN;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Categories;
use Illuminate\Support\Facades\File;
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
        $data=[
            'category_id' => $request -> category_id,
            'title' => $request -> title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'status' => $request->status,
            'writer' => auth()->user()->name
        ];

        //has file
        if($request->hasFile('photo')){
            $photo = $request->file('photo')->store('blog','public');
            $data['photo'] = $photo;
        }
        Blog::create($data);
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

        // ✅ Find the existing record
        $update = Blog::find($id);
        $data=[
            'category_id' => $request -> category_id,
            'title' => $request -> title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'status' => $request->status,
            'writer' => auth()->user()->name
        ];

        //has file
        if($request->hasFile('photo')){
            if($update->photo){
                File::delete(public_path('storage/'. $update->photo));
            }
            $photo = $request->file('photo')->store('blog','public');
            $data['photo'] = $photo;
        }

        // ✅ Save changes
        $update->update($data);

        // ✅ Redirect back to index with a success message
        alert()->success('Success', 'Blog post updated successfully');
        return redirect()->to('admin/blog');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = Blog::find($id);
        $delete->delete();
        File::delete(public_path('storage/'. $delete->photo));
        alert()->success('Success', 'Delete Success!');
        return redirect()->to('admin/blog');
    }
}
