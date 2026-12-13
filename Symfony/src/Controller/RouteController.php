<?php

namespace App\Controller;

use App\Entity\Route as TravelRoute;
use App\Repository\RouteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/routes')]
class RouteController extends AbstractController
{
    // READ ALL
    #[Route('', methods: ['GET'])]
    public function index(RouteRepository $repository): JsonResponse
    {
        return $this->json($repository->findAll());
    }

    // READ ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(TravelRoute $route): JsonResponse
    {
        return $this->json($route);
    }

    // CREATE
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = $request->toArray();

        $route = new TravelRoute();
        $route->setName($data['name']);
        $route->setDescription($data['description']);
        $route->setDestination($data['destination']);
        $route->setDuration($data['duration']);

        $em->persist($route);
        $em->flush();

        return $this->json($route, 201);
    }

    // UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(
        TravelRoute $route,
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = $request->toArray();

        $route->setName($data['name'] ?? $route->getName());
        $route->setDescription($data['description'] ?? $route->getDescription());
        $route->setDestination($data['destination'] ?? $route->getDestination());
        $route->setDuration($data['duration'] ?? $route->getDuration());

        $em->flush();

        return $this->json($route);
    }

    // DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(
        TravelRoute $route,
        EntityManagerInterface $em
    ): JsonResponse {
        $em->remove($route);
        $em->flush();

        return $this->json(['message' => 'Route deleted']);
    }
}
