<?php

declare(strict_types = 1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260708120000 extends
    AbstractMigration
{

    public function down(Schema $schema) : void
    {
        $this->addSql('ALTER TABLE clocking_line DROP FOREIGN KEY FK_CLOCKING_LINE_CLOCKING');
        $this->addSql('ALTER TABLE clocking_line DROP FOREIGN KEY FK_CLOCKING_LINE_PROJECT');

        $this->addSql('ALTER TABLE clocking ADD clocking_project_id INT DEFAULT NULL, ADD duration INT DEFAULT NULL');
        $this->addSql('UPDATE clocking c INNER JOIN clocking_line cl ON cl.clocking_id = c.id SET c.clocking_project_id = cl.clocking_project_id, c.duration = cl.duration');
        $this->addSql('ALTER TABLE clocking MODIFY clocking_project_id INT NOT NULL, MODIFY duration INT NOT NULL');
        $this->addSql('ALTER TABLE clocking ADD CONSTRAINT FK_D3E9DCCD4431A71B FOREIGN KEY (clocking_project_id) REFERENCES project (id)');
        $this->addSql('CREATE INDEX IDX_D3E9DCCD4431A71B ON clocking (clocking_project_id)');

        $this->addSql('DROP TABLE clocking_line');
    }

    public function getDescription() : string
    {
        return 'Sépare Clocking (collaborateur + date) et ClockingLine (chantier + durée)';
    }

    public function up(Schema $schema) : void
    {
       
        $this->addSql('CREATE TABLE clocking_line (id INT AUTO_INCREMENT NOT NULL, clocking_id INT NOT NULL, clocking_project_id INT NOT NULL, duration INT NOT NULL, INDEX IDX_CLOCKING_LINE_CLOCKING (clocking_id), INDEX IDX_CLOCKING_LINE_PROJECT (clocking_project_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');

        
        $this->addSql('INSERT INTO clocking_line (clocking_id, clocking_project_id, duration) SELECT id, clocking_project_id, duration FROM clocking');

        
        $this->addSql('ALTER TABLE clocking_line ADD CONSTRAINT FK_CLOCKING_LINE_CLOCKING FOREIGN KEY (clocking_id) REFERENCES clocking (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE clocking_line ADD CONSTRAINT FK_CLOCKING_LINE_PROJECT FOREIGN KEY (clocking_project_id) REFERENCES project (id)');


        $this->addSql('ALTER TABLE clocking DROP FOREIGN KEY FK_D3E9DCCD4431A71B');
        $this->addSql('DROP INDEX IDX_D3E9DCCD4431A71B ON clocking');
        $this->addSql('ALTER TABLE clocking DROP COLUMN clocking_project_id, DROP COLUMN duration');
    }
}
