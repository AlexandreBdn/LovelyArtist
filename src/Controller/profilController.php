<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// route vers le profil de l utilisateur

final class profilController extends AbstractController
{
#[Route('/profil/illustrateur', name: 'illustrator_profile')]
public function profileIllustrateur(): Response
{
  $portfolio = [
    ['filename' => '/images/foret.png'],
    ['filename' => '/images/image2.jpg'],
    ['filename' => '/images/image3.jpg'],
];

    $projects = [
        ['name' => 'Manga Y', 'with' => 'AuteurX', 'status' => 'En cours'],
        ['name' => 'Projet Z', 'with' => 'AuteurY', 'status' => 'Recherche partenaire'],
    ];

    return $this->render('user/profile_illustrateur.html.twig', [
        'portfolio' => $portfolio,
        'projects' => $projects,
    ]);
}

#[Route('/profil/auteur', name: 'author_profile')]
public function profilAuteur(): Response
{
    $portfolio = [
    [
        'title' => 'Chapitre 1 - L’Éveil',
        'excerpt' => 'Dans le silence de la forêt, un craquement retentit...',
    ],
    [
        'title' => 'Synopsis Manga Y',
        'excerpt' => 'Un jeune héros découvre un pouvoir ancien lié à son clan...',
    ],
    [
        'title' => 'Nouvelle idée',
        'excerpt' => 'Un thriller psychologique au cœur de Tokyo...',
    ],
];


    $projects = [
        ['name' => 'Manga Y', 'with' => 'IllustrateurX', 'status' => 'En cours'],
        ['name' => 'Projet Z', 'with' => 'IllustrateurY', 'status' => 'Recherche'],
        
    ];

    return $this->render('user/profile_auteur.html.twig', [
        'portfolio' => $portfolio,
        'projects' => $projects
    ]);
}



}