<?php

namespace App\Controllers;

use App\Models\User;
use App\Validators\AuthValidator;
use Core\Controller;
use Core\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        return $this->response('auth/login');
    }

    public function auth(AuthValidator $request)
    {
        if ($request->validate()) {
            $user = User::findBy('email', $request->get('email'));
            # TODO - HomeWork
            # $user = User::with('role')->where('email', '=', $request->get('email'))->first();

            if (password_verify($request->get('password'), $user->password)) {
                // Auth user
                $request->auth()->set($user);
                // redirect
                $this->redirect('');
            }
        }

        $this->redirect('login', $request->errors());
    }

    public function logout(Request $request)
    {
        $request->auth()->destroy();
        $this->redirect('/');
    }
}
