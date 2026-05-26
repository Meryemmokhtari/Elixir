<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260526130000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add is_top flag to product';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product ADD is_top TINYINT(1) DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product DROP is_top');
    }
}
