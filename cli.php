<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\\AuditActivityLoggerController;

echo "========================================\n";
echo " Laravel Activity & Model Change Audit Logger CLI Engine\n";
echo "========================================\n\n";

$controller = new AuditActivityLoggerController();
$status = $controller->status();

echo "Service: " . $status['service'] . "\n";
echo "Version: " . $status['version'] . "\n";
echo "Status:  " . $status['status'] . "\n\n";
echo "System Ready.\n";
