<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261211080859 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Migration pengecekan kolom type bahasa pemrograman';
    }

    public function up(Schema $schema): void
    {
        // Kolom type sudah tersedia di database.
    }

    public function down(Schema $schema): void
    {
        // Tidak ada perubahan yang perlu dibatalkan.
    }
}
