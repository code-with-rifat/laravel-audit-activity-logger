<?php

/**
 * API Routes Definition for laravel-audit-activity-logger
 */

return [
    'GET /api/v1/health' => ['App\Controllers\ApiController', 'health'],
    'GET /api/v1/audit-activity-logger' => ['App\Controllers\\AuditActivityLoggerController', 'index'],
    'POST /api/v1/audit-activity-logger' => ['App\Controllers\\AuditActivityLoggerController', 'store'],
    'GET /api/v1/audit-activity-logger/{id}' => ['App\Controllers\\AuditActivityLoggerController', 'show'],
    'DELETE /api/v1/audit-activity-logger/{id}' => ['App\Controllers\\AuditActivityLoggerController', 'destroy']
];