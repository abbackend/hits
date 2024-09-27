<?php

namespace App\Http\Controllers;

use Hits\Foundation\Controller;
use Hits\Http\Request;
use Hits\Http\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        return $this->json('Welcome Back! Get');
    }

    public function indexPost(Request $request): Response
    {
        return $this->json('Welcome Back! Post');
    }

    public function indexApi(): Response
    {
        return $this->json(['id' => 1, 'status' => 'ok']);
    }
}
