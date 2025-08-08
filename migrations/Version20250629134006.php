<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250629134006 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE action_environnementale CHANGE date_creation date_creation DATETIME DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE details_action CHANGE titre titre VARCHAR(255) NOT NULL, CHANGE contenu contenu LONGTEXT DEFAULT NULL, CHANGE images images VARCHAR(1000) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE details_action ADD CONSTRAINT FK_77E99CDD9D32F035 FOREIGN KEY (action_id) REFERENCES action_environnementale (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE details_action RENAME INDEX fk_77e99cdd9d32f035 TO IDX_77E99CDD9D32F035
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE parcours_touristique RENAME INDEX uniq_slug TO UNIQ_890BF9F2989D9B62
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE details_action DROP FOREIGN KEY FK_77E99CDD9D32F035
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE details_action CHANGE titre titre VARCHAR(255) DEFAULT NULL, CHANGE contenu contenu TEXT DEFAULT NULL, CHANGE images images TEXT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE details_action RENAME INDEX idx_77e99cdd9d32f035 TO FK_77E99CDD9D32F035
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE parcours_touristique RENAME INDEX uniq_890bf9f2989d9b62 TO UNIQ_SLUG
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE action_environnementale CHANGE date_creation date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
        SQL);
    }
}
