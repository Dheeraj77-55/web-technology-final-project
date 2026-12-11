<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table         = 'articles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'title',
        'category_id',
        'user_id',
        'image',
        'summary',
        'content',
        'status',
        'reviewed_by',
        'review_note',
        'published_at',
    ];
    protected $useTimestamps = true;

    /**
     * Query builder for published articles shown to readers.
     */
    public function getPublishedQuery(?int $categoryId = null, ?string $search = null): self
    {
        $this->select('articles.*, categories.name AS category_name, users.name AS author_name')
            ->join('categories', 'categories.id = articles.category_id', 'left')
            ->join('users', 'users.id = articles.user_id', 'left')
            ->where('articles.status', 'Published');

        if ($categoryId !== null && $categoryId > 0) {
            $this->where('articles.category_id', $categoryId);
        }

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $this->groupStart()
                ->like('articles.title', $term)
                ->orLike('articles.summary', $term)
                ->orLike('articles.content', $term)
                ->groupEnd();
        }

        return $this->orderBy('articles.published_at', 'DESC')
            ->orderBy('articles.id', 'DESC');
    }

    /**
     * Fetch one article with category, author, and reviewer names.
     */
    public function getArticleWithDetails(int $id): ?array
    {
        return $this->select('articles.*, categories.name AS category_name, authors.name AS author_name, reviewers.name AS reviewer_name')
            ->join('categories', 'categories.id = articles.category_id', 'left')
            ->join('users AS authors', 'authors.id = articles.user_id', 'left')
            ->join('users AS reviewers', 'reviewers.id = articles.reviewed_by', 'left')
            ->where('articles.id', $id)
            ->first();
    }

    /**
     * Query builder for the admin/staff article management list.
     */
    public function getAdminArticlesQuery(?int $authorId = null, ?string $status = null): self
    {
        $this->select('articles.*, categories.name AS category_name, users.name AS author_name')
            ->join('categories', 'categories.id = articles.category_id', 'left')
            ->join('users', 'users.id = articles.user_id', 'left');

        if ($authorId !== null) {
            $this->where('articles.user_id', $authorId);
        }

        if ($status !== null && $status !== '') {
            $this->where('articles.status', $status);
        }

        return $this->orderBy('articles.updated_at', 'DESC')
            ->orderBy('articles.id', 'DESC');
    }
}
