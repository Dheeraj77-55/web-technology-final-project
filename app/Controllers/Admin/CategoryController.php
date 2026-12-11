<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->orderBy('name', 'ASC')->findAll();

        $data = [
            'title'      => 'Manage Categories',
            'categories' => $categories,
        ];

        return view('layouts/header', $data)
            . view('admin/categories/index', $data)
            . view('layouts/footer');
    }

    public function create(): string
    {
        $data = [
            'title' => 'Add Category',
        ];

        return view('layouts/header', $data)
            . view('admin/categories/create', $data)
            . view('layouts/footer');
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]|is_unique[categories.name]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new CategoryModel();
        $categoryModel->insert([
            'name' => trim((string) $this->request->getPost('name')),
        ]);

        return redirect()->to(site_url('admin/categories'))
            ->with('success', 'Category added successfully.');
    }

    public function edit(int $id): string
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        $data = [
            'title'    => 'Edit Category',
            'category' => $category,
        ];

        return view('layouts/header', $data)
            . view('admin/categories/edit', $data)
            . view('layouts/footer');
    }

    public function update(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        $rules = [
            'name' => "required|min_length[2]|max_length[100]|is_unique[categories.name,id,{$id}]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel->update($id, [
            'name' => trim((string) $this->request->getPost('name')),
        ]);

        return redirect()->to(site_url('admin/categories'))
            ->with('success', 'Category updated successfully.');
    }

    public function delete(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        $articleModel = new ArticleModel();
        $usedCount    = $articleModel->where('category_id', $id)->countAllResults();

        if ($usedCount > 0) {
            return redirect()->to(site_url('admin/categories'))
                ->with('error', 'Cannot delete category because articles are assigned to it.');
        }

        $categoryModel->delete($id);

        return redirect()->to(site_url('admin/categories'))
            ->with('success', 'Category deleted successfully.');
    }
}
