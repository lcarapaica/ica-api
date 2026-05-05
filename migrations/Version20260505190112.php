<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260505190112 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product DROP is_available, CHANGE caracteristics caracteristics VARCHAR(128) DEFAULT NULL, CHANGE location location VARCHAR(255) DEFAULT NULL, CHANGE deleted_at deleted_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE user ADD deleted_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product ADD is_available TINYINT(1) DEFAULT 1 NOT NULL, CHANGE caracteristics caracteristics VARCHAR(128) NOT NULL, CHANGE location location VARCHAR(255) NOT NULL, CHANGE deleted_at deleted_at DATE NOT NULL');
        $this->addSql('ALTER TABLE user DROP deleted_at');
    }
}
