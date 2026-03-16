<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class RenameModifiedAtColumntToUpdatedAt extends AbstractMigration
{
    public function change(): void
    {
        $this->table('google_play_billing_developer_notifications')
            ->renameColumn('modified_at', 'updated_at')
            ->update();
    }
}
