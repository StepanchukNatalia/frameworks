<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/users')]
#[IsGranted('ROLE_ADMIN')]
class UserController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(
        UserRepository $repository
    ): JsonResponse {
        $users = [];

        foreach ($repository->findAll() as $user) {
            $users[] = [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'roles' => $user->getRoles()
            ];
        }

        return $this->json($users);
    }

    #[Route('/{id}/role', methods: ['PUT'])]
    public function updateRole(
        User $user,
        Request $request,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $data = $request->toArray();
        $role = $data['role'] ?? '';

        $allowedRoles = [
            'ROLE_CLIENT',
            'ROLE_MANAGER',
            'ROLE_ADMIN'
        ];

        if (!in_array($role, $allowedRoles, true)) {
            return $this->json([
                'message' => 'Invalid role'
            ], 400);
        }

        if ($this->getUser() === $user) {
            return $this->json([
                'message' => 'Cannot change your own role'
            ], 403);
        }

        $user->setRoles([$role]);
        $entityManager->flush();

        return $this->json([
            'message' => 'Role updated successfully',
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'roles' => $user->getRoles()
        ]);
    }
}
