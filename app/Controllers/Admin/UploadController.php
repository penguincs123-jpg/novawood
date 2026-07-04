<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class UploadController extends Controller
{
    public function upload(Request $req, Response $res): void
    {
        $this->verifyCsrf();
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $this->json(['success' => false, 'message' => 'File upload failed.']);
            return;
        }
        $file = $_FILES['file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowed)) {
            $this->json(['success' => false, 'message' => 'Invalid file type.']);
            return;
        }
        $filename = uniqid('img_', true) . '.' . $ext;
        $dest = PUBLIC_PATH . '/uploads/' . $filename;
        if (!is_dir(PUBLIC_PATH . '/uploads')) {
            mkdir(PUBLIC_PATH . '/uploads', 0777, true);
        }
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $this->json(['success' => true, 'url' => '/uploads/' . $filename, 'filename' => $filename]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to move uploaded file.']);
        }
    }
    public function delete(Request $req, Response $res): void
    {
        $this->verifyCsrf();
        $filename = basename((string)$req->post('filename'));
        if ($filename) {
            $path = PUBLIC_PATH . '/uploads/' . $filename;
            if (file_exists($path) && is_file($path)) {
                unlink($path);
            }
        }
        $this->json(['success' => true]);
    }
}
