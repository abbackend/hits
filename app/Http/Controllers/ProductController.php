<?php

namespace App\Http\Controllers;

use App\Actions\{ProductCreateAction, ProductUpdateAction};
use App\Models\Product;
use Hits\Foundation\Controller;
use Hits\Http\Request;
use Hits\Http\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        return $this->json([
            (new Product)->setId(1)->setName('Product One')->__toArray(),
            (new Product)->setId(2)->setName('Product Two')->__toArray()
        ]);
    }

    public function store(Request $request, ProductCreateAction $action): Response
    {
        $action->setRequest($request)->handle();
        return $this->json('Created', 201);
    }

    public function show(int $id): Response
    {
        return $this->json(['id' => $id, 'status' => 'ok']);
    }

    public function update(int $id, Request $request, ProductUpdateAction $action): Response
    {
        $action->setId($id)->setRequest($request)->handle();
        return $this->json(['id' => $id, 'status' => 'ok']);
    }

    public function destroy(int $id): Response
    {
        return $this->json(['id' => $id, 'status' => 'ok']);
    }
}
