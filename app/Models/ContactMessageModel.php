<?php
/**
 * Nova Wood - Contact Message Model
 */

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class ContactMessageModel extends Model
{
    protected string $table      = 'contact_messages';
    protected bool   $timestamps = true;
    protected bool   $softDelete = false;
    protected array  $fillable   = [
        'name', 'email', 'phone', 'subject', 'message', 'status', 'ip_address',
    ];

    /**
     * Get paginated messages for admin.
     */
    public function getPaginated(int $page = 1, int $perPage = 20, string $status = ''): array
    {
        $offset = ($page - 1) * $perPage;

        $where  = $status ? "WHERE `status` = ?" : "WHERE 1";
        $params = $status ? [$status] : [];

        $total = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `contact_messages` {$where}",
            $params
        );

        $paramsQ   = $params;
        $paramsQ[] = $perPage;
        $paramsQ[] = $offset;

        $rows = $this->db->fetchAll(
            "SELECT * FROM `contact_messages` {$where} ORDER BY `created_at` DESC LIMIT ? OFFSET ?",
            $paramsQ
        );

        return ['data' => $rows, 'total' => $total];
    }

    /**
     * Count unread messages.
     */
    public function countUnread(): int
    {
        return (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `contact_messages` WHERE `status` = 'unread'"
        );
    }

    /**
     * Mark a message as read.
     */
    public function markRead(int $id): void
    {
        $this->db->update('contact_messages', ['status' => 'read'], ['id' => $id]);
    }
}
