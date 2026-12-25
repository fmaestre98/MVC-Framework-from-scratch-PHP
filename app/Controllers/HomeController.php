<?php

declare(strict_types=1);

namespace App\Controllers;

use Lib\Response;
use Lib\Session;

class HomeController extends Controller
{
    public function index(): Response
    {
        return $this->view('home', [
            'title' => 'Home',
            'description' => 'A reusable MVC starter with routing, sessions, CSRF, validation, and PDO.',
            'userId' => Session::get('user_id'),
        ]);
    }

    public function about(): Response
    {
        return $this->view('about', [
            'title' => 'About',
        ]);
    }
}
