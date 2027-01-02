<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/utilisateurs')]
#[IsGranted('ROLE_SECURITY_MANAGER')]
class UtilisateurController extends AbstractController
{
    #[Route('/', name: 'app_utilisateur_index', methods: ['GET'])]
    public function index(
        Request $request,
        UtilisateurRepository $utilisateurRepository
    ): Response {
        $search = trim($request->query->get('search', ''));
        $status = $request->query->get('status', '');

        $queryBuilder = $utilisateurRepository->createQueryBuilder('u');

        if ($search !== '') {
            $queryBuilder
                ->andWhere(
                    '(u.nom LIKE :search OR u.prenom LIKE :search OR u.email LIKE :search)'
                )
                ->setParameter('search', '%' . $search . '%');
        }

        if ($status === 'active') {
            $queryBuilder->andWhere('u.isActive = true');
        } elseif ($status === 'inactive') {
            $queryBuilder->andWhere('u.isActive = false');
        }

        $utilisateurs = $queryBuilder
            ->orderBy('u.id', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('utilisateur/index.html.twig', [
            'utilisateurs' => $utilisateurs,
            'search' => $search,
            'status' => $status,
        ]);
    }

    #[Route('/new', name: 'app_utilisateur_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $utilisateur = new Utilisateur();

        $form = $this->createForm(UtilisateurType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();

            $utilisateur->setPassword(
                $passwordHasher->hashPassword($utilisateur, $plainPassword)
            );

            $utilisateur->setRoles(['ROLE_ANALYST']);
            $utilisateur->setIsActive(true);

            $entityManager->persist($utilisateur);
            $entityManager->flush();

            $this->addFlash('success', 'Analyst account created successfully.');

            return $this->redirectToRoute('app_utilisateur_index');
        }

        return $this->render('utilisateur/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/toggle-status', name: 'app_utilisateur_toggle_status', methods: ['POST'])]
    public function toggleStatus(
        Utilisateur $utilisateur,
        EntityManagerInterface $entityManager,
        Request $request
    ): Response {
        if (!$this->isCsrfTokenValid(
            'toggle-user-' . $utilisateur->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        if (in_array('ROLE_SECURITY_MANAGER', $utilisateur->getRoles(), true)) {
            throw $this->createAccessDeniedException(
                'You cannot deactivate a Security Manager through this action.'
            );
        }

        $utilisateur->setIsActive(!$utilisateur->isActive());

        $entityManager->flush();

        $this->addFlash(
            'success',
            $utilisateur->isActive()
                ? 'Account activated successfully.'
                : 'Account deactivated successfully.'
        );

        return $this->redirectToRoute('app_utilisateur_index');
    }

    #[Route('/{id}/edit', name: 'app_utilisateur_edit', methods: ['GET', 'POST'])]
    public function edit(
        Utilisateur $utilisateur,
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        if (in_array('ROLE_SECURITY_MANAGER', $utilisateur->getRoles(), true)) {
            throw $this->createAccessDeniedException(
                'You cannot edit a Security Manager through this action.'
            );
        }

        $form = $this->createForm(UtilisateurType::class, $utilisateur, [
            'is_edit' => true,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();

            if (is_string($plainPassword) && $plainPassword !== '') {
                $utilisateur->setPassword(
                    $passwordHasher->hashPassword($utilisateur, $plainPassword)
                );
            }

            $entityManager->flush();

            $this->addFlash('success', 'Analyst account updated successfully.');

            return $this->redirectToRoute('app_utilisateur_index');
        }

        return $this->render('utilisateur/edit.html.twig', [
            'form' => $form,
            'utilisateur' => $utilisateur,
        ]);
    }
}
