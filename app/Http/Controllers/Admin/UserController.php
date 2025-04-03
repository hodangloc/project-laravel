<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Requests\admin\UpdateProfileRequest;


class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {  
        $getAllUser = User::all();
        return view('admin.user.list', compact('getAllUser'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        $getCountry = Country::all();
        return view('admin.user.profile', compact('user', 'getCountry')); 
    }

    public function update(UpdateProfileRequest $request, $id)
    {
        $user = User::find($id);

        $data = $request->all();
        $data['country'] = $request->country;
        $file = $request->file('avatar');
        
        if (!empty($file)) {
            $destinationPath = public_path('uploads/avatar/admin');
            $fileName = $file->getClientOriginalName();
            $file->move($destinationPath, $fileName);
            $data['avatar'] = $fileName;
        }
        if ($data['password']) {
            $data['password'] = bcrypt($data['password']);
        }else {
            $data['password'] = $user->password;
        }
        // dd($data);
        if ($user->update($data)) {
            return back()->with('success', 'Chỉnh sửa hồ sơ thành công.');
        }else {
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại.');
        }
    }
}
