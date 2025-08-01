<?php

namespace App\Controller;

use App\Entity\Ecriture;
use App\Form\EcritureTypeForm;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\EcritureRepository;


final class EcritureController extends AbstractController
{

#[Route('/ecriture', name: 'ecriture_list')]
public function list(
    EcritureRepository $ecritureRepository,
    Request $request
): Response {
    $page = $request->query->getInt('page', 1);
    $limit = 5;

    $ecritures = $ecritureRepository->findPaginated($page, $limit);
    $totalEcritures = $ecritureRepository->countAll();
    $totalPages = ceil($totalEcritures / $limit);

    $top3Ecritures = $ecritureRepository->findTop3ThisMonth();

    return $this->render('ecriture/list.html.twig', [
        'ecritures' => $ecritures,
        'page' => $page,
        'totalPages' => $totalPages,
        'top3Ecritures' => $top3Ecritures,
    ]);
}


    #[Route('/ecriture/new', name: 'ecriture_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
            $ecriture = new Ecriture();

            $form = $this->createForm(EcritureTypeForm::class, $ecriture);

            $form->handleRequest($request);

            $file = $form->get('imageFile')->getData();

            if ($file) {
                $newFilename = uniqid().'.'.$file->guessExtension();
                $file->move(
                    $this->getParameter('uploads_directory'),
                    $newFilename
                );
                $ecriture->setImagePath('uploads/'.$newFilename);
            }


            if ($form->isSubmitted() && $form->isValid()){
                $ecriture->setCreatedAt(new \DateTimeImmutable());
                $ecriture->setUser($this->getUser()); // si l’utilisateur doit être lié

                $em->persist($ecriture);
                $em->flush();

                $this->addFlash('succes','Ecriture enregistree !');

                return $this->redirectToRoute(('ecriture_list'));
            }

        return $this->render('ecriture/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
