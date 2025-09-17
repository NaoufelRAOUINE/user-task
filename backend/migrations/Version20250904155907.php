<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250904155907 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE task ADD title VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE task ADD status VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE task DROP titre');
        $this->addSql('ALTER TABLE task DROP statut');
        $this->addSql('ALTER TABLE task RENAME COLUMN priorite TO priority');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE task ADD titre VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE task ADD statut VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE task DROP title');
        $this->addSql('ALTER TABLE task DROP status');
        $this->addSql('ALTER TABLE task RENAME COLUMN priority TO priorite');
    }
}
