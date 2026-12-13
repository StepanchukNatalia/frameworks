<?php

namespace App\Controller;

use App\Entity\Booking;
use App\Repository\BookingRepository;
use App\Repository\TouristRepository;
use App\Repository\ExcursionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\FilterPaginationService;

#[Route('/api/bookings')]
class BookingController extends AbstractController
{
    // READ ALL
    #[Route('', methods: ['GET'])]
public function index(
    BookingRepository $repository,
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
            'booking_date' => [
                'field' => 'bookingDate',
                'type' => 'date'
            ],
            'status' => [
                'field' => 'status',
                'type' => 'string'
            ],
            'tourist_id' => [
                'field' => 'tourist',
                'type' => 'relation'
            ],
            'excursion_id' => [
                'field' => 'excursion',
                'type' => 'relation'
            ],
        ]
    );

    return $this->json($result);
}

    // CREATE
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        TouristRepository $touristRepository,
        ExcursionRepository $excursionRepository
    ): JsonResponse {
        $data = $request->toArray();

        $tourist = $touristRepository->find($data['tourist_id']);
        $excursion = $excursionRepository->find($data['excursion_id']);

        if (!$tourist || !$excursion) {
            return $this->json([
                'error' => 'Tourist or excursion not found'
            ], 404);
        }

        $booking = new Booking();

        $booking->setBookingDate(
            new \DateTimeImmutable($data['booking_date'])
        );
        $booking->setStatus($data['status']);
        $booking->setTourist($tourist);
        $booking->setExcursion($excursion);

        $em->persist($booking);
        $em->flush();

        return $this->json($booking, 201);
    }

    // UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(
        Booking $booking,
        Request $request,
        EntityManagerInterface $em,
        TouristRepository $touristRepository,
        ExcursionRepository $excursionRepository
    ): JsonResponse {
        $data = $request->toArray();

        $tourist = $booking->getTourist();
        $excursion = $booking->getExcursion();

        if (isset($data['tourist_id'])) {
            $tourist = $touristRepository->find($data['tourist_id']);
        }

        if (isset($data['excursion_id'])) {
            $excursion = $excursionRepository->find($data['excursion_id']);
        }

        if (!$tourist || !$excursion) {
            return $this->json([
                'error' => 'Tourist or excursion not found'
            ], 404);
        }

        if (isset($data['booking_date'])) {
            $booking->setBookingDate(
                new \DateTimeImmutable($data['booking_date'])
            );
        }

        $booking->setStatus(
            $data['status'] ?? $booking->getStatus()
        );

        $booking->setTourist($tourist);
        $booking->setExcursion($excursion);

        $em->flush();

        return $this->json($booking);
    }

    // DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(
        Booking $booking,
        EntityManagerInterface $em
    ): JsonResponse {
        $em->remove($booking);
        $em->flush();

        return $this->json([
            'message' => 'Booking deleted'
        ]);
    }
}