<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\frontend\RegisterRequest;
use App\Http\Requests\frontend\LoginRequest;
use App\Http\Requests\frontend\UpdateMemberRequest;
use Illuminate\Http\Request;
use App\Models\User;

class MemberController extends Controller
{
    public function showRegister()
    {
        return view('frontend.member.register');
    }

    public function register(RegisterRequest $request)
    {   
        $data = $request->all();
        $data['level'] = 0;
        $data['password'] = bcrypt($data['password']);
        $file = $request->file('avatar');
        
        if (!empty($file)) {
            $destinationPath = public_path('uploads/avatar/member');
            $fileName = $file->getClientOriginalName();
            $file->move($destinationPath, $fileName);
            $data['avatar'] = $fileName;
        }
        // dd($data);
        if (User::create($data)) {
            return back()->with('success', 'Đăng ký thành công');
        } else {
            return back()->with('error','Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    public function showLogin()
    {
        return view('frontend.member.login');
    }

    public function login(LoginRequest $request)
    {
        $login = [
            'email' => $request->email,
            'password' => $request->password,
            'level' => 0
        ];
        // dd($login);
        $remember = $request->has('remember');
        
        if (Auth::attempt($login, $remember)) {
            return back()->with('success', 'Đăng nhập thành công.');
        } else {
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('member.showLogin');
    }

    public function show()
    {
        $user = Auth::user();
        return view('frontend.member.account', compact('user'));
    }

    public function update(UpdateMemberRequest $request)
    {
        $userId = Auth::id();
        $user = User::findOrFail($userId);
        $data = $request->all();
        $file = $request->file('avatar');

        if (!empty($file)) {
            $destinationPath = public_path('uploads/avatar/member');
            $fileName = $file->getClientOriginalName();
            $file->move($destinationPath, $fileName);
            $data['avatar'] = $fileName;
        }
        if ($data['password']) {
            $data['password'] = bcrypt($data['password']);
        } else {
            $data['password'] = $user->password;
        }
        if ($user->update($data)) {
            return back()->with('success', 'Chỉnh sửa thông tin thành công.');
        }else {
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại.');
        }
    }
}
