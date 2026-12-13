<?php

namespace App\Controller;

use App\Entity\Tourist;
use App\Repository\TouristRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/tourists')]
class TouristController extends AbstractController
{
    // READ ALL
    #[Route('', methods: ['GET'])]
    public function index(TouristRepository $repository): JsonResponse
    {
        return $this->json($repository->findAll());
    }

    // READ ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(Tourist $tourist): JsonResponse
    {
        return $this->json($tourist);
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
