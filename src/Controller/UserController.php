<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Repository\RoleRepository;

#[Route('/users', name: 'app_user_')]
class UserController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('user/index.html.twig', [
            'users' => $userRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
    Request $request,
    EntityManagerInterface $entityManager,
    UserPasswordHasherInterface $passwordHasher,
    RoleRepository $roleRepository
): Response {
        if ($request->isMethod('POST')) {
            $user = new User();

            $user->setName($request->request->get('name'));
            $user->setEmail($request->request->get('email'));
            $user->setRoles([$request->request->get('role')]);

            $user->setPassword(
                $passwordHasher->hashPassword(
                    $user,
                    $request->request->get('password')
                )
            );

            $user->setIsActive(true);

            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Pengguna berhasil ditambahkan.');

            return $this->redirectToRoute('app_user_index');
        }

       return $this->render('user/new.html.twig', [
    'roles' => $roleRepository->findAll(),
]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
   public function edit(
    User $user,
    Request $request,
    EntityManagerInterface $entityManager,
    UserPasswordHasherInterface $passwordHasher,
    RoleRepository $roleRepository
): Response {
        if ($request->isMethod('POST')) {
            $user->setName($request->request->get('name'));
            $user->setEmail($request->request->get('email'));
            $user->setRoles([$request->request->get('role')]);

            $password = $request->request->get('password');

            if (!empty($password)) {
                $user->setPassword(
                    $passwordHasher->hashPassword($user, $password)
                );
            }

            $entityManager->flush();

            $this->addFlash('success', 'Data pengguna berhasil diperbarui.');

            return $this->redirectToRoute('app_user_index');
        }

        return $this->render('user/edit.html.twig', [
    'user' => $user,
    'roles' => $roleRepository->findAll(),
]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(
        User $user,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete_user_' . $user->getId(),
            $request->request->get('_token')
        )) {
            $entityManager->remove($user);
            $entityManager->flush();

            $this->addFlash('success', 'Pengguna berhasil dihapus.');
        } else {
            $this->addFlash('error', 'Permintaan penghapusan tidak valid.');
        }

        return $this->redirectToRoute('app_user_index');
    }

    #[Route('/{id}/toggle-status', name: 'toggle_status', methods: ['POST'])]
    public function toggleStatus(
        User $user,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if (!$this->isCsrfTokenValid(
            'toggle_status_' . $user->getId(),
            $request->request->get('_token')
        )) {
            $this->addFlash('error', 'Permintaan perubahan status tidak valid.');

            return $this->redirectToRoute('app_user_index');
        }

        $user->setIsActive(!$user->isActive());

        $entityManager->flush();

        $this->addFlash(
            'success',
            $user->isActive()
                ? 'Pengguna berhasil diaktifkan.'
                : 'Pengguna berhasil dinonaktifkan.'
        );

        return $this->redirectToRoute('app_user_index');
    }
}
