<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class UserController extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();
        $users     = $userModel->orderBy('id', 'ASC')->findAll();

        $data = [
            'title' => 'Manage Users',
            'users' => $users,
        ];

        return view('layouts/header', $data)
            . view('admin/users/index', $data)
            . view('layouts/footer');
    }

    public function create(): string
    {
        $data = [
            'title' => 'Add User',
        ];

        return view('layouts/header', $data)
            . view('admin/users/create', $data)
            . view('layouts/footer');
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[2]|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[Admin,Editor,Author,Reader]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => (string) $this->request->getPost('role'),
        ]);

        return redirect()->to(site_url('admin/users'))
            ->with('success', 'User created successfully.');
    }

    public function edit(int $id): string
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if (! $user) {
            throw PageNotFoundException::forPageNotFound('User not found.');
        }

        $data = [
            'title' => 'Edit User',
            'user'  => $user,
        ];

        return view('layouts/header', $data)
            . view('admin/users/edit', $data)
            . view('layouts/footer');
    }

    public function update(int $id)
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if (! $user) {
            throw PageNotFoundException::forPageNotFound('User not found.');
        }

        $rules = [
            'name'  => 'required|min_length[2]|max_length[100]',
            'email' => "required|valid_email|max_length[150]|is_unique[users.email,id,{$id}]",
            'role'  => 'required|in_list[Admin,Editor,Author,Reader]',
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $rules['password'] = 'min_length[6]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => trim((string) $this->request->getPost('email')),
            'role'  => (string) $this->request->getPost('role'),
        ];

        if ($newPassword !== '') {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $updateData);

        return redirect()->to(site_url('admin/users'))
            ->with('success', 'User updated successfully.');
    }

    public function delete(int $id)
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if (! $user) {
            throw PageNotFoundException::forPageNotFound('User not found.');
        }

        if ((int) session()->get('user_id') === $id) {
            return redirect()->to(site_url('admin/users'))
                ->with('error', 'You cannot delete your own logged-in account.');
        }

        $articleModel = new ArticleModel();
        $articleCount = $articleModel->where('user_id', $id)->countAllResults();

        if ($articleCount > 0) {
            return redirect()->to(site_url('admin/users'))
                ->with('error', 'Cannot delete user because they have existing articles.');
        }

        $userModel->delete($id);

        return redirect()->to(site_url('admin/users'))
            ->with('success', 'User deleted successfully.');
    }
}
