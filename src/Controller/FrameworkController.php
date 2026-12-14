<?php

namespace App\Controller;

use App\Entity\Framework;
use App\Repository\FrameworkRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/master-data/framework')]
final class FrameworkController extends AbstractController
{
    #[Route('', name: 'app_framework', methods: ['GET'])]
    public function index(FrameworkRepository $frameworkRepository): Response
    {
        return $this->render('master_data/framework.html.twig', [
            'frameworks' => $frameworkRepository->findBy([], ['id' => 'ASC']),
        ]);
    }

    #[Route('/tambah', name: 'app_framework_new', methods: ['POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $framework = new Framework();

        $framework->setName($request->request->get('name', ''));
        $framework->setType($request->request->get('type', ''));
        $framework->setDescription($request->request->get('description', ''));
        $framework->setStatus('Aktif');

        $entityManager->persist($framework);
        $entityManager->flush();

        $this->addFlash('success', 'Framework berhasil ditambahkan.');

        return $this->redirectToRoute('app_framework');
    }

    #[Route('/edit/{id}', name: 'app_framework_edit', methods: ['POST'])]
    public function edit(
        int $id,
        Request $request,
        FrameworkRepository $frameworkRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $framework = $frameworkRepository->find($id);

        if (!$framework) {
            throw $this->createNotFoundException('Framework tidak ditemukan.');
        }

        $framework->setName($request->request->get('name', ''));
        $framework->setType($request->request->get('type', ''));
        $framework->setDescription($request->request->get('description', ''));

        $entityManager->flush();

        $this->addFlash('success', 'Framework berhasil diperbarui.');

        return $this->redirectToRoute('app_framework');
    }

    #[Route('/hapus/{id}', name: 'app_framework_delete', methods: ['POST'])]
    public function delete(
        int $id,
        FrameworkRepository $frameworkRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $framework = $frameworkRepository->find($id);

        if (!$framework) {
            throw $this->createNotFoundException('Framework tidak ditemukan.');
        }

        $entityManager->remove($framework);
        $entityManager->flush();

        $this->addFlash('success', 'Framework berhasil dihapus.');

        return $this->redirectToRoute('app_framework');
    }
}
