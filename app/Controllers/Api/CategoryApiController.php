<?php
declare(strict_types=1);
namespace App\Controllers\Api;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class CategoryApiController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $categories = $db->fetchAll("SELECT id, parent_id, name, slug, description FROM `categories` WHERE is_active=1 ORDER BY sort_order ASC");
        $this->json(['data' => $categories]);
    }
}
