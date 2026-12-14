<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MasterDataController extends AbstractController
{
    #[Route('/master-data', name: 'app_master_data')]
    public function index(): Response
    {
        return $this->render('master_data/index.html.twig');
    }

    #[Route('/master-data/kategori', name: 'app_master_category')]
    public function kategori(): Response
    {
        return $this->render('master_data/kategori.html.twig');
    }

    #[Route('/master-data/teknologi', name: 'app_master_technology')]
    public function teknologi(): Response
    {
        return $this->render('master_data/teknologi.html.twig');
    }

    #[Route('/master-data/klien', name: 'app_master_client')]
    public function klien(): Response
    {
        return $this->render('master_data/klien.html.twig');
    }

    #[Route('/master-data/status', name: 'app_master_status')]
    public function status(): Response
    {
        return $this->render('master_data/status.html.twig');
    }

    #[Route('/master-data/framework', name: 'app_master_framework')]
    public function framework(): Response
    {
        return $this->render('master_data/framework.html.twig');
    }

    #[Route('/master-data/database', name: 'app_master_database')]
    public function database(): Response
    {
        return $this->render('master_data/database.html.twig');
    }
}
