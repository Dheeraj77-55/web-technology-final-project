<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();
        $userModel     = new UserModel();

        $role   = session()->get('user_role');
        $userId = (int) session()->get('user_id');

        // Authors only see counts for their own articles; Admin/Editor see all articles
        $scopeAuthorId = ($role === 'Author') ? $userId : null;

        $counts = [
            'Draft'     => $this->countByStatus($articleModel, 'Draft', $scopeAuthorId),
            'Submitted' => $this->countByStatus($articleModel, 'Submitted', $scopeAuthorId),
            'Published' => $this->countByStatus($articleModel, 'Published', $scopeAuthorId),
            'Rejected'  => $this->countByStatus($articleModel, 'Rejected', $scopeAuthorId),
        ];

        $data = [
            'title'           => 'Dashboard',
            'role'            => $role,
            'counts'          => $counts,
            'totalCategories' => $categoryModel->countAllResults(),
            'totalUsers'      => $userModel->countAllResults(),
        ];

        return view('layouts/header', $data)
            . view('admin/dashboard', $data)
            . view('layouts/footer');
    }

    private function countByStatus(ArticleModel $model, string $status, ?int $authorId): int
    {
        $builder = $model->builder();
        $builder->where('status', $status);
        if ($authorId !== null) {
            $builder->where('user_id', $authorId);
        }

        return (int) $builder->countAllResults();
    }
}
