<?php

namespace App\Controller;

use App\Entity\Incident;
use App\Entity\Utilisateur;
use App\Form\IncidentType;
use App\Repository\IncidentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/incident')]
class IncidentController extends AbstractController
{
    #[Route('', name: 'app_incident_index', methods: ['GET'])]
    public function index(IncidentRepository $repository): Response
    {
        return $this->render('incident/index.html.twig', ['incidents' => $repository->findBy([], ['id' => 'DESC'])]);
    }

    #[Route('/new', name: 'app_incident_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $incident = new Incident();
        $form = $this->createForm(IncidentType::class, $incident);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            if (!$user instanceof Utilisateur) {
                throw $this->createAccessDeniedException();
            }
            $incident->setCreateur($user);
            $em->persist($incident);
            $em->flush();

            return $this->redirectToRoute('app_incident_index');
        }

        return $this->render('incident/form.html.twig', ['form' => $form, 'title' => 'New incident']);
    }

    #[Route('/{id<\d+>}', name: 'app_incident_show', methods: ['GET'])]
    public function show(Incident $incident): Response
    {
        return $this->render('incident/show.html.twig', ['incident' => $incident]);
    }

    #[Route('/{id}/edit', name: 'app_incident_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Incident $incident, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(IncidentType::class, $incident);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_incident_show', ['id' => $incident->getId()]);
        }

        return $this->render('incident/form.html.twig', ['form' => $form, 'title' => 'Edit incident']);
    }

    #[Route('/{id}/delete', name: 'app_incident_delete', methods: ['POST'])]
    public function delete(Request $request, Incident $incident, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$incident->getId(), $request->request->getString('_token'))) {
            $em->remove($incident);
            $em->flush();
        }

        return $this->redirectToRoute('app_incident_index');
    }
}
