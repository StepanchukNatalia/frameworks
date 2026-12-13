<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261213133422 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE booking (id INT AUTO_INCREMENT NOT NULL, booking_date DATETIME NOT NULL, status VARCHAR(50) NOT NULL, tourist_id INT NOT NULL, excursion_id INT NOT NULL, INDEX IDX_E00CEDDEEC61B273 (tourist_id), INDEX IDX_E00CEDDE4AB4296F (excursion_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE excursion (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(150) NOT NULL, date DATETIME NOT NULL, price NUMERIC(10, 2) NOT NULL, route_id INT NOT NULL, guide_id INT NOT NULL, INDEX IDX_9B08E72F34ECB4E6 (route_id), INDEX IDX_9B08E72FD7ED1D4B (guide_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE guide (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, phone VARCHAR(30) NOT NULL, language VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE route (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(150) NOT NULL, decription LONGTEXT NOT NULL, destination VARCHAR(150) NOT NULL, duration INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tourist (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, phon VARCHAR(30) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE booking ADD CONSTRAINT FK_E00CEDDEEC61B273 FOREIGN KEY (tourist_id) REFERENCES tourist (id)');
        $this->addSql('ALTER TABLE booking ADD CONSTRAINT FK_E00CEDDE4AB4296F FOREIGN KEY (excursion_id) REFERENCES excursion (id)');
        $this->addSql('ALTER TABLE excursion ADD CONSTRAINT FK_9B08E72F34ECB4E6 FOREIGN KEY (route_id) REFERENCES route (id)');
        $this->addSql('ALTER TABLE excursion ADD CONSTRAINT FK_9B08E72FD7ED1D4B FOREIGN KEY (guide_id) REFERENCES guide (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE booking DROP FOREIGN KEY FK_E00CEDDEEC61B273');
        $this->addSql('ALTER TABLE booking DROP FOREIGN KEY FK_E00CEDDE4AB4296F');
        $this->addSql('ALTER TABLE excursion DROP FOREIGN KEY FK_9B08E72F34ECB4E6');
        $this->addSql('ALTER TABLE excursion DROP FOREIGN KEY FK_9B08E72FD7ED1D4B');
        $this->addSql('DROP TABLE booking');
        $this->addSql('DROP TABLE excursion');
        $this->addSql('DROP TABLE guide');
        $this->addSql('DROP TABLE route');
        $this->addSql('DROP TABLE tourist');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
