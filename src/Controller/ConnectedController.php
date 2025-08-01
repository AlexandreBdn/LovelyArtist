<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;
use Symfony\Component\Security\Http\Authenticator\FormLoginAuthenticator;

use App\Repository\UserRepository;





final class ConnectedController extends AbstractController
{

// permet a un utilisateur deja inscrit de se connecter

//-> get  affiche la page de connection

    #[Route('/login', name: 'user_login', methods: ['GET'])]
public function showLoginForm(): Response
{
    return $this->render('user/login.html.twig');
}


// -> post verifie l email et le mot de passe 

//     #[Route('/login', name: 'user_login_submit', methods: ['POST'])]
// public function login(
//     Request $request,
//     UserRepository $userRepository,
//     UserPasswordHasherInterface $hasher
// ): JsonResponse {
//     $data = json_decode($request->getContent(), true);

//     $user = $userRepository->findOneBy(['email' => $data['email']]);

//     if (!$user || !$hasher->isPasswordValid($user, $data['password'])) {
//         return new JsonResponse(['error' => 'Identifiants invalides'], 401);
//     }

//     // ✅ Stocke l'utilisateur en session (ou génère un token si tu préfères)
//     $session = $request->getSession();
//     $session->set('user_id', $user->getId());
//     $session->set('role', $user->getRole());
//     $session->set('username', $user->getUsername());

//     return new JsonResponse(['message' => 'Connexion réussie', 'role' => $user->getRole()]);
// }





#[Route('/login', name: 'user_login_submit', methods: ['POST'])]
public function login(
    Request $request,
    UserRepository $userRepository,
    UserPasswordHasherInterface $hasher,
    UserAuthenticatorInterface $userAuthenticator,
    FormLoginAuthenticator $authenticator
): JsonResponse {
    $data = json_decode($request->getContent(), true);

    $user = $userRepository->findOneBy(['email' => $data['email']]);

    if (!$user || !$hasher->isPasswordValid($user, $data['password'])) {
        return new JsonResponse(['error' => 'Identifiants invalides'], 401);
    }

    // Authentifie l'utilisateur et génère un token sécurisé
    $userAuthenticator->authenticateUser(
        $user,
        $authenticator,
        $request
    );

    return new JsonResponse([
        'message' => 'Connexion réussie',
        'role'    => $user->getRole(),
    ]);
}


# -> login user 
#[Route('/user_connected', name: 'me', methods: ['GET'])]
public function userConnected(Request $request, UserRepository $userRepository): JsonResponse
{
    $user = $this->getUser();

   if (!$user || !$user instanceof \App\Entity\User) {
    return new JsonResponse(['error' => 'Not logged in'], 401);
}

    return new JsonResponse([
        'connected' => true,
        'id' => $user->getId(),
        'username' => $user->getUsername(),
        'role' => $user->getRole(),
        // ajoute ce que tu veux ici
    ]);
}

# -> good path with role

#[Route('/profil', name: 'user_profil')]
public function userProfileRedirect(): Response
{
    $user = $this->getUser();

    if (!$user) {
        return $this->redirectToRoute('user_login');
    }

    $roles = $user->getRoles();
    $role = $roles[0] ?? null;

    // Pour débug :
    // return $this->json($roles);

    if ($role === 'illustrateur' || $role === 'ROLE_ILLUSTRATEUR') {
        return $this->redirectToRoute('illustrator_profile');
    }

    if ($role === 'auteur' || $role === 'ROLE_AUTEUR') {
        return $this->redirectToRoute('author_profile');
    }

    return $this->redirectToRoute('app_home');
}


}

