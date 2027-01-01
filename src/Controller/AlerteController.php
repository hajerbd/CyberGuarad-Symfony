<?php

namespace App\Controller;

use App\Entity\Alerte;
use App\Entity\Utilisateur;
use App\Form\AlerteType;
use App\Repository\AlerteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Incident;
use App\Enum\StatutAlerte;

#[Route('/alerte')]
class AlerteController extends AbstractController
{
    #[Route('', name: 'app_alerte_index', methods: ['GET'])]
    public function index(AlerteRepository $repository): Response
    {
        return $this->render('alerte/index.html.twig', ['alertes' => $repository->findBy([], ['id' => 'DESC'])]);
    }

    #[Route('/new', name: 'app_alerte_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $alerte = new Alerte();
        $form = $this->createForm(AlerteType::class, $alerte);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            if (!$user instanceof Utilisateur) {
                throw $this->createAccessDeniedException();
            }
            $alerte->setCreateur($user);
            $em->persist($alerte);
            $em->flush();

            return $this->redirectToRoute('app_alerte_index');
        }

        return $this->render('alerte/form.html.twig', ['form' => $form, 'title' => 'New alerte']);
    }

    #[Route('/{id<\d+>}', name: 'app_alerte_show', methods: ['GET'])]
    public function show(Alerte $alerte): Response
    {
        return $this->render('alerte/show.html.twig', ['alerte' => $alerte]);
    }

    #[Route('/{id}/edit', name: 'app_alerte_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Alerte $alerte, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(AlerteType::class, $alerte);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_alerte_show', ['id' => $alerte->getId()]);
        }

        return $this->render('alerte/form.html.twig', ['form' => $form, 'title' => 'Edit alerte']);
    }

    #[Route('/{id}/delete', name: 'app_alerte_delete', methods: ['POST'])]
    public function delete(Request $request, Alerte $alerte, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$alerte->getId(), $request->request->getString('_token'))) {
            $em->remove($alerte);
            $em->flush();
        }

        return $this->redirectToRoute('app_alerte_index');
    }

    #[Route('/{id}/convertir', name: 'app_alerte_convertir', methods: ['POST'])]
    public function convertir(Request $request, Alerte $alerte, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('convertir'.$alerte->getId(), $request->request->getString('_token'))
            && null === $alerte->getIncident()) {
            $incident = (new Incident())
                ->setTitre($alerte->getTitre())
                ->setSeverite($alerte->getSeverite())
                ->setCreateur($alerte->getCreateur());
            $alerte->setIncident($incident)->setStatut(StatutAlerte::CONVERTIE);
            $em->persist($incident);
            $em->flush();
        }

        return $this->redirectToRoute('app_alerte_show', ['id' => $alerte->getId()]);
    }
}
