<?php
/**
 * Nova Wood - Activity Logger Service
 *
 * Logs user and administrative actions to the activity_logs database table.
 */

declare(strict_types=1);

namespace App\Services;

class ActivityLogger
{
    /**
     * Log a new activity.
     */
    public static function log(
        string $action,
        ?string $model = null,
        ?int $modelId = null,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        try {
            $db = \App\Core\Database::getInstance();
            
            // Get user ID from session dynamically
            $session = \App\Core\Application::getInstance()->make('session');
            $userId = $session->isLoggedIn() ? (int)$session->getUserId() : null;

            $db->insert('activity_logs', [
                'user_id'     => $userId,
                'action'      => $action,
                'model'       => $model,
                'model_id'    => $modelId,
                'description' => $description,
                'old_values'  => $oldValues ? json_encode($oldValues) : null,
                'new_values'  => $newValues ? json_encode($newValues) : null,
                'ip_address'  => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent'  => $_SERVER['HTTP_USER_AGENT'] ?? null,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            error_log('[ActivityLogger] Failed to write activity log: ' . $e->getMessage());
        }
    }
}
