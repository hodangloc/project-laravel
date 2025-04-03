<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\admin\CategoryRequest;


class CategoryController extends Controller
{
    public function index()
    {
        $category = Category::all();
        return view('admin.category.list', compact('category'));
    }

    public function create()
    {
        return view('admin.category.add');
    }

    public function insert(CategoryRequest $request)
    {
        if (Category::create(['name'=> $request->category])) {
            return back()->with('success', 'Thêm thành công.');
        } else{
            return back()->with('error', 'Có lỗi xảy ra! Vui lòng thử lại.');
        }
    }

    public function destroy($id)
    {
        $data = Category::find($id);
        if ($data->delete()) {
            return back()->with('success', 'Xoá thành công.');
        } else {
            return back()->with('Có lỗi xảy ra! Vui lòng thử lại.');
        }
    }
}
