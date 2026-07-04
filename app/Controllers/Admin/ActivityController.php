<?php
/**
 * Nova Wood - Admin Activity Logs Controller
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class ActivityController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index(Request $request, Response $response): void
    {
        $db = \App\Core\Database::getInstance();
        $page = (int) $request->get('page', 1);
        if ($page < 1) $page = 1;
        $perPage = 30;
        $offset = ($page - 1) * $perPage;

        $total = (int) $db->fetchColumn("SELECT COUNT(*) FROM `activity_logs`");
        $logs = $db->fetchAll(
            "SELECT al.*, u.first_name, u.last_name, u.email 
             FROM `activity_logs` al
             LEFT JOIN `users` u ON u.id = al.user_id
             ORDER BY al.created_at DESC
             LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );

        $this->view('admin.activity.index', [
            'title'      => 'Admin Activity Logs — Nova Wood Panel',
            'logs'       => $logs,
            'pagination' => $this->paginate($total, $perPage, $page),
        ]);
    }
}
