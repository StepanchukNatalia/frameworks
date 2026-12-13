<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    private const FILE = __DIR__ . '/../../var/products.json';

    private function loadProducts(): array
    {
        if (!file_exists(self::FILE)) {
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

        return json_decode(file_get_contents(self::FILE), true);
    }

    private function saveProducts(array $products): void
    {
        file_put_contents(
            self::FILE,
            json_encode(array_values($products), JSON_PRETTY_PRINT),
            LOCK_EX
        );
    }

    #[Route('/products', name: 'get_products', methods: ['GET'])]
    public function getProducts(): JsonResponse
    {
        return new JsonResponse([
            'data' => $this->loadProducts()
        ]);
    }

    #[Route('/products/{id}', name: 'get_product', methods: ['GET'])]
    public function getProductItem(int $id): JsonResponse
    {
        foreach ($this->loadProducts() as $product) {
            if ($product['id'] === $id) {
                return new JsonResponse(['data' => $product]);
            }
        }

        return new JsonResponse([
            'error' => 'Product not found'
        ], 404);
    }

    #[Route('/products', name: 'create_product', methods: ['POST'])]
    public function createProduct(Request $request): JsonResponse
    {
        $products = $this->loadProducts();
        $data = json_decode($request->getContent(), true);

        if (!isset($data['name'], $data['description'], $data['price'])) {
            return new JsonResponse([
                'error' => 'Invalid product data'
            ], 400);
        }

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

        return new JsonResponse(['data' => $product], 201);
    }

    #[Route('/products/{id}', name: 'update_product', methods: ['PUT'])]
    public function updateProduct(int $id, Request $request): JsonResponse
    {
        $products = $this->loadProducts();
        $data = json_decode($request->getContent(), true);

        if (!isset($data['name'], $data['description'], $data['price'])) {
            return new JsonResponse([
                'error' => 'Invalid product data'
            ], 400);
        }

        foreach ($products as $key => $product) {
            if ($product['id'] === $id) {
                $products[$key] = [
                    'id' => $id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'price' => $data['price']
                ];

                $this->saveProducts($products);

                return new JsonResponse([
                    'data' => $products[$key]
                ]);
            }
        }

        return new JsonResponse([
            'error' => 'Product not found'
        ], 404);
    }

    #[Route('/products/{id}', name: 'delete_product', methods: ['DELETE'])]
    public function deleteProduct(int $id): JsonResponse
    {
        $products = $this->loadProducts();

        foreach ($products as $key => $product) {
            if ($product['id'] === $id) {
                unset($products[$key]);
                $this->saveProducts($products);

                return new JsonResponse([
                    'message' => 'Product deleted successfully'
                ]);
            }
        }

        return new JsonResponse([
            'error' => 'Product not found'
        ], 404);
    }
}
