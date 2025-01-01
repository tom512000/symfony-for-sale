<?php

namespace App\Controller;

use App\Entity\Advertisement;
use App\Form\AdvertisementType;
use App\Repository\AdvertisementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdvertisementController extends AbstractController
{
    #[Route('/advertisement', name: 'app_advertisement')]
    public function index(AdvertisementRepository $advertisementRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $query = $advertisementRepository->queryAllOrderedByDate($request->query->get('search'));

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('advertisement/index.html.twig', [
            'pagination' => $pagination,
        ]);
    }

    #[Route('/advertisement/new', name: 'app_advertisement_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $advertisement = new Advertisement();
        $form = $this->createForm(AdvertisementType::class, $advertisement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $category = $form->get('category')->getData();
            $advertisement->setCategory($category);

            $entityManager->persist($advertisement);
            $entityManager->flush();

            return $this->redirectToRoute('app_advertisement_show', [
                'id' => $advertisement->getId(),
            ]);
        } elseif ($form->isSubmitted() && !$form->isValid()) {
            return $this->render('advertisement/new.html.twig', [
                'form' => $form->createView(),
            ]);
        }

        return $this->render('advertisement/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/advertisement/{id<\d+>}', name: 'app_advertisement_show', methods: ['GET'])]
    public function show(
        #[MapEntity(expr: 'repository.findOneByIdWithCategory(id)')]
        Advertisement $advertisement,
    ): Response {
        return $this->render('advertisement/show.html.twig', [
            'advertisement' => $advertisement,
        ]);
    }

    #[Route('advertisement/{id<\d+>}/edit', name: 'app_advertisement_update')]
    public function edit(
        EntityManagerInterface $entityManager,
        Request $request,
        #[MapEntity(expr: 'repository.findOneByIdWithCategory(id)')]
        Advertisement $advertisement,
    ): Response {
        $form = $this->createForm(AdvertisementType::class, $advertisement);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $advertisement = $form->getData();
            $advertisement->setUpdatedAt(new \DateTimeImmutable());

            $entityManager->persist($advertisement);
            $entityManager->flush();

            return $this->redirectToRoute('app_advertisement_show', [
                'id' => $advertisement->getId(),
            ]);
        }

        return $this->render('advertisement/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('advertisement/{id<\d+>}/delete', name: 'app_advertisement_delete', methods: ['POST'])]
    public function delete(Request $request, Advertisement $advertisement, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$advertisement->getId(), $request->request->get('_token'))) {
            $entityManager->remove($advertisement);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_advertisement', [], Response::HTTP_SEE_OTHER);
    }
}
