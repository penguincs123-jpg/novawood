<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class SettingController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $settings = [];
        try {
            $rows = $db->fetchAll("SELECT `key`, `value` FROM `settings`");
            foreach ($rows as $row) { $settings[$row['key']] = $row['value']; }
        } catch (\Throwable $e) {}
        $this->view('admin.settings.index', ['title' => 'Settings', 'settings' => $settings]);
    }
    public function update(Request $req, Response $res): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $fields = $req->all();
        unset($fields['_csrf_token'], $fields['_method']);
        foreach ($fields as $key => $value) {
            try {
                $exists = $db->fetchOne("SELECT id FROM `settings` WHERE `key`=?", [$key]);
                if ($exists) {
                    $db->update('settings', ['value' => $value, 'updated_at' => date('Y-m-d H:i:s')], ['key' => $key]);
                } else {
                    $db->insert('settings', ['key' => $key, 'value' => $value, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
                }
            } catch (\Throwable $e) {}
        }
        $this->redirectWithSuccess('/admin/settings', 'Settings saved.');
    }
}
