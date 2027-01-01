<?php

namespace App\Command;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-security-manager',
    description: 'Create the initial Security Manager account'
)]
class CreateSecurityManagerCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UtilisateurRepository $utilisateurRepository,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $io = new SymfonyStyle($input, $output);

        // Prevent creating another Security Manager.
        foreach ($this->utilisateurRepository->findAll() as $existingUser) {
            if (in_array('ROLE_SECURITY_MANAGER', $existingUser->getRoles(), true)) {
                $io->error('A Security Manager account already exists.');
                return Command::FAILURE;
            }
        }

        $io->title('Create the initial Security Manager');

        $email = $io->ask('Email address');

        if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('Please enter a valid email address.');
            return Command::FAILURE;
        }

        if ($this->utilisateurRepository->findOneBy(['email' => $email])) {
            $io->error('This email address is already registered.');
            return Command::FAILURE;
        }

        $prenom = $io->ask('First name');
        $nom = $io->ask('Last name');

        if (!is_string($prenom) || trim($prenom) === ''
            || !is_string($nom) || trim($nom) === '') {
            $io->error('First name and last name are required.');
            return Command::FAILURE;
        }

        $password = $io->askHidden('Password (minimum 12 characters)');

        if (!is_string($password) || strlen($password) < 12) {
            $io->error('The password must contain at least 12 characters.');
            return Command::FAILURE;
        }

        $confirmation = $io->askHidden('Confirm password');

        if ($password !== $confirmation) {
            $io->error('Passwords do not match.');
            return Command::FAILURE;
        }

        $manager = new Utilisateur();

        $manager->setEmail($email);
        $manager->setPrenom(trim($prenom));
        $manager->setNom(trim($nom));
        $manager->setRoles(['ROLE_SECURITY_MANAGER']);

        // Hash the password before storing it.
        $manager->setPassword(
            $this->passwordHasher->hashPassword($manager, $password)
        );

        $this->entityManager->persist($manager);
        $this->entityManager->flush();

        $io->success('Security Manager account created successfully.');

        return Command::SUCCESS;
    }
}
