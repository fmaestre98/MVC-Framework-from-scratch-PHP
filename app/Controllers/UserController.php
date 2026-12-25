<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use Lib\Request;
use Lib\Response;
use Lib\Session;
use Lib\Validator;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $users = array_map([User::class, 'publicAttributes'], User::all());

        if ($request->wantsJson()) {
            return $this->json($users);
        }

        return $this->view('users.index', [
            'title' => 'Users',
            'users' => $users,
        ]);
    }

    public function show(Request $request, string $id): Response
    {
        $user = User::find($id);
        if ($user === null) {
            return $this->view('errors.404', ['title' => 'Not found']);
        }

        $user = User::publicAttributes($user);
        if ($request->wantsJson()) {
            return $this->json($user);
        }

        return $this->view('users.show', [
            'title' => $user['name'],
            'user' => $user,
        ]);
    }

    public function create(): Response
    {
        return $this->view('users.create', [
            'title' => 'Create user',
        ]);
    }

    public function store(Request $request): Response
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6|max:255',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            Session::flash('old', $request->all());
            return $this->redirect('/users/create');
        }

        $data = $validator->validated();
        if (User::findByEmail((string) $data['email']) !== null) {
            Session::flash('errors', ['email' => ['Email is already registered.']]);
            Session::flash('old', $request->all());
            return $this->redirect('/users/create');
        }

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
        ]);

        Session::flash('status', 'User created.');
        return $this->redirect('/users');
    }
}
