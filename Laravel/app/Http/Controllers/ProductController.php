<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    private function loadProducts(): array
    {
        $file = storage_path('app/products.json');

        if (!file_exists($file)) {
            return [
                [
                    'id' => 1,
                    'name' => 'Laptop',
                    'description' => 'Apple MacBook Air',
                    'price' => 999
                ],
                [
                    'id' => 2,
                    'name' => 'Phone',
                    'description' => 'Apple iPhone',
                    'price' => 799
                ],
                [
                    'id' => 3,
                    'name' => 'Tablet',
                    'description' => 'Apple iPad',
                    'price' => 499
                ]
            ];
        }

        return json_decode(file_get_contents($file), true);
    }

    private function saveProducts(array $products): void
    {
        file_put_contents(
            storage_path('app/products.json'),
            json_encode(array_values($products), JSON_PRETTY_PRINT),
            LOCK_EX
        );
    }

    public function getProducts(): JsonResponse
    {
        return response()->json([
            'data' => $this->loadProducts()
        ]);
    }

    public function getProductItem(int $id): JsonResponse
    {
        foreach ($this->loadProducts() as $product) {
            if ($product['id'] === $id) {
                return response()->json([
                    'data' => $product
                ]);
            }
        }

        return response()->json([
            'error' => 'Product not found'
        ], 404);
    }

    public function createProduct(Request $request): JsonResponse
    {
        $products = $this->loadProducts();

        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0'
        ]);

        $id = empty($products)
            ? 1
            : max(array_column($products, 'id')) + 1;

        $product = [
            'id' => $id,
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price']
        ];

        $products[] = $product;
        $this->saveProducts($products);

        return response()->json([
            'data' => $product
        ], 201);
    }

    public function updateProduct(int $id, Request $request): JsonResponse
    {
        $products = $this->loadProducts();

        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0'
        ]);

        foreach ($products as $key => $product) {
            if ($product['id'] === $id) {
                $products[$key] = [
                    'id' => $id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'price' => $data['price']
                ];

                $this->saveProducts($products);

                return response()->json([
                    'data' => $products[$key]
                ]);
            }
        }

        return response()->json([
            'error' => 'Product not found'
        ], 404);
    }

    public function deleteProduct(int $id): JsonResponse
    {
        $products = $this->loadProducts();

        foreach ($products as $key => $product) {
            if ($product['id'] === $id) {
                unset($products[$key]);
                $this->saveProducts($products);

                return response()->json([
                    'message' => 'Product deleted successfully'
                ]);
            }
        }

        return response()->json([
            'error' => 'Product not found'
        ], 404);
    }
}
