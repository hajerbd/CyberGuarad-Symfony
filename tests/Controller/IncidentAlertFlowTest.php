<?php

namespace App\Tests\Controller;

use App\Entity\Alerte;
use App\Entity\Asset;
use App\Entity\Incident;
use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class IncidentAlertFlowTest extends WebTestCase
{
    public function testLoginIncidentAndAlertConversion(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        $em = $container->get(EntityManagerInterface::class);
        $hasher = $container->get(UserPasswordHasherInterface::class);

        $email = 'test-'.uniqid().'@example.com';
        $user = new Utilisateur();
        $user->setEmail($email);
        $user->setPrenom('Test');
        $user->setNom('User');
        $user->setRoles(['ROLE_SECURITY_MANAGER']);
        $user->setPassword($hasher->hashPassword($user, 'password123456'));
        $em->persist($user);
        $em->flush();

        $client->request('GET', '/login');
        $client->submitForm('Sign in', [
            '_username' => $email,
            '_password' => 'password123456',
            '_target_path' => '/incident',
        ]);
        $this->assertResponseRedirects('/incident');

        $client->followRedirect();
        $this->assertResponseIsSuccessful();

        $asset = new Asset();
        $asset->setNomHote('PC-TEST-01');
        $em->persist($asset);
        $em->flush();

        $client->request('GET', '/incident/new');
        $client->submitForm('Save', [
            'titre' => 'Test incident',
            'severite' => 'CRITIQUE',
            'statut' => 'OUVERT',
        ]);
        $this->assertResponseRedirects('/incident');

        $client->request('GET', '/alerte/new');
        $client->submitForm('Save', [
            'titre' => 'Test alerte',
            'description' => 'Description test',
            'source' => 'Test source',
            'severite' => 'ELEVEE',
            'statut' => 'NOUVELLE',
            'asset' => (string) $asset->getId(),
        ]);
        $this->assertResponseRedirects('/alerte');

        $alertes = $em->getRepository(Alerte::class)->findOneBy(['titre' => 'Test alerte']);
        $this->assertNotNull($alertes);
        $this->assertSame($asset->getId(), $alertes->getAsset()?->getId());

        $client->request('GET', sprintf('/alerte/%d', $alertes->getId()));
        $client->submitForm('Convertir en incident');
        $this->assertResponseRedirects(sprintf('/alerte/%d', $alertes->getId()));

        $em->refresh($alertes);
        $this->assertSame('CONVERTIE', $alertes->getStatut()?->name);
        $this->assertNotNull($alertes->getIncident());

        $incident = $em->getRepository(Incident::class)->find($alertes->getIncident()->getId());
        $this->assertNotNull($incident);
        $this->assertSame('Test alerte', $incident->getTitre());
        $this->assertSame($user->getId(), $incident->getCreateur()?->getId());
    }
}
