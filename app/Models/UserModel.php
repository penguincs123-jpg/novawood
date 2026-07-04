<?php
/**
 * Nova Wood - User Model
 */

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class UserModel extends Model
{
    protected string $table      = 'users';
    protected bool   $softDelete = true;
    protected array  $hidden     = ['password', 'remember_token', 'password_reset_token', 'verification_token'];
    protected array  $fillable   = [
        'role_id', 'first_name', 'last_name', 'email', 'phone',
        'password', 'avatar', 'gender', 'date_of_birth',
        'is_active', 'is_verified', 'email_verified_at',
        'remember_token', 'password_reset_token', 'password_reset_expires',
        'verification_token', 'last_login_at', 'last_login_ip',
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM `users` WHERE `email` = ? AND `deleted_at` IS NULL LIMIT 1",
            [$email]
        );
    }

    public function findByToken(string $column, string $token): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM `users` WHERE `{$column}` = ? AND `deleted_at` IS NULL LIMIT 1",
            [$token]
        );
    }

    public function findByRememberToken(string $token): ?array
    {
        return $this->db->fetchOne(
            "SELECT u.*, r.slug as role_slug FROM `users` u
             JOIN `roles` r ON r.id = u.role_id
             WHERE u.`remember_token` = ? AND u.`deleted_at` IS NULL LIMIT 1",
            [$token]
        );
    }

    public function withRole(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT u.*, r.slug as role_slug, r.name as role_name
             FROM `users` u
             JOIN `roles` r ON r.id = u.role_id
             WHERE u.id = ? AND u.deleted_at IS NULL LIMIT 1",
            [$id]
        );
    }

    public function updateLastLogin(int $id, string $ip): void
    {
        $this->db->update('users', [
            'last_login_at' => date('Y-m-d H:i:s'),
            'last_login_ip' => $ip,
        ], ['id' => $id]);
    }

    public function verifyEmail(string $token): bool
    {
        $user = $this->findByToken('verification_token', $token);
        if (!$user) return false;

        $this->db->update('users', [
            'is_verified'        => 1,
            'email_verified_at'  => date('Y-m-d H:i:s'),
            'verification_token' => null,
        ], ['id' => $user['id']]);

        return true;
    }

    public function getCustomers(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $params = [3]; // role_id = customer

        $searchSql = '';
        if ($search) {
            $searchSql = "AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
            $like = "%{$search}%";
            array_push($params, $like, $like, $like, $like);
        }

        $total = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `users` u WHERE u.role_id = ? AND u.deleted_at IS NULL {$searchSql}",
            $params
        );

        $params[] = $perPage;
        $params[] = $offset;

        $rows = $this->db->fetchAll(
            "SELECT u.id, u.first_name, u.last_name, u.email, u.phone,
                    u.is_active, u.is_verified, u.created_at, u.last_login_at,
                    COUNT(o.id) as order_count,
                    COALESCE(SUM(o.grand_total), 0) as total_spent
             FROM `users` u
             LEFT JOIN `orders` o ON o.user_id = u.id
             WHERE u.role_id = ? AND u.deleted_at IS NULL {$searchSql}
             GROUP BY u.id
             ORDER BY u.created_at DESC
             LIMIT ? OFFSET ?",
            $params
        );

        return [
            'data'     => $rows,
            'total'    => $total,
            'per_page' => $perPage,
            'current'  => $page,
            'last_page'=> (int) ceil($total / $perPage),
        ];
    }

    public function getTotalCustomers(): int
    {
        return (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `users` WHERE role_id = 3 AND deleted_at IS NULL"
        );
    }

    public function getNewCustomersThisMonth(): int
    {
        return (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `users`
             WHERE role_id = 3 AND deleted_at IS NULL
             AND MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())"
        );
    }
}
