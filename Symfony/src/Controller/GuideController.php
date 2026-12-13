<?php

namespace App\Controller;
use App\Service\FilterPaginationService;
use App\Entity\Guide;
use App\Repository\GuideRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/guides')]
class GuideController extends AbstractController
{
    // READ ALL
    #[Route('', methods: ['GET'])]
public function index(
    GuideRepository $repository,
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
            'language' => [
                'field' => 'language',
                'type' => 'string'
            ],
        ]
    );

    return $this->json($result);
}

    // READ ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(Guide $guide): JsonResponse
    {
        return $this->json($guide);
    }

    // CREATE
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = $request->toArray();

        $guide = new Guide();
        $guide->setName($data['name']);
        $guide->setEmail($data['email']);
        $guide->setPhone($data['phone']);
        $guide->setLanguage($data['language']);

        $em->persist($guide);
        $em->flush();

        return $this->json($guide, 201);
    }

    // UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(
        Guide $guide,
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = $request->toArray();

        $guide->setName($data['name'] ?? $guide->getName());
        $guide->setEmail($data['email'] ?? $guide->getEmail());
        $guide->setPhone($data['phone'] ?? $guide->getPhone());
        $guide->setLanguage($data['language'] ?? $guide->getLanguage());

        $em->flush();

        return $this->json($guide);
    }

    // DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(
        Guide $guide,
        EntityManagerInterface $em
    ): JsonResponse {
        $em->remove($guide);
        $em->flush();

        return $this->json(['message' => 'Guide deleted']);
    }
}
