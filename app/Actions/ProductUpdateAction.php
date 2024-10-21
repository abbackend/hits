<?php

namespace App\Actions;

use App\Models\Product;
use Exception;
use Hits\Foundation\Accessors;
use Hits\Foundation\Action;
use Hits\Http\Request;

class ProductUpdateAction extends Action
{
    use Accessors;

    private int $id;
    private Request $request;
    public function handle(): void
    {
        $this->updateRecord($this->id, $this->request, function (Product $product) {
            $this->sendNotification($product);
        });
    }

    private function updateRecord(int $id, Request $request, callable $callback): Product
    {
        try {
            // Find a Product instance and set its properties
            $product = Product::find($id);
            $product->setName($request->get('name'));

            // Execute the callback with the updated product
            $callback($product);

            return $product;
        } catch (Exception $exception) {
            // Optionally log the exception here for debugging
            throw new Exception("Failed to update product: " . $exception->getMessage());
        }
    }


    private function sendNotification(Product $product): bool
    {
        // Send notification to user or admin
        return true;
    }
}
