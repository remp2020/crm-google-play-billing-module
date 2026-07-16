<?php

namespace Crm\GooglePlayBillingModule\Repositories;

use Crm\ApplicationModule\Models\Database\Repository;
use Crm\ApplicationModule\Repositories\AuditLogRepository;
use Nette\Caching\Storage;
use Nette\Database\Explorer;
use Nette\Database\Table\ActiveRow;
use Nette\Utils\DateTime;

class GooglePlaySubscriptionTypesRepository extends Repository
{
    protected $tableName = 'google_play_billing_subscription_types';

    public function __construct(
        AuditLogRepository $auditLogRepository,
        Explorer $database,
        ?Storage $cacheStorage = null,
    ) {
        parent::__construct($database, $cacheStorage);
        $this->auditLogRepository = $auditLogRepository;
    }

    final public function add(string $googlePlaySubscriptionId, ActiveRow $subscriptionType, ?int $offerPeriods = null): ActiveRow
    {
        $now = new DateTime();
        return $this->insert([
            'subscription_id' => $googlePlaySubscriptionId,
            'subscription_type_id' => $subscriptionType->id,
            'offer_periods' => $offerPeriods,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    final public function upsert(string $googlePlaySubscriptionId, ActiveRow $subscriptionType): ActiveRow
    {
        $row = $this->getTable()->where('subscription_id = ?', $googlePlaySubscriptionId)->limit(1)->fetch();

        if ($row) {
            $this->update($row, [
                'subscription_type_id' => $subscriptionType->id,
            ]);
            return $row;
        }

        return $this->add($googlePlaySubscriptionId, $subscriptionType);
    }

    final public function update(ActiveRow &$row, $data)
    {
        $data['updated_at'] = new DateTime();
        return parent::update($row, $data);
    }

    final public function findByGooglePlaySubscriptionId(string $googlePlaySubscriptionId): ?ActiveRow
    {
        $row = $this->findBy('subscription_id', $googlePlaySubscriptionId);
        if (!$row) {
            return null;
        }
        return $row;
    }
}
