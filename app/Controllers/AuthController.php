<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use Lib\Request;
use Lib\Response;
use Lib\Session;
use Lib\Validator;

class AuthController extends Controller
{
    public function loginForm(): Response
    {
        return $this->view('auth.login', [
            'title' => 'Login',
        ]);
    }

    public function login(Request $request): Response
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            Session::flash('old', $request->all());
            return $this->redirect('/login');
        }

        $user = User::findByEmail((string) $request->input('email'));
        $password = (string) $request->input('password');

        if ($user === null || !password_verify($password, (string) $user['password'])) {
            Session::flash('errors', ['email' => ['Invalid credentials.']]);
            Session::flash('old', $request->all());
            return $this->redirect('/login');
        }

        Session::regenerate();
        Session::set('user_id', $user['id']);
        Session::set('user_name', $user['name']);

        return $this->redirect('/users');
    }

    public function logout(): Response
    {
        Session::forget('user_id');
        Session::forget('user_name');
        Session::regenerate();

        return $this->redirect('/');
    }
}
