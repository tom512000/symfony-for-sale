<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\AdvertisementRepository;
use App\Repository\CategoryRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CategoryController extends AbstractController
{
    #[Route('/category', name: 'app_category')]
    public function index(CategoryRepository $categoryRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $query = $categoryRepository->queryAllCategories();

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            15
        );

        return $this->render('category/index.html.twig', [
            'pagination' => $pagination,
        ]);
    }

    #[Route('/category/{id<\d+>}', name: 'app_category_show')]
    public function show(Category $category, AdvertisementRepository $advertisementRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $query = $advertisementRepository->queryAllAdByCategory($category);

        $pagination = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            15
        );

        return $this->render('category/show.html.twig', [
            'category' => $category,
            'pagination' => $pagination,
        ]);
    }
}
