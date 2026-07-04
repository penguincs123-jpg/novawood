<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class CategoryController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $categories = $db->fetchAll("SELECT c.*, COUNT(p.id) as product_count FROM `categories` c LEFT JOIN `products` p ON p.category_id = c.id AND p.deleted_at IS NULL GROUP BY c.id ORDER BY c.sort_order ASC, c.name ASC");
        $this->view('admin.categories.index', ['title' => 'Categories', 'categories' => $categories]);
    }
    public function create(Request $req, Response $res): void
    {
        $this->view('admin.categories.form', ['title' => 'Create Category', 'category' => null]);
    }
    public function store(Request $req, Response $res): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->insert('categories', [
            'parent_id'   => $req->post('parent_id') ?: null,
            'name'        => $req->post('name'),
            'slug'        => slug((string)$req->post('name')),
            'description' => $req->raw('description'),
            'is_active'   => (int)(bool)$req->post('is_active'),
            'sort_order'  => (int)$req->post('sort_order', 0),
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        // Clear query cache
        (new \App\Services\CacheService())->clear();
        \App\Services\ActivityLogger::log('category_create', 'categories', null, 'Created category: ' . $req->post('name'));

        $this->redirectWithSuccess('/admin/categories', 'Category created.');
    }
    public function edit(Request $req, Response $res, array $params): void
    {
        $db = \App\Core\Database::getInstance();
        $category = $db->fetchOne("SELECT * FROM `categories` WHERE id=?", [$params['id']]);
        if (!$category) abort(404);
        $this->view('admin.categories.form', ['title' => 'Edit Category', 'category' => $category]);
    }
    public function update(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->update('categories', [
            'parent_id'   => $req->post('parent_id') ?: null,
            'name'        => $req->post('name'),
            'description' => $req->raw('description'),
            'is_active'   => (int)(bool)$req->post('is_active'),
            'sort_order'  => (int)$req->post('sort_order', 0),
            'updated_at'  => date('Y-m-d H:i:s'),
        ], ['id' => $params['id']]);

        // Clear query cache
        (new \App\Services\CacheService())->clear();
        \App\Services\ActivityLogger::log('category_update', 'categories', (int)$params['id'], 'Updated category ID: ' . $params['id']);

        $this->redirectWithSuccess('/admin/categories', 'Category updated.');
    }
    public function delete(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->delete('categories', ['id' => $params['id']]);

        // Clear query cache
        (new \App\Services\CacheService())->clear();
        \App\Services\ActivityLogger::log('category_delete', 'categories', (int)$params['id'], 'Deleted category ID: ' . $params['id']);

        $this->redirectWithSuccess('/admin/categories', 'Category deleted.');
    }
}
