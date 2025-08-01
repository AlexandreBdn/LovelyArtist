<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\User;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Repository\UserRepository;





final class UserController extends AbstractController
{
    #[Route('/users', name: 'app_user')]
    public function index(): Response
    {
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
        ]);
    }

    #[Route('/users',name:'list_user',methods:['GET'])]
    public function listUser(EntityManagerInterface $entityManager) : JsonResponse 
    {
        $users = $entityManager->getRepository(User::class)->findAll();
        
        $resultats = [];

        foreach ($users as $user)
        {
            $resultats[] = [
                'id' =>$user->getId(),
                'username'=>$user->getUsername(),
                'email'=>$user->getEmail(),
            ];
        }
        return new JsonResponse($resultats);
    }

    #[Route('/users/{id}',name:'detail_user',methods:['GET'])]
    public function detailUser(int $id,EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $entityManager->getRepository(User::class)->find($id);

        if (!$user)
        {
            return new JsonResponse(['message'=>'Utilisateur non trouve'],404);
        }

        $resultat = [
            'id' =>$user->getId(),
            'username'=>$user->getUsername(),
            'email'=>$user->getEmail(),
        ];
        return new JsonResponse($resultat);
    }

    #[Route('/users/{id}',name:'delete_user',methods:['DELETE'])]
    public function deleteUser(int $id,EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $entityManager->getRepository(User::class)->find($id);

        if (!$user)
        {
            return new JsonResponse(['message'=>'Utilisateur non trouve'],404);
        }

        $entityManager->remove($user);
        $entityManager->flush();

        return new JsonResponse(['message'=>'Utilisateur supprimer avec succes']);
    }
    
    #[Route('/users/{id}',name:'Update_user',methods:['PUT'])]
    public function updateUser(int $id, Request $request, EntityManagerInterface $entityManager,UserPasswordHasherInterface $hasher) : JsonResponse 
    {
          $user = $entityManager->getRepository(USER::class)->find($id);
          
          if (!$user)
          {
            return new JsonResponse(['message'=>'Utilisateur non trouve'],404);
          }

          $data=json_decode($request->getContent(),true);

          if (isset($data['username']))
          {
            $user->setUsername($data['username']);
          }
          if(isset($data['email']))
          {
            $user->setEmail($data['email']);
          }
          if (isset($data['password']))
          {
            $hashedPassword = $hasher->hashPassword($user,$data['password']);
            $user->setPassword($hashedPassword);
          }
          $entityManager->flush();

          return new JsonResponse([
            'message'=> 'Utilisateur mis a jour avec succes',
            'id' => $user->getId(),
          ]);
    }



// Cree un nouveau compte
// -> get affiche le formulaire
 #[Route('/register', name: 'user_register_form', methods : ['GET'])]
 public function showRegisterForm(): Response
 {
    return $this->render('user/register.html.twig');
 }

// -> post enregistre le nouvelle utilisateur

 #[Route('/register', name: 'user_register', methods: ['POST'])]
public function user_register(Request $request, EntityManagerInterface $em,UserPasswordHasherInterface $hasher,ValidatorInterface $validator,UserRepository $userRepository): JsonResponse
{
    $data = json_decode($request->getContent(), true);     
        // creation
        $user = new User();
        $user->setUsername($data['username']);
        $user->setEmail($data['email']);
        $user->setPassword($data['password']);

        $role = $data['role'] ?? 'auteur';
        if (!in_array($role, ['auteur', 'illustrateur'])) {
            $role = 'auteur'; // rôle par défaut si valeur inattendue
        }
        $user->setRole($role);
        // erreur deja utiliser

        $existingUser = $userRepository->findOneBy(['email' => $data['email']]);
        if ($existingUser) {
            return new JsonResponse(['error' => 'Cet email est deja utilise.'], 400);
        }

        $existingUserByUsername = $userRepository->findOneBy(['username' => $data['username']]);
        if ($existingUserByUsername) {
            return new JsonResponse(['error' => 'Ce nom d’utilisateur est deja pris.'], 400);
        }

        //validation
        $errors = $validator->validate($user);
        if (count($errors)>0) 
        {
            $errorMessage = [];
            foreach ($errors as $error)
                $errorMessage[] = $error->getMessage();
            return new JsonResponse(['errors' => $errorMessage],400);
        }
        //hashage apres validation
        $hashedPassword = $hasher->hashPassword($user,$data['password']);
        $user->setPassword($hashedPassword);
        //Envoie
        $em->persist($user);
        $em->flush();
    return new JsonResponse(['message'=> 'Utilisateur cree avec succes !', 'id'=>$user->getId()],201);
}
}