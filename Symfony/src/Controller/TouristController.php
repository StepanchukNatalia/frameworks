<?php

namespace App\Controller;

use App\Entity\Tourist;
use App\Repository\TouristRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\FilterPaginationService;

#[Route('/api/tourists')]
class TouristController extends AbstractController
{
    // READ ALL
   #[Route('', methods: ['GET'])]
public function index(
    TouristRepository $repository,
    Request $request,
    FilterPaginationService $service
): JsonResponse {
    $result = $service->paginate(
        $repository,
        $request,
        [
            'id' => [
                'field' => 'id',
                'type' => 'integer'
            ],
            'name' => [
                'field' => 'name',
                'type' => 'string'
            ],
            'email' => [
                'field' => 'email',
                'type' => 'string'
            ],
            'phone' => [
                'field' => 'phone',
                'type' => 'string'
            ],
        ]
    );

    return $this->json($result);
}

    // CREATE
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = $request->toArray();

        $tourist = new Tourist();
        $tourist->setName($data['name']);
        $tourist->setEmail($data['email']);
        $tourist->setPhone($data['phone']);

        $em->persist($tourist);
        $em->flush();

        return $this->json($tourist, 201);
    }

    // UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(
        Tourist $tourist,
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = $request->toArray();

        $tourist->setName($data['name'] ?? $tourist->getName());
        $tourist->setEmail($data['email'] ?? $tourist->getEmail());
        $tourist->setPhone($data['phone'] ?? $tourist->getPhone());

        $em->flush();

        return $this->json($tourist);
    }

    // DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(
        Tourist $tourist,
        EntityManagerInterface $em
    ): JsonResponse {
        $em->remove($tourist);
        $em->flush();

        return $this->json(['message' => 'Tourist deleted']);
    }
}
