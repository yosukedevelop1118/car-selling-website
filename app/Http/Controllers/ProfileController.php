<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
        ], [
            'required' => '必須の項目です',
            'max' => ':max文字以内で入力してください',
        ]);

        $phoneWasBlank = blank($request->user()->phone);

        $request->user()->update($data);

        return redirect()
            ->route($phoneWasBlank ? 'car.create' : 'profile.edit')
            ->with('success', 'Profile updated successfully');
    }
}