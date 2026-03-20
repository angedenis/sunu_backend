<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240402030008 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE assurance (id INT AUTO_INCREMENT NOT NULL, assurancedescription LONGTEXT NOT NULL, assuranceenable TINYINT(1) DEFAULT NULL, assurancelibelle VARCHAR(255) NOT NULL, assurancedatecreation DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE faq (id INT AUTO_INCREMENT NOT NULL, faqquestion VARCHAR(255) NOT NULL, faqreponse VARCHAR(255) NOT NULL, faqenable TINYINT(1) NOT NULL, faqdatecreation DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE notification (id INT AUTO_INCREMENT NOT NULL, notificationtext LONGTEXT NOT NULL, notificationsread TINYINT(1) NOT NULL, notificationenable TINYINT(1) NOT NULL, notificationdatecreation DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE role (id INT AUTO_INCREMENT NOT NULL, rolelibelle VARCHAR(255) NOT NULL, roleenable TINYINT(1) NOT NULL, roledescription VARCHAR(255) DEFAULT NULL, roledatecreation DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE sinistre (id INT AUTO_INCREMENT NOT NULL, assurance_id INT NOT NULL, source_id INT DEFAULT NULL, typeintervention_id INT DEFAULT NULL, utilisateur_id INT DEFAULT NULL, sinistrecontact1 VARCHAR(255) NOT NULL, sinistrecontact2 VARCHAR(255) DEFAULT NULL, sinistredateintervention DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', datetime_immutable VARCHAR(255) DEFAULT NULL, sinistreinterventiondaterappel DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', sinistredetails LONGTEXT NOT NULL, sinistreemail VARCHAR(255) NOT NULL, sinistreenable TINYINT(1) DEFAULT NULL, sinistrelieu VARCHAR(255) NOT NULL, sinistrenomprenoms VARCHAR(255) NOT NULL, sinistrenumeropolice VARCHAR(255) DEFAULT NULL, sinistrestatus VARCHAR(255) NOT NULL, sinistredate DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', sinistreinterventiondiagnostic VARCHAR(255) DEFAULT NULL, sinistreinterventionsolution VARCHAR(255) DEFAULT NULL, sinistreinterventiontravailfait VARCHAR(255) DEFAULT NULL, sinistreinterventiontravailrestant VARCHAR(255) DEFAULT NULL, sinistrerapportintervention VARCHAR(255) DEFAULT NULL, INDEX IDX_F5AC7A67B288C3E3 (assurance_id), INDEX IDX_F5AC7A67953C1C61 (source_id), INDEX IDX_F5AC7A674144C78 (typeintervention_id), INDEX IDX_F5AC7A67FB88E14F (utilisateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE source (id INT AUTO_INCREMENT NOT NULL, sourcelibelle VARCHAR(255) NOT NULL, sourceenable TINYINT(1) DEFAULT NULL, sourcedatecreation DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE typeintervention (id INT AUTO_INCREMENT NOT NULL, typeinterventionlibelle VARCHAR(255) NOT NULL, typeinterventionenable TINYINT(1) DEFAULT NULL, typeinterventiondatecreation DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, role_id INT DEFAULT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, utilisateurcontact1 VARCHAR(255) NOT NULL, utilisateurcontact2 VARCHAR(255) DEFAULT NULL, utilisateurenable TINYINT(1) DEFAULT NULL, utilisateurnom VARCHAR(255) NOT NULL, utilisateurprenoms VARCHAR(255) NOT NULL, utilisateurstatut VARCHAR(255) DEFAULT NULL, utilisateurdatecreation DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_1D1C63B3E7927C74 (email), INDEX IDX_1D1C63B3D60322AC (role_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE sinistre ADD CONSTRAINT FK_F5AC7A67B288C3E3 FOREIGN KEY (assurance_id) REFERENCES assurance (id)');
        $this->addSql('ALTER TABLE sinistre ADD CONSTRAINT FK_F5AC7A67953C1C61 FOREIGN KEY (source_id) REFERENCES source (id)');
        $this->addSql('ALTER TABLE sinistre ADD CONSTRAINT FK_F5AC7A674144C78 FOREIGN KEY (typeintervention_id) REFERENCES typeintervention (id)');
        $this->addSql('ALTER TABLE sinistre ADD CONSTRAINT FK_F5AC7A67FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE utilisateur ADD CONSTRAINT FK_1D1C63B3D60322AC FOREIGN KEY (role_id) REFERENCES role (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE sinistre DROP FOREIGN KEY FK_F5AC7A67B288C3E3');
        $this->addSql('ALTER TABLE sinistre DROP FOREIGN KEY FK_F5AC7A67953C1C61');
        $this->addSql('ALTER TABLE sinistre DROP FOREIGN KEY FK_F5AC7A674144C78');
        $this->addSql('ALTER TABLE sinistre DROP FOREIGN KEY FK_F5AC7A67FB88E14F');
        $this->addSql('ALTER TABLE utilisateur DROP FOREIGN KEY FK_1D1C63B3D60322AC');
        $this->addSql('DROP TABLE assurance');
        $this->addSql('DROP TABLE faq');
        $this->addSql('DROP TABLE notification');
        $this->addSql('DROP TABLE role');
        $this->addSql('DROP TABLE sinistre');
        $this->addSql('DROP TABLE source');
        $this->addSql('DROP TABLE typeintervention');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
