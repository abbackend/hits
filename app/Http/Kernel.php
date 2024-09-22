<?php

namespace App\Http;

use Hits\Http\Kernel as HttpKernel;
use Hits\Routing\RouteRegistrar;

class Kernel extends HttpKernel
{
    public function register(): void
    {
        $this->bootWebRoute();
        $this->bootApiRoute();
    }

    public function bootWebRoute(): void
    {
        $this->addRoute(
            RouteRegistrar::routePath('routes/web.php')
        );
    }

    public function bootApiRoute(): void
    {
        $this->addRoute(
            RouteRegistrar::routePath('routes/api.php')
                ->prefix('api')
        );
    }
}