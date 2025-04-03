<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\admin\CountryRequest; 
use App\Models\Country;



class CountryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $getCountry = Country::all();
        return view('admin.country.list', compact('getCountry'));
    }

    public function create()
    {
        return view('admin.country.add');
    }

    public function store(CountryRequest $request)
    {
        $data = $request->all();
        // dd($data);
        if (Country::create($data)) {
            return back()->with('success', 'Thêm thành công.');
        }else {
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    public function destroy($id)
    {
        $data = Country::find($id);
        if ($data->delete()) {
            return back()->with('success', 'Xoá thành công.');
        }else {
            return back()->with('error','Có lỗi xảy ra, vui lòng thử lại.');
        }
    }
}
