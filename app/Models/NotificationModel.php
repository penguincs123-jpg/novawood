<?php
/**
 * Nova Wood - Notification Model
 *
 * Manages user notifications stored in the `notifications` table.
 * Primary key is UUID (CHAR 36).
 */

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class NotificationModel extends Model
{
    protected string $table      = 'notifications';
    protected string $primaryKey = 'id';
    protected bool   $timestamps = false; // table has created_at only
    protected bool   $softDelete = false;
    protected array  $fillable   = [
        'id', 'user_id', 'type', 'title', 'body', 'data', 'read_at', 'created_at',
    ];

    /**
     * Create a new notification for a user.
     */
    public function notify(int $userId, string $type, string $title, string $body = '', array $data = []): void
    {
        $this->db->insert('notifications', [
            'id'         => generate_uuid(),
            'user_id'    => $userId,
            'type'       => $type,
            'title'      => $title,
            'body'       => $body,
            'data'       => $data ? json_encode($data) : null,
            'read_at'    => null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get latest notifications for a user.
     */
    public function getForUser(int $userId, int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `notifications`
             WHERE `user_id` = ?
             ORDER BY `created_at` DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Count unread notifications for a user.
     */
    public function countUnread(int $userId): int
    {
        return (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `notifications` WHERE `user_id` = ? AND `read_at` IS NULL",
            [$userId]
        );
    }

    /**
     * Mark a single notification as read.
     */
    public function markRead(string $id, int $userId): void
    {
        $this->db->query(
            "UPDATE `notifications` SET `read_at` = ? WHERE `id` = ? AND `user_id` = ?",
            [date('Y-m-d H:i:s'), $id, $userId]
        );
    }

    /**
     * Mark ALL notifications as read for a user.
     */
    public function markAllRead(int $userId): void
    {
        $this->db->query(
            "UPDATE `notifications` SET `read_at` = ? WHERE `user_id` = ? AND `read_at` IS NULL",
            [date('Y-m-d H:i:s'), $userId]
        );
    }

    /**
     * Delete old read notifications (cleanup, older than 30 days).
     */
    public function cleanup(int $days = 30): void
    {
        $this->db->query(
            "DELETE FROM `notifications` WHERE `read_at` IS NOT NULL AND `created_at` < DATE_SUB(NOW(), INTERVAL ? DAY)",
            [$days]
        );
    }
}
