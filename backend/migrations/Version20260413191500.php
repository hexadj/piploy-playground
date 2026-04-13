<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260413191500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create playground_items table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE playground_items (id SERIAL NOT NULL, title VARCHAR(120) NOT NULL, category VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, score INT NOT NULL, is_active BOOLEAN NOT NULL, note TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX idx_playground_items_category ON playground_items (category)');
        $this->addSql('CREATE INDEX idx_playground_items_status ON playground_items (status)');
        $this->addSql('CREATE INDEX idx_playground_items_is_active ON playground_items (is_active)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE playground_items');
    }
}
