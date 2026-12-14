<?php

namespace App\Controller;

use App\Entity\ProgrammingLanguage;
use App\Repository\ProgrammingLanguageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/master-data/bahasa-pemrograman')]
final class ProgrammingLanguageController extends AbstractController
{
    // Menampilkan daftar bahasa pemrograman
    #[Route('', name: 'app_programming_language', methods: ['GET'])]
    public function index(
        ProgrammingLanguageRepository $programmingLanguageRepository
    ): Response {
        $languages = $programmingLanguageRepository->findBy([], ['id' => 'ASC']);

        return $this->render('master_data/bahasa_pemrograman.html.twig', [
            'languages' => $languages,
        ]);
    }

    // Menambahkan bahasa pemrograman
    #[Route('/tambah', name: 'app_programming_language_new', methods: ['POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $language = new ProgrammingLanguage();

        $language->setName($request->request->get('name', ''));
        $language->setType($request->request->get('type', ''));
        $language->setDescription($request->request->get('description', ''));
        $language->setStatus('Aktif');

        $entityManager->persist($language);
        $entityManager->flush();

        $this->addFlash('success', 'Bahasa pemrograman berhasil ditambahkan.');

        return $this->redirectToRoute('app_programming_language');
    }

    // Mengedit bahasa pemrograman
    #[Route('/edit/{id}', name: 'app_programming_language_edit', methods: ['POST'])]
    public function edit(
        int $id,
        Request $request,
        ProgrammingLanguageRepository $programmingLanguageRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $language = $programmingLanguageRepository->find($id);

        if (!$language) {
            throw $this->createNotFoundException(
                'Bahasa pemrograman tidak ditemukan.'
            );
        }

        $language->setName($request->request->get('name', ''));
        $language->setType($request->request->get('type', ''));
        $language->setDescription($request->request->get('description', ''));

        $entityManager->flush();

        $this->addFlash('success', 'Bahasa pemrograman berhasil diperbarui.');

        return $this->redirectToRoute('app_programming_language');
    }

    // Menghapus bahasa pemrograman
    #[Route('/hapus/{id}', name: 'app_programming_language_delete', methods: ['POST'])]
    public function delete(
        int $id,
        ProgrammingLanguageRepository $programmingLanguageRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $language = $programmingLanguageRepository->find($id);

        if (!$language) {
            throw $this->createNotFoundException(
                'Bahasa pemrograman tidak ditemukan.'
            );
        }

        $entityManager->remove($language);
        $entityManager->flush();

        $this->addFlash('success', 'Bahasa pemrograman berhasil dihapus.');

        return $this->redirectToRoute('app_programming_language');
    }
}
