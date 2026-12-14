<?php

namespace App\Controller;

use App\Repository\RoleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RoleController extends AbstractController
{
    #[Route('/role', name: 'app_role')]
    public function index(RoleRepository $roleRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $roles = $roleRepository->findAll();

        return $this->render('role/index.html.twig', [
            'roles' => $roles,
        ]);
    }
}
