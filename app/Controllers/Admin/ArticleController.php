<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ArticleController extends BaseController
{
    public function index(): string
    {
        $articleModel = new ArticleModel();
        $role         = session()->get('user_role');
        $userId       = (int) session()->get('user_id');

        $statusFilter = (string) $this->request->getGet('status');
        $validStatuses = ['Draft', 'Submitted', 'Published', 'Rejected'];
        if (! in_array($statusFilter, $validStatuses, true)) {
            $statusFilter = '';
        }

        // Authors only see their own articles; Admin and Editor see all articles
        $scopeAuthorId = ($role === 'Author') ? $userId : null;
        $articles      = $articleModel->getAdminArticlesQuery($scopeAuthorId, $statusFilter)->paginate(5);

        $data = [
            'title'        => 'Manage Articles',
            'articles'     => $articles,
            'pager'        => $articleModel->pager,
            'role'         => $role,
            'currentUserId'=> $userId,
            'statusFilter' => $statusFilter,
        ];

        return view('layouts/header', $data)
            . view('admin/articles/index', $data)
            . view('layouts/footer');
    }

    public function create(): string
    {
        $categoryModel = new CategoryModel();

        $data = [
            'title'      => 'Add News Article',
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'role'       => session()->get('user_role'),
        ];

        return view('layouts/header', $data)
            . view('admin/articles/create', $data)
            . view('layouts/footer');
    }

    public function store()
    {
        $role   = session()->get('user_role');
        $userId = (int) session()->get('user_id');

        // Prevent non-Admins from directly setting status to Published
        $requestedStatus = (string) $this->request->getPost('status');
        if ($requestedStatus === '') {
            $requestedStatus = 'Draft';
        }
        if ($role !== 'Admin' && ! in_array($requestedStatus, ['Draft', 'Submitted'], true)) {
            return $this->forbiddenResponse('Only Editors or Admins can publish articles.');
        }

        $rules = $this->articleValidationRules($role);
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $this->handleImageUpload();

        $articleModel = new ArticleModel();
        $articleModel->insert([
            'title'        => trim((string) $this->request->getPost('title')),
            'category_id'  => (int) $this->request->getPost('category_id'),
            'user_id'      => $userId,
            'image'        => $imageName,
            'summary'      => trim((string) $this->request->getPost('summary')),
            'content'      => trim((string) $this->request->getPost('content')),
            'status'       => $requestedStatus,
            'reviewed_by'  => ($requestedStatus === 'Published') ? $userId : null,
            'published_at' => ($requestedStatus === 'Published') ? date('Y-m-d H:i:s') : null,
        ]);

        return redirect()->to(site_url('admin/articles'))
            ->with('success', 'Article saved successfully.');
    }

    public function edit(int $id)
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();
        $article       = $articleModel->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        if (! $this->canModifyArticle($article)) {
            return $this->forbiddenResponse('You are not authorized to edit this article.');
        }

        $data = [
            'title'      => 'Edit News Article',
            'article'    => $article,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'role'       => session()->get('user_role'),
        ];

        return view('layouts/header', $data)
            . view('admin/articles/edit', $data)
            . view('layouts/footer');
    }

    public function update(int $id)
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        if (! $this->canModifyArticle($article)) {
            return $this->forbiddenResponse('You are not authorized to update this article.');
        }

        $role   = session()->get('user_role');
        $userId = (int) session()->get('user_id');

        $requestedStatus = (string) $this->request->getPost('status');
        if ($requestedStatus === '') {
            $requestedStatus = $article['status'];
        }
        if ($role !== 'Admin' && ! in_array($requestedStatus, ['Draft', 'Submitted'], true)) {
            return $this->forbiddenResponse('Only Editors or Admins can publish articles.');
        }

        $rules = $this->articleValidationRules($role);
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $article['image'];
        $newImage  = $this->handleImageUpload();
        if ($newImage !== null) {
            $this->deleteImageFile($article['image']);
            $imageName = $newImage;
        } elseif ($this->request->getPost('remove_image') === '1') {
            $this->deleteImageFile($article['image']);
            $imageName = null;
        }

        $updateData = [
            'title'       => trim((string) $this->request->getPost('title')),
            'category_id' => (int) $this->request->getPost('category_id'),
            'image'       => $imageName,
            'summary'     => trim((string) $this->request->getPost('summary')),
            'content'     => trim((string) $this->request->getPost('content')),
            'status'      => $requestedStatus,
        ];

        if ($requestedStatus === 'Published' && empty($article['published_at'])) {
            $updateData['published_at'] = date('Y-m-d H:i:s');
            $updateData['reviewed_by']  = $userId;
        } elseif ($requestedStatus === 'Submitted') {
            $updateData['review_note'] = null;
        }

        $articleModel->update($id, $updateData);

        return redirect()->to(site_url('admin/articles'))
            ->with('success', 'Article updated successfully.');
    }

    public function delete(int $id)
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        if (! $this->canModifyArticle($article)) {
            return $this->forbiddenResponse('You are not authorized to delete this article.');
        }

        $this->deleteImageFile($article['image']);
        $articleModel->delete($id);

        return redirect()->to(site_url('admin/articles'))
            ->with('success', 'Article deleted successfully.');
    }

    public function submit(int $id)
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        $role   = session()->get('user_role');
        $userId = (int) session()->get('user_id');

        if ($role !== 'Admin' && (int) $article['user_id'] !== $userId) {
            return $this->forbiddenResponse('You can only submit your own articles.');
        }

        if (! in_array($article['status'], ['Draft', 'Rejected'], true)) {
            return redirect()->to(site_url('admin/articles'))
                ->with('error', 'Only Draft or Rejected articles can be submitted for review.');
        }

        $articleModel->update($id, [
            'status'      => 'Submitted',
            'review_note' => null,
        ]);

        return redirect()->to(site_url('admin/articles'))
            ->with('success', 'Article submitted for editor review.');
    }

    public function reviewQueue(): string
    {
        $articleModel = new ArticleModel();
        $articles     = $articleModel->getAdminArticlesQuery(null, 'Submitted')->paginate(5);

        $data = [
            'title'    => 'Editor Review Queue',
            'articles' => $articles,
            'pager'    => $articleModel->pager,
        ];

        return view('layouts/header', $data)
            . view('admin/articles/review', $data)
            . view('layouts/footer');
    }

    public function publish(int $id)
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        $role   = session()->get('user_role');
        $userId = (int) session()->get('user_id');

        // Only Admin or Editor can reach this route (enforced by RoleFilter too)
        if (! in_array($role, ['Admin', 'Editor'], true)) {
            return $this->forbiddenResponse('You are not authorized to publish articles.');
        }

        if ($role === 'Editor' && $article['status'] !== 'Submitted') {
            return redirect()->to(site_url('admin/review'))
                ->with('error', 'Editors can only publish articles that are Submitted for review.');
        }

        $articleModel->update($id, [
            'status'       => 'Published',
            'reviewed_by'  => $userId,
            'review_note'  => 'Approved and published.',
            'published_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('admin/review'))
            ->with('success', 'Article approved and published.');
    }

    public function reject(int $id)
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        $role   = session()->get('user_role');
        $userId = (int) session()->get('user_id');

        if (! in_array($role, ['Admin', 'Editor'], true)) {
            return $this->forbiddenResponse('You are not authorized to reject articles.');
        }

        if ($article['status'] !== 'Submitted') {
            return redirect()->to(site_url('admin/review'))
                ->with('error', 'Only Submitted articles can be rejected.');
        }

        $note = trim((string) $this->request->getPost('review_note'));
        if ($note === '') {
            $note = 'Rejected by editor. Please revise and resubmit.';
        }

        $articleModel->update($id, [
            'status'      => 'Rejected',
            'reviewed_by' => $userId,
            'review_note' => mb_substr($note, 0, 255),
        ]);

        return redirect()->to(site_url('admin/review'))
            ->with('success', 'Article rejected and returned to author.');
    }

    /**
     * Authorization check before editing or deleting an article.
     */
    private function canModifyArticle(array $article): bool
    {
        $role   = session()->get('user_role');
        $userId = (int) session()->get('user_id');

        if ($role === 'Admin') {
            return true;
        }

        // Author or Editor can only edit/delete their own Draft or Rejected articles
        $isOwner = ((int) $article['user_id'] === $userId);
        $isEditableStatus = in_array($article['status'], ['Draft', 'Rejected'], true);

        return $isOwner && $isEditableStatus;
    }

    private function articleValidationRules(string $role): array
    {
        $allowedStatuses = ($role === 'Admin')
            ? 'Draft,Submitted,Published,Rejected'
            : 'Draft,Submitted';

        $rules = [
            'title'       => 'required|min_length[3]|max_length[255]',
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'summary'     => 'permit_empty|max_length[500]',
            'content'     => 'required|min_length[10]',
            'status'      => "permit_empty|in_list[{$allowedStatuses}]",
        ];

        $file = $this->request->getFile('image');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/gif,image/webp]|ext_in[image,jpg,jpeg,png,gif,webp]|max_size[image,2048]';
        }

        return $rules;
    }

    private function handleImageUpload(): ?string
    {
        $file = $this->request->getFile('image');
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'articles';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);

            return $newName;
        }

        return null;
    }

    private function deleteImageFile(?string $fileName): void
    {
        if (empty($fileName)) {
            return;
        }

        $safeName = basename($fileName);
        $fullPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'articles' . DIRECTORY_SEPARATOR . $safeName;
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }

    private function forbiddenResponse(string $message)
    {
        $body = view('layouts/header', ['title' => 'Access Denied'])
            . '<h2>403 - Access Denied</h2><p class="msg-error">' . esc($message) . '</p>'
            . '<p><a href="' . site_url('admin/articles') . '">Back to Articles</a></p>'
            . view('layouts/footer');

        return $this->response->setStatusCode(403)->setBody($body);
    }
}
