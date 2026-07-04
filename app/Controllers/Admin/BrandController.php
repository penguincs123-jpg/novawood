<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class BrandController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $brands = $db->fetchAll("SELECT * FROM `brands` ORDER BY name ASC");
        $this->view('admin.brands.index', ['title' => 'Brands', 'brands' => $brands]);
    }
    public function store(Request $req, Response $res): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->insert('brands', [
            'name'       => $req->post('name'),
            'slug'       => slug((string)$req->post('name')),
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Clear query cache
        (new \App\Services\CacheService())->clear();
        \App\Services\ActivityLogger::log('brand_create', 'brands', null, 'Created brand: ' . $req->post('name'));

        $this->redirectWithSuccess('/admin/brands', 'Brand created.');
    }
    public function edit(Request $req, Response $res, array $params): void
    {
        $db = \App\Core\Database::getInstance();
        $brand = $db->fetchOne("SELECT * FROM `brands` WHERE id=?", [$params['id']]);
        if (!$brand) abort(404);
        $this->view('admin.brands.form', ['title' => 'Edit Brand', 'brand' => $brand]);
    }
    public function update(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->update('brands', ['name' => $req->post('name'), 'updated_at' => date('Y-m-d H:i:s')], ['id' => $params['id']]);

        // Clear query cache
        (new \App\Services\CacheService())->clear();
        \App\Services\ActivityLogger::log('brand_update', 'brands', (int)$params['id'], 'Updated brand ID: ' . $params['id']);

        $this->redirectWithSuccess('/admin/brands', 'Brand updated.');
    }
    public function delete(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->delete('brands', ['id' => $params['id']]);

        // Clear query cache
        (new \App\Services\CacheService())->clear();
        \App\Services\ActivityLogger::log('brand_delete', 'brands', (int)$params['id'], 'Deleted brand ID: ' . $params['id']);

        $this->redirectWithSuccess('/admin/brands', 'Brand deleted.');
    }
}
