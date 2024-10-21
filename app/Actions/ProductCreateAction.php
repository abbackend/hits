<?php

namespace App\Actions;

use App\Models\Product;
use Exception;
use Hits\Foundation\Accessors;
use Hits\Foundation\Action;
use Hits\Http\Request;

class ProductCreateAction extends Action
{
    use Accessors;

    private Request $request;
    public function handle(): void
    {
        $this->createRecord($this->request, function (Product $product) {
            $this->sendNotification($product);
        });
    }

    private function createRecord(Request $request, callable $callback): Product
    {
        try {
            // Create a new Product instance and set its properties
            $product = (new Product())
                ->setId(1)
                ->setName($request->get('name'));

            // Execute the callback with the created product
            $callback($product);

            return $product;
        } catch (Exception $exception) {
            // Optionally log the exception here for debugging
            throw new Exception("Failed to create product: " . $exception->getMessage());
        }
    }


    private function sendNotification(Product $product): bool
    {
        // Send notification to user or admin
        return true;
    }
}
