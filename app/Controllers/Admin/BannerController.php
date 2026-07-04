<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class BannerController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $banners = $db->fetchAll("SELECT * FROM `banners` ORDER BY created_at DESC");
        $this->view('admin.banners.index', ['title' => 'Banners', 'banners' => $banners]);
    }
    public function store(Request $req, Response $res): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->insert('banners', ['title'=>$req->post('title'),'url'=>$req->post('url'),'position'=>$req->post('position','home'),'is_active'=>1,'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        (new \App\Services\CacheService())->clear();
        $this->redirectWithSuccess('/admin/banners', 'Banner created.');
    }
    public function delete(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->delete('banners', ['id' => $params['id']]);
        (new \App\Services\CacheService())->clear();
        $this->redirectWithSuccess('/admin/banners', 'Banner deleted.');
    }
}
