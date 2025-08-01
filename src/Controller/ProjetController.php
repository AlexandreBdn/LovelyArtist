<?php

namespace App\Controller;

use App\Entity\Projet;
use Doctrine\DBAL\Types\JsonType;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\User;

final class ProjetController extends AbstractController
{
    #[Route('/projets', name: 'create_projet', methods:['POST'])]
    public function createProjet(Request $request, EntityManagerInterface $entityManager): JsonResponse //EntityManagerInterface ➔ Injecté automatiquement par Symfony pour gérer la base.
    {
       // recuperer les donnees envoyees en JSON
       $data = json_decode($request->getContent(),true);

       //verification rapide des donnees recues
       if (!isset($data['titre']) || !isset($data['description']) || !isset($data['user_id']))
       {
        return new JsonResponse(['error' => 'Champs manquants'],400);
       }

       //creation de la route vers user
       $user = $entityManager->getRepository(User::class)->find($data['user_id']);
       if(!$user){
        return new JsonResponse(['error' => 'Utilisateur non trouve.'],404);
       }

       //creer un nouveau projet
       $projet = new Projet();
       $projet->setTitre($data['titre']);
       $projet->setDescription($data['description']);
       $projet->setDateCreation(new \DateTimeImmutable()); //maintenant
       $projet->setAuteur($user);

       //statut sera 'en cours' par defaut grace a l'entite !

       //Sauvegarder en base
       $entityManager->persist($projet); // persist() ➔ Dit à Doctrine : "je veux enregistrer cet objet".
       $entityManager->flush(); // flush() ➔ Doctrine envoie réellement l'insertion en base SQL.
       
       return new JsonResponse([
        'message' => 'Projet créé avec succès !',
        'id' => $projet->getId()
        ], 201);
    }

    #[Route('/projets',name: 'list_projets', methods:['GET'])]
    public function listeProjets(EntityManagerInterface $entityManager): JsonResponse
    {
        $projets = $entityManager->getRepository(Projet::class)->findAll();

        $resultats = [];

        foreach ($projets as $projet)
        {
            $resultats[] = [
                'id'=>$projet->getId(),
                'titre'=>$projet->getTitre(),
                'description'=>$projet->getDescription(),
                'status'=>$projet->getStatut(),
                'dateCreation'=> $projet->getDateCreation()->format('Y-m-d H:i:s'),
            ];
        }
        return new JsonResponse($resultats);
    }

    #[Route('/projets/{id}',name: 'detail_projet',methods:['GET'])]
    public function detailProjet(int $id,EntityManagerInterface $entityManager) :JsonResponse
    {
        $projet = $entityManager->getRepository(Projet::class)->find($id);
        if (!$projet)
        {
            return new JsonResponse(['message'=>'Projet non trouve'], 404);
        }
        $resultat = [
            'id'=>$projet->getId(),
            'titre'=>$projet->getTitre(),
            'description'=>$projet->getDescription(),
            'status'=>$projet->getStatut(),
            'dateCreation'=> $projet->getDateCreation()?->format('Y-m-d H:i:s'),
        ];
        return new JsonResponse($resultat);
    }    
}
