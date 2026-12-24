<?php
/**
 * Nova Wood - Admin Product Management Controller
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\ProductModel;
use App\Validation\Validator;

class ProductController extends Controller
{
    private ProductModel $productModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
        $this->productModel = new ProductModel();
    }

    public function index(Request $request, Response $response): void
    {
        $db = \App\Core\Database::getInstance();
        $page = (int) $request->get('page', 1);
        $search = $request->get('q', '');
        $catId = (int) $request->get('category_id', 0);

        // Fetch products via model helper
        $result = $this->productModel->getAdminList($page, 20, $search, $catId);

        // Fetch categories for filter option dropdown
        $categories = $db->fetchAll("SELECT id, name FROM `categories` ORDER BY name ASC");

        $this->view('admin.products.index', [
            'title'       => 'Manage Products — Nova Wood',
            'products'    => $result['data'],
            'total'       => $result['total'],
            'pagination'  => $this->paginate($result['total'], 20, $page),
            'categories'  => $categories,
            'search'      => $search,
            'categoryId'  => $catId,
        ]);
    }

    public function create(Request $request, Response $response): void
    {
        $db = \App\Core\Database::getInstance();

        $categories = $db->fetchAll("SELECT id, name FROM `categories` ORDER BY name ASC");
        $brands     = $db->fetchAll("SELECT id, name FROM `brands` ORDER BY name ASC");
        $suppliers  = $db->fetchAll("SELECT id, name FROM `suppliers` ORDER BY name ASC");

        $this->view('admin.products.create', [
            'title'      => 'Add Product — Nova Wood Panel',
            'categories' => $categories,
            'brands'     => $brands,
            'suppliers'  => $suppliers,
        ]);
    }

    public function store(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        $validator = Validator::make($request->all(), [
            'name'        => 'required|min:3|max:255',
            'sku'         => 'required|max:80|unique:products,sku',
            'price'       => 'required|numeric|min_value:0',
            'category_id' => 'required|integer',
            'stock'       => 'required|integer|min_value:0',
        ]);

        if ($validator->fails()) {
            $this->session->flash('errors', $validator->errors());
            $this->session->flash('old', $request->all());
            $this->redirect('/admin/products/create');
            return;
        }

        // Upload Thumbnail Image
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->uploadFile($request->file('thumbnail'), 'products');
        }

        $productId = null;
        $db = \App\Core\Database::getInstance();
        $db->transaction(function($db) use ($request, $thumbnailPath, &$productId) {
            // 1. Insert product record
            $productId = $this->productModel->create([
                'category_id'       => (int) $request->post('category_id'),
                'brand_id'          => $request->post('brand_id') ? (int) $request->post('brand_id') : null,
                'supplier_id'       => $request->post('supplier_id') ? (int) $request->post('supplier_id') : null,
                'name'              => $request->post('name'),
                'slug'              => $this->generateUniqueSlug($request->post('name')),
                'sku'               => $request->post('sku'),
                'barcode'           => $request->post('barcode') ?: null,
                'short_description' => $request->post('short_description') ?: null,
                'description'       => $request->raw('description') ?: null,
                'price'             => (float) $request->post('price'),
                'sale_price'        => $request->post('sale_price') ? (float) $request->post('sale_price') : null,
                'cost_price'        => $request->post('cost_price') ? (float) $request->post('cost_price') : null,
                'material'          => $request->post('material') ?: null,
                'wood_type'         => $request->post('wood_type') ?: null,
                'color'             => $request->post('color') ?: null,
                'dimensions'        => $request->post('dimensions') ?: null,
                'weight'            => $request->post('weight') ? (float) $request->post('weight') : null,
                'warranty'          => $request->post('warranty') ?: null,
                'thumbnail'         => $thumbnailPath,
                'is_active'         => (bool) $request->post('is_active', true),
                'is_featured'       => (bool) $request->post('is_featured', false),
                'is_new_arrival'    => (bool) $request->post('is_new_arrival', false),
                'is_best_seller'    => (bool) $request->post('is_best_seller', false),
            ]);

            // 2. Initialize inventory track record
            $db->insert('inventory', [
                'product_id'      => $productId,
                'quantity'        => (int) $request->post('stock', 0),
                'low_stock_alert' => (int) $request->post('low_stock_alert', 5),
                'manage_stock'    => 1,
            ]);
        });

        // Log product creation
        if ($productId) {
            \App\Services\ActivityLogger::log(
                'product_create',
                'products',
                (int)$productId,
                "Product '" . $request->post('name') . "' was created."
            );
        }

        // Clear query cache
        (new \App\Services\CacheService())->clear();

        $this->redirectWithSuccess('/admin/products', 'Product added successfully.');
    }

    public function edit(Request $request, Response $response, array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        $product = $this->productModel->findWithDetails($id);

        if (!$product) {
            abort(404, 'Product not found.');
        }

        $db = \App\Core\Database::getInstance();
        $categories = $db->fetchAll("SELECT id, name FROM `categories` ORDER BY name ASC");
        $brands     = $db->fetchAll("SELECT id, name FROM `brands` ORDER BY name ASC");
        $suppliers  = $db->fetchAll("SELECT id, name FROM `suppliers` ORDER BY name ASC");

        $this->view('admin.products.edit', [
            'title'      => 'Edit Product — Nova Wood Panel',
            'product'    => $product,
            'categories' => $categories,
            'brands'     => $brands,
            'suppliers'  => $suppliers,
        ]);
    }

    public function update(Request $request, Response $response, array $params): void
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $validator = Validator::make($request->all(), [
            'name'        => 'required|min:3|max:255',
            'sku'         => "required|max:80|unique:products,sku,{$id}",
            'price'       => 'required|numeric|min_value:0',
            'category_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $this->session->flash('errors', $validator->errors());
            $this->session->flash('old', $request->all());
            $this->redirect("/admin/products/{$id}/edit");
            return;
        }

        $product = $this->productModel->find($id);
        if (!$product) {
            abort(404, 'Product not found.');
        }

        // Get old thumbnail path
        $thumbnailPath = $product['thumbnail'];
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->uploadFile($request->file('thumbnail'), 'products');
        }

        $db = \App\Core\Database::getInstance();
        $db->transaction(function($db) use ($id, $request, $thumbnailPath) {
            // Update product attributes
            $this->productModel->update($id, [
                'category_id'       => (int) $request->post('category_id'),
                'brand_id'          => $request->post('brand_id') ? (int) $request->post('brand_id') : null,
                'supplier_id'       => $request->post('supplier_id') ? (int) $request->post('supplier_id') : null,
                'name'              => $request->post('name'),
                'slug'              => $this->generateUniqueSlug($request->post('name'), $id),
                'sku'               => $request->post('sku'),
                'barcode'           => $request->post('barcode') ?: null,
                'short_description' => $request->post('short_description') ?: null,
                'description'       => $request->raw('description') ?: null,
                'price'             => (float) $request->post('price'),
                'sale_price'        => $request->post('sale_price') ? (float) $request->post('sale_price') : null,
                'cost_price'        => $request->post('cost_price') ? (float) $request->post('cost_price') : null,
                'material'          => $request->post('material') ?: null,
                'wood_type'         => $request->post('wood_type') ?: null,
                'color'             => $request->post('color') ?: null,
                'dimensions'        => $request->post('dimensions') ?: null,
                'weight'            => $request->post('weight') ? (float) $request->post('weight') : null,
                'warranty'          => $request->post('warranty') ?: null,
                'thumbnail'         => $thumbnailPath,
                'is_active'         => (bool) $request->post('is_active', true),
                'is_featured'       => (bool) $request->post('is_featured', false),
                'is_new_arrival'    => (bool) $request->post('is_new_arrival', false),
                'is_best_seller'    => (bool) $request->post('is_best_seller', false),
            ]);

            // Update inventory alert
            $db->update('inventory', [
                'low_stock_alert' => (int) $request->post('low_stock_alert', 5),
            ], ['product_id' => $id]);
        });

        // Log product update
        \App\Services\ActivityLogger::log(
            'product_update',
            'products',
            $id,
            "Product '" . $request->post('name') . "' details updated."
        );

        // Clear query cache
        (new \App\Services\CacheService())->clear();

        $this->redirectWithSuccess('/admin/products', 'Product details updated successfully.');
    }

    public function delete(Request $request, Response $response, array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        
        // Fetch product name for logging before delete
        $product = $this->productModel->find($id);
        $productName = $product ? $product['name'] : 'Unknown Product';
        
        $this->productModel->delete($id);

        // Log product deletion
        \App\Services\ActivityLogger::log(
            'product_delete',
            'products',
            $id,
            "Product '{$productName}' soft deleted."
        );

        // Clear query cache
        (new \App\Services\CacheService())->clear();

        if ($request->isAjax()) {
            $this->success('Product soft deleted.');
            return;
        }

        $this->redirectWithSuccess('/admin/products', 'Product soft deleted.');
    }

    public function toggle(Request $request, Response $response, array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        $product = $this->productModel->find($id);

        if ($product) {
            $newStatus = !(bool) $product['is_active'];
            $this->productModel->update($id, ['is_active' => $newStatus]);
            
            // Clear query cache
            (new \App\Services\CacheService())->clear();
            
            $this->success('Status toggled successfully.', ['is_active' => $newStatus]);
            return;
        }

        $this->error('Product not found.', 404);
    }

    // -------------------------------------------------------
    // Helper Upload method
    // -------------------------------------------------------

    private function uploadFile(array $file, string $folder): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes, true)) {
            throw new \RuntimeException('Invalid file type.');
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('nw_', true) . '.' . $ext;

        $destDir = PUBLIC_PATH . '/uploads/' . $folder;
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $destFile = $destDir . '/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $destFile)) {
            return 'uploads/' . $folder . '/' . $filename;
        }

        return null;
  
    }
    
    
    private function generateUniqueSlug(string $name, ?int $excludeId = null): string
    
    {
        $slug = slug($name);
        $db = \App\Core\Database::getInstance();
        
        $query = "SELECT id FROM `products` WHERE `slug` = ?";
        $params = [$slug];
        if ($excludeId !== null) {
            $query .= " AND `id` != ?";
            $params[] = $excludeId;
    }
    
        $exists = $db->fetchAll($query, $params);
    if (empty($exists)) {
        return $slug;
    }
    
    $i = 1;
    while (true) {
            $newSlug = $slug . '-' . $i;
            $query = "SELECT id FROM `products` WHERE `slug` = ?";
            $params = [$newSlug];
            if ($excludeId !== null) {
                $query .= " AND `id` != ?";
                $params[] = $excludeId;
        }
        $exists = $db->fetchAll($query, $params);
        if (empty($exists)) {
            return $newSlug;
        }
        $i++;
    }
}

    
    
}
