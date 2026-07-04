<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class NewsletterController extends Controller
{
    public function subscribe(Request $request, Response $response): void
    {
        $email = trim((string) $request->post('email', ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Please provide a valid email address.');
            return;
        }
        $db = \App\Core\Database::getInstance();
        $existing = $db->fetchOne("SELECT id FROM `newsletter_subscribers` WHERE `email` = ? LIMIT 1", [$email]);
        if ($existing) {
            $this->json(['success' => true, 'message' => 'You are already subscribed!']);
            return;
        }
        try {
            $db->insert('newsletter_subscribers', [
                'email'      => $email,
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $this->json(['success' => true, 'message' => 'Thank you for subscribing to Nova Wood!']);
        } catch (\Throwable $e) {
            $this->json(['success' => true, 'message' => 'Thank you for your interest!']);
        }
    }
}
