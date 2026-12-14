<?php

namespace App\Controller;

use App\Entity\Application;
use App\Entity\Activity;
use App\Repository\ApplicationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ApplicationController extends AbstractController
{
    // DAFTAR APLIKASI
    #[Route('/inventaris-aplikasi', name: 'app_inventory')]
    public function index(ApplicationRepository $applicationRepository): Response
    {
        $applications = $applicationRepository->findBy([], ['id' => 'DESC']);

        $response = $this->render('application/index.html.twig', [
            'applications' => $applications,
        ]);

        $response->headers->addCacheControlDirective('no-cache', true);
        $response->headers->addCacheControlDirective('no-store', true);

        return $response;
    }

    // TAMBAH APLIKASI
    #[Route('/inventaris-aplikasi/tambah', name: 'app_inventory_new')]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($request->isMethod('POST')) {
            $application = new Application();

            $application->setName($request->request->get('nama'));
            $application->setDescription($request->request->get('deskripsi'));
            $application->setInstitution($request->request->get('instansi'));
            $application->setPic($request->request->get('pic'));
            $application->setCategory($request->request->get('kategori'));
            $application->setTechnology($request->request->get('teknologi'));
            $application->setTechnologyVersion(
                $request->request->get('versi_teknologi')
            );
            $application->setStatus($request->request->get('status'));

            // Menyimpan informasi server
            $application->setServerLive(
                $request->request->get('server_live')
            );

            $application->setServerDev(
                $request->request->get('server_dev')
            );

            // Menyimpan riwayat pekerjaan
            $application->setWorkHistory(
                $this->getWorkHistoryJson($request)
            );

            // Membuat aktivitas penambahan
            $activity = new Activity();
            $activity->setDescription(
                'Menambahkan aplikasi ' . $application->getName()
            );
            $activity->setType('Tambah');

            $entityManager->persist($application);
            $entityManager->persist($activity);
            $entityManager->flush();

            return $this->redirectToRoute('app_inventory');
        }

        return $this->render('application/new.html.twig');
    }

    // EDIT APLIKASI
    #[Route('/inventaris-aplikasi/{id}/edit', name: 'app_inventory_edit')]
    public function edit(
        int $id,
        Request $request,
        ApplicationRepository $applicationRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $application = $applicationRepository->find($id);

        if (!$application) {
            throw $this->createNotFoundException(
                'Aplikasi tidak ditemukan.'
            );
        }

        if ($request->isMethod('POST')) {
            $application->setName($request->request->get('nama'));
            $application->setDescription($request->request->get('deskripsi'));
            $application->setInstitution($request->request->get('instansi'));
            $application->setPic($request->request->get('pic'));
            $application->setCategory($request->request->get('kategori'));
            $application->setTechnology($request->request->get('teknologi'));
            $application->setTechnologyVersion(
                $request->request->get('versi_teknologi')
            );
            $application->setStatus($request->request->get('status'));

            // Memperbarui informasi server
            $application->setServerLive(
                $request->request->get('server_live')
            );

            $application->setServerDev(
                $request->request->get('server_dev')
            );

            // Memperbarui riwayat pekerjaan
            $application->setWorkHistory(
                $this->getWorkHistoryJson($request)
            );

            // Membuat aktivitas perubahan
            $activity = new Activity();
            $activity->setDescription(
                'Memperbarui aplikasi ' . $application->getName()
            );
            $activity->setType('Edit');

            $entityManager->persist($activity);
            $entityManager->flush();

            return $this->redirectToRoute('app_inventory');
        }

        // Mengubah JSON riwayat menjadi array untuk form edit
        $history = [];

        if ($application->getWorkHistory()) {
            $decodedHistory = json_decode(
                $application->getWorkHistory(),
                true
            );

            if (is_array($decodedHistory)) {
                $history = $decodedHistory;
            }
        }

        return $this->render('application/edit.html.twig', [
            'application' => $application,
            'history' => $history,
        ]);
    }

    // MEMBENTUK DATA RIWAYAT PEKERJAAN MENJADI JSON
    private function getWorkHistoryJson(Request $request): ?string
    {
        $names = $request->request->all('history_nama');
        $years = $request->request->all('history_tahun');

        $history = [];

        foreach ($names as $index => $name) {
            $name = trim((string) $name);
            $year = $years[$index] ?? '';

            if ($name === '' && $year === '') {
                continue;
            }

            $history[] = [
                'nama' => $name,
                'tahun' => $year,
            ];
        }

        if (empty($history)) {
            return null;
        }

        return json_encode(
            $history,
            JSON_UNESCAPED_UNICODE
        );
    }

    // HAPUS APLIKASI
    #[Route(
        '/inventaris-aplikasi/{id}/hapus',
        name: 'app_inventory_delete',
        methods: ['POST']
    )]
    public function delete(
        int $id,
        Request $request,
        ApplicationRepository $applicationRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $application = $applicationRepository->find($id);

        if (!$application) {
            throw $this->createNotFoundException(
                'Aplikasi tidak ditemukan.'
            );
        }

        if ($this->isCsrfTokenValid(
            'delete' . $application->getId(),
            $request->request->get('_token')
        )) {
            $applicationName = $application->getName();

            $entityManager->remove($application);

            $activity = new Activity();
            $activity->setDescription(
                'Menghapus aplikasi ' . $applicationName
            );
            $activity->setType('Hapus');

            $entityManager->persist($activity);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_inventory');
    }

    // DETAIL APLIKASI
    #[Route(
        '/inventaris-aplikasi/{id}/detail',
        name: 'app_inventory_detail',
        methods: ['GET']
    )]
    public function detail(
        int $id,
        ApplicationRepository $applicationRepository
    ): Response {
        $application = $applicationRepository->find($id);

        if (!$application) {
            throw $this->createNotFoundException(
                'Aplikasi tidak ditemukan.'
            );
        }

        $history = [];

        if ($application->getWorkHistory()) {
            $decodedHistory = json_decode(
                $application->getWorkHistory(),
                true
            );

            if (is_array($decodedHistory)) {
                $history = $decodedHistory;
            }
        }

        return $this->render('application/detail.html.twig', [
            'application' => $application,
            'history' => $history,
        ]);
    }
}
