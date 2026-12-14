<?php

namespace App\Controller;

use App\Entity\Database;
use App\Repository\DatabaseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/master-data/database')]
final class DatabaseController extends AbstractController
{
    // Menampilkan daftar database
    #[Route('', name: 'app_database', methods: ['GET'])]
    public function index(
        DatabaseRepository $databaseRepository
    ): Response {
        $databases = $databaseRepository->findBy([], ['id' => 'ASC']);

        return $this->render('master_data/database.html.twig', [
            'databases' => $databases,
        ]);
    }

    // Menambahkan database
    #[Route('/tambah', name: 'app_database_new', methods: ['POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $database = new Database();

        $database->setName($request->request->get('name', ''));
        $database->setType($request->request->get('type', ''));
        $database->setDescription($request->request->get('description', ''));
        $database->setStatus('Aktif');

        $entityManager->persist($database);
        $entityManager->flush();

        $this->addFlash('success', 'Database berhasil ditambahkan.');

        return $this->redirectToRoute('app_database');
    }

    // Mengedit database
    #[Route('/edit/{id}', name: 'app_database_edit', methods: ['POST'])]
    public function edit(
        int $id,
        Request $request,
        DatabaseRepository $databaseRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $database = $databaseRepository->find($id);

        if (!$database) {
            throw $this->createNotFoundException(
                'Database tidak ditemukan.'
            );
        }

        $database->setName($request->request->get('name', ''));
        $database->setType($request->request->get('type', ''));
        $database->setDescription($request->request->get('description', ''));

        $entityManager->flush();

        $this->addFlash('success', 'Database berhasil diperbarui.');

        return $this->redirectToRoute('app_database');
    }

    // Menghapus database
    #[Route('/hapus/{id}', name: 'app_database_delete', methods: ['POST'])]
    public function delete(
        int $id,
        DatabaseRepository $databaseRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $database = $databaseRepository->find($id);

        if (!$database) {
            throw $this->createNotFoundException(
                'Database tidak ditemukan.'
            );
        }

        $entityManager->remove($database);
        $entityManager->flush();

        $this->addFlash('success', 'Database berhasil dihapus.');

        return $this->redirectToRoute('app_database');
    }
}
