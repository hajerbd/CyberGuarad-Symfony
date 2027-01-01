<?php

namespace App\Twig;

use App\Entity\Utilisateur;
use App\Repository\NotificationRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class NotificationExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(
        private Security $security,
        private NotificationRepository $notificationRepository
    ) {
    }

    public function getGlobals(): array
    {
        $user = $this->security->getUser();

        $unreadCount = 0;

        if ($user instanceof Utilisateur) {
            $unreadCount = $this->notificationRepository
                ->countUnreadByUtilisateur($user);
        }

        return [
            'unread_notifications_count' => $unreadCount,
        ];
    }
}
