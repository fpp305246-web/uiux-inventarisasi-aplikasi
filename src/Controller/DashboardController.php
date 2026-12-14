<?php

namespace App\Controller;

use App\Repository\ApplicationRepository;
use App\Repository\ActivityRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(
        ApplicationRepository $applicationRepository,
        ActivityRepository $activityRepository
    ): Response {
        // Mengambil seluruh aplikasi
        $applications = $applicationRepository->findAll();

        // Menghitung statistik aplikasi
        $totalApplications = count($applications);
        $activeApplications = 0;
        $developmentApplications = 0;
        $inactiveApplications = 0;

        foreach ($applications as $application) {
            $status = strtolower(trim($application->getStatus() ?? ''));

            if ($status === 'aktif') {
                $activeApplications++;
            } elseif (
                $status === 'pengembangan' ||
                $status === 'dalam pengembangan'
            ) {
                $developmentApplications++;
            } elseif (
                $status === 'tidak aktif' ||
                $status === 'nonaktif'
            ) {
                $inactiveApplications++;
            }
        }

        // Mengambil 5 aplikasi terbaru
        $recentApplications = $applicationRepository->findBy(
            [],
            ['id' => 'DESC'],
            5
        );

        // Mengambil 5 aktivitas terbaru sebagai riwayat
        $recentActivities = $activityRepository->findBy(
            [],
            ['createdAt' => 'DESC'],
            5
        );

        return $this->render('dashboard/index.html.twig', [
            'totalApplications' => $totalApplications,
            'activeApplications' => $activeApplications,
            'developmentApplications' => $developmentApplications,
            'inactiveApplications' => $inactiveApplications,
            'recentApplications' => $recentApplications,
            'recentActivities' => $recentActivities,
        ]);
    }
}
