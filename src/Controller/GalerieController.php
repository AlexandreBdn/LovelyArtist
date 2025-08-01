<?php

namespace App\Controller;

use App\Entity\Like;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\OeuvreRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Oeuvre;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\LikeRepository;



final class GalerieController extends AbstractController
{
#[Route('/galerie', name: 'app_galerie')]
public function index(OeuvreRepository $oeuvreRepository, Request $request): Response
{
    // Top 3 du jour
    $topOeuvres = $oeuvreRepository->findTopOeuvresOfToday();

    // Pagination pour œuvres mises en avant
    $page = $request->query->getInt('page', 1);
    $limit = 5;

    $totalOeuvres = $oeuvreRepository->countMisesEnAvant();
    $totalPages = ceil($totalOeuvres / $limit);

    $oeuvresMisesEnAvant = $oeuvreRepository->findMisesEnAvantPaginated($page, $limit);

    return $this->render('galerie/index.html.twig', [
        'topOeuvres' => $topOeuvres,
        'oeuvresMisesEnAvant' => $oeuvresMisesEnAvant,
        'page' => $page,
        'totalPages' => $totalPages,
    ]);
}


#[Route('/like/{id}', name: 'oeuvre_like', methods: ['POST'])]
public function like(
    Request $request,
    Oeuvre $oeuvre,
    EntityManagerInterface $em,
    LikeRepository $likeRepository
): JsonResponse {
    $data = json_decode($request->getContent(), true);
    $liked = $data['liked'] ?? false;

    $existingLike = $likeRepository->findOneBy([
        'oeuvre' => $oeuvre,
        'user' => $this->getUser(),
    ]);

    if ($existingLike) {
        if (!$liked) {
            $em->remove($existingLike);
            $em->flush();
        }
    } else {
        if ($liked) {
            $like = new Like();
            $like->setOeuvre($oeuvre);
            $like->setUser($this->getUser());
            $like->setCreatedAt(new \DateTimeImmutable());
            $em->persist($like);
            $em->flush();
        }
    }

    // Compter le total des likes
    $totalLikes = $likeRepository->count(['oeuvre' => $oeuvre]);

    return $this->json([
        'likes' => $totalLikes,
    ]);
}


}