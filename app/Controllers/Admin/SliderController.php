<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class SliderController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $sliders = $db->fetchAll("SELECT * FROM `sliders` ORDER BY sort_order ASC");
        $this->view('admin.sliders.index', ['title' => 'Sliders', 'sliders' => $sliders]);
    }
    public function create(Request $req, Response $res): void { $this->view('admin.sliders.form', ['title' => 'Create Slider', 'slider' => null]); }
    public function store(Request $req, Response $res): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->insert('sliders', ['title'=>$req->post('title'),'subtitle'=>$req->raw('subtitle'),'button_text'=>$req->post('button_text'),'button_url'=>$req->post('button_url'),'is_active'=>1,'sort_order'=>(int)$req->post('sort_order',0),'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        (new \App\Services\CacheService())->clear();
        $this->redirectWithSuccess('/admin/sliders', 'Slider created.');
    }
    public function edit(Request $req, Response $res, array $params): void
    {
        $db = \App\Core\Database::getInstance();
        $slider = $db->fetchOne("SELECT * FROM `sliders` WHERE id=?", [$params['id']]);
        if (!$slider) abort(404);
        $this->view('admin.sliders.form', ['title' => 'Edit Slider', 'slider' => $slider]);
    }
    public function update(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->update('sliders', ['title'=>$req->post('title'),'subtitle'=>$req->raw('subtitle'),'button_text'=>$req->post('button_text'),'button_url'=>$req->post('button_url'),'is_active'=>(int)(bool)$req->post('is_active'),'sort_order'=>(int)$req->post('sort_order',0),'updated_at'=>date('Y-m-d H:i:s')], ['id'=>$params['id']]);
        (new \App\Services\CacheService())->clear();
        $this->redirectWithSuccess('/admin/sliders', 'Slider updated.');
    }
    public function delete(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->delete('sliders', ['id' => $params['id']]);
        (new \App\Services\CacheService())->clear();
        $this->redirectWithSuccess('/admin/sliders', 'Slider deleted.');
    }
}
