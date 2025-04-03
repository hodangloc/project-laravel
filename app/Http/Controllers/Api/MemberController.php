<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\UpdateMemberRequest;
use App\Models\User;


class MemberController extends Controller
{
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
        $user = User::create($data);

        if ($user) {
            return response()->json([
                'message' => 'Đăng ký thành công.',
                'user' => $user
            ]);
        } else {
            return response()->json([
                'message' => 'Có lỗi xảy ra, vui lòng thử lại.'
            ]);
        }
    }

    public function login(LoginRequest $request)
    {
        $login = [
            'email' => $request->email,
            'password' => $request->password,
            'level' => 0
        ];
        $user = Auth::user();

        if (Auth::attempt($login)) {
            return response()->json([
                'message' => 'Đăng nhập thành công.'
            ]);
        } else {
            return response()->json([
                'message' => 'Email hoặc mật khẩu không đúng.',
                'user' => $user
            ]);
        }       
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
            return response()->json([
                'message' => 'Chỉnh sửa thông tin thành công.',
                'user' => $user
            ]);
        }else {
            return response()->json([
                'message' => 'Có lỗi xảy ra, vui lòng thử lại.'
            ]);
        }
    }
}
