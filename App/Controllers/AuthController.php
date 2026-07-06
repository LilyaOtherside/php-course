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

            if (password_verify($request->get('password'), $user->password)) {
                dd('valid');
                // Auth user
                // redirect
            }
        }

        $this->redirect('login', $request->errors());
    }
}
