<?php

namespace App\Services;

use Hits\Http\Request;

class HomeService
{
    public function __construct(private Request $request) {}
}
