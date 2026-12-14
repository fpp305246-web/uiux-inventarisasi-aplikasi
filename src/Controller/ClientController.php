<?php

namespace App\Controller;

use App\Entity\Client;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/master-data/klien')]
final class ClientController extends AbstractController
{
    #[Route('', name: 'app_client', methods: ['GET'])]
    public function index(ClientRepository $clientRepository): Response
    {
        return $this->render('master_data/klien.html.twig', [
            'clients' => $clientRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/tambah', name: 'app_client_new', methods: ['POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $client = new Client();
        $client->setName($request->request->get('name', ''));
        $client->setType($request->request->get('type', ''));
        $client->setDescription($request->request->get('description', ''));

        $entityManager->persist($client);
        $entityManager->flush();

        $this->addFlash('success', 'Klien berhasil ditambahkan.');

        return $this->redirectToRoute('app_client');
    }

    #[Route('/edit/{id}', name: 'app_client_edit', methods: ['POST'])]
    public function edit(
        int $id,
        Request $request,
        ClientRepository $clientRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $client = $clientRepository->find($id);

        if (!$client) {
            throw $this->createNotFoundException('Klien tidak ditemukan.');
        }

        $client->setName($request->request->get('name', ''));
        $client->setType($request->request->get('type', ''));
        $client->setDescription($request->request->get('description', ''));

        $entityManager->flush();

        $this->addFlash('success', 'Klien berhasil diperbarui.');

        return $this->redirectToRoute('app_client');
    }

    #[Route('/hapus/{id}', name: 'app_client_delete', methods: ['POST'])]
    public function delete(
        int $id,
        ClientRepository $clientRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $client = $clientRepository->find($id);

        if (!$client) {
            throw $this->createNotFoundException('Klien tidak ditemukan.');
        }

        $entityManager->remove($client);
        $entityManager->flush();

        $this->addFlash('success', 'Klien berhasil dihapus.');

        return $this->redirectToRoute('app_client');
    }
}
