<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Http\Requests\admin\BrandRequest;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::all();
        return view('admin.brand.list', compact('brands'));
    }

    public function create()
    {
        return view('admin.brand.add');
    }

    public function insert(BrandRequest $request)
    {
        if (Brand::create(['name' => $request->brand])) {
            return back()->with('success', 'Thêm thành công');
        } else {
            return back()->with('error', 'Có lỗi xảy ra! Vui lòng thử lại');
        }
    }

    public function destroy($id)
    {
        $data = Brand::find($id);
        if ($data->delete()) {
            return back()->with('success', 'Xoá thành công.');
        } else {
            return back()->with('error', 'Có lỗi xảy ra! Vui lòng thử lại.');
        }
    }
}
