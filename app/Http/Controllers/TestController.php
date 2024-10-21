<?php

namespace App\Http\Controllers;

use Hits\Foundation\Controller;
use Hits\Http\Response;

class TestController extends Controller
{
    public function show(int $id): Response
    {
        return $this->json('Welcome Back! Get from ' . self::class . ' with id ' . $id);
    }

    public function showItem(int $id, int $itemId): Response
    {
        return $this->json("Showing {$id} with item id {$itemId}");
    }
}
