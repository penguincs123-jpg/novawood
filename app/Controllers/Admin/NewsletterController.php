<?php
/**
 * Nova Wood - Admin Newsletter Controller
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class NewsletterController extends Controller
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

        $total = (int) $db->fetchColumn("SELECT COUNT(*) FROM `newsletter_subscribers`");
        $subscribers = $db->fetchAll(
            "SELECT * FROM `newsletter_subscribers`
             ORDER BY `subscribed_at` DESC
             LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );

        $this->view('admin.newsletter.index', [
            'title'       => 'Newsletter Subscribers — Nova Wood Panel',
            'subscribers' => $subscribers,
            'pagination'  => $this->paginate($total, $perPage, $page),
        ]);
    }

    public function delete(Request $request, Response $response, array $params): void
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $db = \App\Core\Database::getInstance();
        $db->delete('newsletter_subscribers', ['id' => $id]);

        $this->redirectWithSuccess('/admin/newsletter', 'Subscriber deleted successfully.');
    }

    public function export(Request $request, Response $response): void
    {
        $db = \App\Core\Database::getInstance();
        $subscribers = $db->fetchAll(
            "SELECT id, email, name, is_confirmed, subscribed_at 
             FROM `newsletter_subscribers` 
             ORDER BY subscribed_at DESC"
        );

        // Clear output buffer
        if (ob_get_level()) {
            ob_end_clean();
        }

        // Set response headers to force download CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="newsletter_subscribers_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // UTF-8 BOM for Excel Arabic/special characters support
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Column headers
        fputcsv($output, ['ID', 'Email', 'Name', 'Confirmed', 'Subscribed At']);

        foreach ($subscribers as $row) {
            fputcsv($output, [
                $row['id'],
                $row['email'],
                $row['name'] ?: 'N/A',
                $row['is_confirmed'] ? 'Yes' : 'No',
                $row['subscribed_at']
            ]);
        }

        fclose($output);
        exit;
    }
}
