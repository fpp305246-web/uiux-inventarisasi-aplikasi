<?php

namespace App\Security;

use App\Entity\User;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class UserChecker implements UserCheckerInterface
{
    public function checkPreAuth(UserInterface $user): void
    {
        if (!$user instanceof User) {
            return;
        }

        if (!$user->isActive()) {
            throw new CustomUserMessageAccountStatusException(
                'Akun Anda sedang dinonaktifkan. Silakan hubungi administrator.'
            );
        }
    }

   public function checkPostAuth(
    UserInterface $user,
    ?TokenInterface $token = null
): void {
    // Tidak ada pemeriksaan tambahan setelah autentikasi.
}
}
