<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Frontend\MemberLoginRequest;

class MemberController extends Controller
{
     public function showRegister()
    {
     

$countries = DB::table('countries')->get();
        return view('frontend.member.register', compact('countries'));
    }

    public function postRegister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => bcrypt($request->password),
            'phone'      => $request->phone,
            'address'    => $request->address,
            'id_country' => $request->id_country,
            'level'      => 0, 
        ];

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/user/avatar'), $filename);
            $data['avatar'] = $filename;
        }

        User::create($data);

        return redirect('/member/login')->with('success', 'Đăng ký tài khoản thành công! Vui lòng đăng nhập.');
    }
    public function showLogin()
    {
        return view('frontend.member.login');
    }
    public function login(MemberLoginRequest $request){
         $login = [
            'email'    => $request->email,
            'password' => $request->password,
            'level'    => 0
        ];

        $remember = false;
        if ($request->remember_me) {
            $remember = true;
        }

        if (Auth::attempt($login, $remember)) {
            return redirect('/');
        } else {
            return redirect()->back()->withErrors('Email or password is not correct.');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/member/login');
    }
}
