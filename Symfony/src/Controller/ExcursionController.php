<?php

namespace App\Controller;

use App\Entity\Excursion;
use App\Repository\ExcursionRepository;
use App\Repository\RouteRepository;
use App\Repository\GuideRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/excursions')]
class ExcursionController extends AbstractController
{
    // READ ALL
    #[Route('', methods: ['GET'])]
    public function index(ExcursionRepository $repository): JsonResponse
    {
        return $this->json($repository->findAll());
    }

    // READ ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(Excursion $excursion): JsonResponse
    {
        return $this->json($excursion);
    }

    // CREATE
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        RouteRepository $routeRepository,
        GuideRepository $guideRepository
    ): JsonResponse {
        $data = $request->toArray();

        $route = $routeRepository->find($data['route_id']);
        $guide = $guideRepository->find($data['guide_id']);

        if (!$route || !$guide) {
            return $this->json([
                'error' => 'Route or guide not found'
            ], 404);
        }

        $excursion = new Excursion();
        $excursion->setName($data['name']);
        $excursion->setDate(
            new \DateTimeImmutable($data['date'])
        );
        $excursion->setPrice((string) $data['price']);
        $excursion->setRoute($route);
        $excursion->setGuide($guide);

        $em->persist($excursion);
        $em->flush();

        return $this->json($excursion, 201);
    }

    // UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(
        Excursion $excursion,
        Request $request,
        EntityManagerInterface $em,
        RouteRepository $routeRepository,
        GuideRepository $guideRepository
    ): JsonResponse {
        $data = $request->toArray();

        $route = $excursion->getRoute();
        $guide = $excursion->getGuide();

        if (isset($data['route_id'])) {
            $route = $routeRepository->find($data['route_id']);
        }

        if (isset($data['guide_id'])) {
            $guide = $guideRepository->find($data['guide_id']);
        }

        if (!$route || !$guide) {
            return $this->json([
                'error' => 'Route or guide not found'
            ], 404);
        }

        $excursion->setName(
            $data['name'] ?? $excursion->getName()
        );

        if (isset($data['date'])) {
            $excursion->setDate(
                new \DateTimeImmutable($data['date'])
            );
        }

        if (isset($data['price'])) {
            $excursion->setPrice((string) $data['price']);
        }

        $excursion->setRoute($route);
        $excursion->setGuide($guide);

        $em->flush();

        return $this->json($excursion);
    }

    // DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(
        Excursion $excursion,
        EntityManagerInterface $em
    ): JsonResponse {
        $em->remove($excursion);
        $em->flush();

        return $this->json([
            'message' => 'Excursion deleted'
        ]);
    }
}
