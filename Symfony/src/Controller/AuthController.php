<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class AuthController extends AbstractController
{
    #[Route('/api/register', methods: ['POST'])]
    public function register(
        Request $request,
        UserRepository $repository,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $data = $request->toArray();

        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        if (!is_string($email) || !is_string($password)) {
            return $this->json([
                'message' => 'Invalid input'
            ], 400);
        }

        $email = strtolower(trim($email));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 180) {
            return $this->json([
                'message' => 'Invalid email'
            ], 400);
        }

        if (strlen($password) < 8) {
            return $this->json([
                'message' => 'Password must contain at least 8 characters'
            ], 400);
        }

        if ($repository->findOneBy(['email' => $email])) {
            return $this->json([
                'message' => 'User already exists'
            ], 409);
        }

        $user = new User();

        $user->setEmail($email);
        $user->setRoles(['ROLE_CLIENT']);

        $user->setPassword(
            $passwordHasher->hashPassword($user, $password)
        );

        $entityManager->persist($user);
        $entityManager->flush();

        return $this->json([
            'message' => 'User registered successfully',
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'roles' => $user->getRoles()
        ], 201);
    }

    #[Route('/api/login', methods: ['POST'])]
    public function login(): JsonResponse
    {
        return $this->json([
            'message' => 'Authentication required'
        ], 401);
    }
}