<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Repository\NotificationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/notifications')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class NotificationController extends AbstractController
{
    #[Route('/', name: 'app_notification_index', methods: ['GET'])]
    public function index(
        NotificationRepository $notificationRepository
    ): Response {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();

        $notifications = $notificationRepository
            ->findByUtilisateur($utilisateur);

        $unreadCount = $notificationRepository
            ->countUnreadByUtilisateur($utilisateur);

        return $this->render('notification/index.html.twig', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    #[Route('/{id}/read', name: 'app_notification_read', methods: ['POST'])]
    public function markAsRead(
        int $id,
        Request $request,
        NotificationRepository $notificationRepository,
        EntityManagerInterface $entityManager
    ): Response {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();

        if (!$this->isCsrfTokenValid(
            'read-notification-' . $id,
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $notification = $notificationRepository
            ->findOneByIdAndUtilisateur($id, $utilisateur);

        if (!$notification) {
            throw $this->createNotFoundException(
                'Notification not found.'
            );
        }

        $notification->markAsRead();

        $entityManager->flush();

        $this->addFlash('success', 'Notification marked as read.');

        return $this->redirectToRoute('app_notification_index');
    }

    #[Route('/read-all', name: 'app_notification_read_all', methods: ['POST'])]
    public function markAllAsRead(
        Request $request,
        NotificationRepository $notificationRepository,
        EntityManagerInterface $entityManager
    ): Response {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();

        if (!$this->isCsrfTokenValid(
            'read-all-notifications',
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $notifications = $notificationRepository
            ->findUnreadByUtilisateur($utilisateur);

        foreach ($notifications as $notification) {
            $notification->markAsRead();
        }

        $entityManager->flush();

        $this->addFlash('success', 'All notifications marked as read.');

        return $this->redirectToRoute('app_notification_index');
    }
}
