<?php

namespace App\Http\Controllers;

use Hits\Foundation\Controller;
use Hits\Http\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        return $this->json('Welcome Back! from ' . self::class);
    }
}
