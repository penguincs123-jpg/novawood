<?php
/**
 * Nova Wood - Contact Controller
 *
 * Handles the contact page and saves messages to contact_messages table.
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\ContactMessageModel;
use App\Validation\Validator;

class ContactController extends Controller
{
    private ContactMessageModel $messageModel;

    public function __construct()
    {
        parent::__construct();
        $this->messageModel = new ContactMessageModel();
    }

    public function index(Request $request, Response $response): void
    {
        $this->view('frontend.contact.index', [
            'title'     => 'Contact Us — Nova Wood',
            'meta_desc' => 'Get in touch with Nova Wood. We\'re here to help with your furniture and woodwork needs.',
        ]);
    }

    public function store(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        // Validation
        $validator = Validator::make($request->all(), [
            'name'    => 'required|min:2|max:160',
            'email'   => 'required|email|max:180',
            'subject' => 'required|min:3|max:255',
            'message' => 'required|min:10',
        ]);

        if ($validator->fails()) {
            $this->session->flash('errors', $validator->errors());
            $this->session->flash('old', $request->only(['name', 'email', 'phone', 'subject', 'message']));
            $this->back();
            return;
        }

        // Save to database
        try {
            $this->messageModel->create([
                'name'       => $request->post('name'),
                'email'      => $request->post('email'),
                'phone'      => $request->post('phone', ''),
                'subject'    => $request->post('subject'),
                'message'    => $request->post('message'),
                'status'     => 'unread',
                'ip_address' => $request->ip(),
            ]);

            $this->session->success('Thank you! Your message has been sent. We\'ll reply within 24 hours.');
        } catch (\Throwable $e) {
            error_log('[ContactController] Failed to save message: ' . $e->getMessage());
            $this->session->error('Something went wrong. Please try again or email us at novawood70@gmail.com');
        }

        $this->redirect('/contact');
    }
}
