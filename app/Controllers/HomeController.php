<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class HomeController extends BaseController
{
    public function index(): string
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();

        $search = $this->request->getGet('search');
        $search = is_string($search) ? trim($search) : '';

        $articles = $articleModel->getPublishedQuery(null, $search)->paginate(5);

        $data = [
            'title'           => 'Latest News',
            'articles'        => $articles,
            'pager'           => $articleModel->pager,
            'categories'      => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'currentCategory' => null,
            'search'          => $search,
        ];

        return view('layouts/header', $data)
            . view('home/index', $data)
            . view('layouts/footer');
    }

    public function category(int $categoryId): string
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();

        $category = $categoryModel->find($categoryId);
        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        $search = $this->request->getGet('search');
        $search = is_string($search) ? trim($search) : '';

        $articles = $articleModel->getPublishedQuery($categoryId, $search)->paginate(5);

        $data = [
            'title'           => $category['name'] . ' News',
            'articles'        => $articles,
            'pager'           => $articleModel->pager,
            'categories'      => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'currentCategory' => $category,
            'search'          => $search,
        ];

        return view('layouts/header', $data)
            . view('home/index', $data)
            . view('layouts/footer');
    }

    public function show(int $id): string
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->getArticleWithDetails($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        // Only Published articles are visible to Readers and Guests.
        if ($article['status'] !== 'Published') {
            $isLoggedIn = (bool) session()->get('isLoggedIn');
            $role       = session()->get('user_role');
            $userId     = (int) session()->get('user_id');

            $canPreview = $isLoggedIn && (
                in_array($role, ['Admin', 'Editor'], true)
                || ($role === 'Author' && (int) $article['user_id'] === $userId)
            );

            if (! $canPreview) {
                throw PageNotFoundException::forPageNotFound('Article not found.');
            }
        }

        $data = [
            'title'   => $article['title'],
            'article' => $article,
        ];

        return view('layouts/header', $data)
            . view('home/show', $data)
            . view('layouts/footer');
    }
}
