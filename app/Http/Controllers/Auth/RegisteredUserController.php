<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required|min:2|max:12',
            'email' => 'required|min:5|max:40|unique:users,email|email',
            'password' => 'required|regex:/\A[a-zA-Z0-9]+\z/|min:8|max:20',
            'password_confirmation' => 'required|min:8|max:20|regex:/\A[a-zA-Z0-9]+\z/|same:password',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        //登録したら、新規登録完了ページにユーザー名をもっていく
        session()->flash('username', $request->username);

        return redirect('added');
    }

    public function added(): View
    {
        return view('auth.added');
    }
}
