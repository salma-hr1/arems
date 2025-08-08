<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250629151558 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE parcours_touristique ADD duree VARCHAR(50) DEFAULT NULL, ADD difficulte VARCHAR(50) DEFAULT NULL, ADD slug VARCHAR(255) NOT NULL, DROP created_at, DROP updated_at, CHANGE nom nom VARCHAR(150) NOT NULL, CHANGE resume resume LONGTEXT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_890BF9F2989D9B62 ON parcours_touristique (slug)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE point_interet DROP FOREIGN KEY point_interet_ibfk_1
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE point_interet DROP position, DROP created_at, DROP updated_at, CHANGE description description LONGTEXT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE point_interet ADD CONSTRAINT FK_1E5596696E38C0DB FOREIGN KEY (parcours_id) REFERENCES parcours_touristique (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE point_interet RENAME INDEX parcours_id TO IDX_1E5596696E38C0DB
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE point_interet DROP FOREIGN KEY FK_1E5596696E38C0DB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE point_interet ADD position INT DEFAULT NULL, ADD created_at DATETIME DEFAULT CURRENT_TIMESTAMP, ADD updated_at DATETIME DEFAULT CURRENT_TIMESTAMP, CHANGE description description TEXT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE point_interet ADD CONSTRAINT point_interet_ibfk_1 FOREIGN KEY (parcours_id) REFERENCES parcours_touristique (id) ON UPDATE NO ACTION ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE point_interet RENAME INDEX idx_1e5596696e38c0db TO parcours_id
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_890BF9F2989D9B62 ON parcours_touristique
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE parcours_touristique ADD created_at DATETIME DEFAULT CURRENT_TIMESTAMP, ADD updated_at DATETIME DEFAULT CURRENT_TIMESTAMP, DROP duree, DROP difficulte, DROP slug, CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE resume resume TEXT NOT NULL
        SQL);
    }
}
