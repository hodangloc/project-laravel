<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\admin\BlogRequest;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $getBlog = Blog::all();
        return view('admin.blog.list', compact('getBlog'));        
    }

    public function create()
    {
        return view('admin.blog.add');
    }

    public function store(BlogRequest $request)
    {
        $data = $request->all();
        $file = $request->file('image');
        
        if (!empty($file)) {
            $destinationPath = public_path('uploads/blog');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $fileName);
            $data['image'] = $fileName;
        }
        // dd($data);
        if (Blog::create($data)) {
            return redirect()->route('blog.index')->with('success', 'Thêm thành công.');
        }else {
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    public function edit($id)
    {
        $blogs = Blog::where('id', $id)->get();
        return view('admin.blog.edit', compact('blogs'));
    }

    public function update(BlogRequest $request, string $id)
    {
        $blog = Blog::findOrfail($id);
        $data = $request->all();
        $file = $request->file('image');

        if (!empty($file)) {
            $destinationPath = public_path('uploads/blog');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $fileName);
            $data['image'] = $fileName;
        }
        // dd($data);
        if ($blog->update($data)) {
            return redirect()->route('blog.index')->with('success', 'Chỉnh sửa thành công');
        }else {
            return redirect()->back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại');
        }
    }

    public function destroy(string $id)
    {
        $blog = Blog::find($id);
        if ($blog->delete()) {
            return redirect()->route('blog.index')->with('success', 'Xoá thành công');
        }else {
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại');
        }
    }
}
