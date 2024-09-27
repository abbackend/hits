<?php

namespace Hits\Foundation;

use Hits\Http\Response;

abstract class Controller
{
    protected function json(mixed $content = '', int $code = 200): Response
    {
        return new Response($content, $code, ['Content-Type' => 'application/json']);
    }
}
