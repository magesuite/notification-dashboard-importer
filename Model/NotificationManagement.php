<?php

declare(strict_types=1);

namespace MageSuite\NotificationDashboardImporter\Model;

class NotificationManagement extends \MageSuite\NotificationDashboard\Model\NotificationManagement
{
    //phpcs:disable
    public function addNotification(
        string $message,
        string $collectorName = \MageSuite\NotificationDashboardImporter\Setup\Patch\Data\AddImportNotificationCollector::COLLECTOR_NAME
    ): void {
        parent::addNotification($message, $collectorName);
    }
    //phpcs:enable
}
