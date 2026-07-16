<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class AddCreatedAtAndUpdatedAtToGooglePlayBillingSubscriptionTypes extends AbstractMigration
{
    public function up(): void
    {
        $this->table('google_play_billing_subscription_types')
            ->addColumn('created_at', 'datetime', ['null' => true])
            ->addColumn('updated_at', 'datetime', ['null' => true])
            ->update();

        $this->query("UPDATE google_play_billing_subscription_types SET created_at=NOW(), updated_at=NOW()");

        $this->table('google_play_billing_subscription_types')
            ->changeColumn('created_at', 'datetime', ['null' => false])
            ->changeColumn('updated_at', 'datetime', ['null' => false])
            ->update();
    }

    public function down(): void
    {
        $this->table('google_play_billing_subscription_types')
            ->removeColumn('created_at')
            ->removeColumn('updated_at')
            ->update();
    }
}
