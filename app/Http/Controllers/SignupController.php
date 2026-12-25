<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class SignupController extends Controller
{
    public function create()
    {
        return view('auth.signup');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
        ], [
            'email.unique' => 'このメールアドレスは既に登録されています',
            'password.confirmed' => 'パスワード確認が一致しません',
            'password.min' => 'パスワードは8文字以上にしてください',
            'required' => '必須の項目です',
            'email.email' => 'メールアドレスの形式で入力してください',
            'max' => ':max文字以内で入力してください',
        ]);

        $user = User::create([
            'name' => $data['first_name'] . ' ' . $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('car.index')
            ->with('success', 'Welcome! Your account was created successfully');
    }
}