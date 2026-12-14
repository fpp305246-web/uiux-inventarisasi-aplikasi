<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/master-data/kategori')]
final class CategoryController extends AbstractController
{
    #[Route('', name: 'app_category', methods: ['GET'])]
    public function index(CategoryRepository $categoryRepository): Response
    {
        return $this->render('master_data/kategori.html.twig', [
            'categories' => $categoryRepository->findBy([], ['id' => 'ASC']),
        ]);
    }

    #[Route('/tambah', name: 'app_category_new', methods: ['POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $category = new Category();
        $category->setName($request->request->get('name', ''));
        $category->setDescription($request->request->get('description', ''));
        $category->setStatus($request->request->get('status', 'Aktif'));

        $entityManager->persist($category);
        $entityManager->flush();

        $this->addFlash('success', 'Kategori berhasil ditambahkan.');

        return $this->redirectToRoute('app_category');
    }

    #[Route('/edit/{id}', name: 'app_category_edit', methods: ['POST'])]
    public function edit(
        int $id,
        Request $request,
        CategoryRepository $categoryRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $category = $categoryRepository->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Kategori tidak ditemukan.');
        }

        $category->setName($request->request->get('name', ''));
        $category->setDescription($request->request->get('description', ''));
        $category->setStatus($request->request->get('status', 'Aktif'));

        $entityManager->flush();

        $this->addFlash('success', 'Kategori berhasil diperbarui.');

        return $this->redirectToRoute('app_category');
    }

    #[Route('/hapus/{id}', name: 'app_category_delete', methods: ['POST'])]
    public function delete(
        int $id,
        CategoryRepository $categoryRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $category = $categoryRepository->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Kategori tidak ditemukan.');
        }

        $entityManager->remove($category);
        $entityManager->flush();

        $this->addFlash('success', 'Kategori berhasil dihapus.');

        return $this->redirectToRoute('app_category');
    }
}
