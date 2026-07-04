<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class MessageController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $messages = $db->fetchAll("SELECT * FROM `contact_messages` ORDER BY created_at DESC");
        $this->view('admin.messages.index', ['title' => 'Contact Messages', 'messages' => $messages]);
    }
    public function show(Request $req, Response $res, array $params): void
    {
        $db = \App\Core\Database::getInstance();
        $message = $db->fetchOne("SELECT * FROM `contact_messages` WHERE id=?", [$params['id']]);
        if (!$message) abort(404);
        // Mark as read
        if (!$message['read_at']) {
            $db->update('contact_messages', ['read_at' => date('Y-m-d H:i:s')], ['id' => $params['id']]);
        }
        $this->view('admin.messages.show', ['title' => 'Message Detail', 'message' => $message]);
    }
    public function status(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->update('contact_messages', ['status' => $req->post('status'), 'updated_at' => date('Y-m-d H:i:s')], ['id' => $params['id']]);
        $this->redirectWithSuccess('/admin/messages', 'Message status updated.');
    }
    public function delete(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->delete('contact_messages', ['id' => $params['id']]);
        $this->redirectWithSuccess('/admin/messages', 'Message deleted.');
    }
}
