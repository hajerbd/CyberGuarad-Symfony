<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20270101141316 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alerte (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, source VARCHAR(100) NOT NULL, severite VARCHAR(255) NOT NULL, statut VARCHAR(255) NOT NULL, date_creation DATETIME NOT NULL, createur_id INT NOT NULL, asset_id INT NOT NULL, incident_id INT DEFAULT NULL, INDEX IDX_3AE753A73A201E5 (createur_id), INDEX IDX_3AE753A5DA1941 (asset_id), INDEX IDX_3AE753A59E53FB9 (incident_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE asset (id INT AUTO_INCREMENT NOT NULL, nom_hote VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE incident (id INT AUTO_INCREMENT NOT NULL, reference VARCHAR(30) NOT NULL, titre VARCHAR(255) NOT NULL, resume_cloture LONGTEXT DEFAULT NULL, severite VARCHAR(255) NOT NULL, statut VARCHAR(255) NOT NULL, date_ouverture DATETIME NOT NULL, date_cloture DATETIME DEFAULT NULL, createur_id INT NOT NULL, analyste_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_3D03A11AAEA34913 (reference), INDEX IDX_3D03A11A73A201E5 (createur_id), INDEX IDX_3D03A11A94435B4F (analyste_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753A73A201E5 FOREIGN KEY (createur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753A5DA1941 FOREIGN KEY (asset_id) REFERENCES asset (id)');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753A59E53FB9 FOREIGN KEY (incident_id) REFERENCES incident (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE incident ADD CONSTRAINT FK_3D03A11A73A201E5 FOREIGN KEY (createur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE incident ADD CONSTRAINT FK_3D03A11A94435B4F FOREIGN KEY (analyste_id) REFERENCES utilisateur (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753A73A201E5');
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753A5DA1941');
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753A59E53FB9');
        $this->addSql('ALTER TABLE incident DROP FOREIGN KEY FK_3D03A11A73A201E5');
        $this->addSql('ALTER TABLE incident DROP FOREIGN KEY FK_3D03A11A94435B4F');
        $this->addSql('DROP TABLE alerte');
        $this->addSql('DROP TABLE asset');
        $this->addSql('DROP TABLE incident');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
