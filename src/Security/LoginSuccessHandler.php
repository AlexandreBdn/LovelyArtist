<?php

// src/Security/LoginSuccessHandler.php
namespace App\Security;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use App\Entity\User;

class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function onAuthenticationSuccess(Request $request, TokenInterface $token): JsonResponse
    {
        $user = $token->getUser();

        // Vérifie si c'est bien ton entité User
        if ($user instanceof User) {
            return new JsonResponse([
                'message' => 'Connexion réussie',
                'user_id' => $user->getId(),
                'role'    => $user->getRole(),
            ]);
        }

        // Sinon, retourne au moins le username
        return new JsonResponse([
            'message' => 'Connexion réussie',
            'user'    => (string) $user,
        ]);
    }
}
