<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectAfterLogin((string) session()->get('user_role'));
        }

        $data = [
            'title' => 'Login',
        ];

        return view('layouts/header', $data)
            . view('auth/login', $data)
            . view('layouts/footer');
    }

    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Invalid email or password.');
        }

        // Prevent session fixation by regenerating session ID after login
        session()->regenerate();
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);

        return $this->redirectAfterLogin($user['role']);
    }

    public function registerForm()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectAfterLogin((string) session()->get('user_role'));
        }

        $data = [
            'title' => 'Create Account',
        ];

        return view('layouts/header', $data)
            . view('auth/register', $data)
            . view('layouts/footer');
    }

    public function register()
    {
        $rules = [
            'name'             => 'required|min_length[2]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            // Public self-registration always assigns Reader role
            'role'     => 'Reader',
        ]);

        return redirect()->to(site_url('login'))
            ->with('success', 'Account created successfully. Please login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'))
            ->with('success', 'You have been logged out.');
    }

    private function redirectAfterLogin(string $role)
    {
        if ($role === 'Reader') {
            return redirect()->to(site_url('/'));
        }

        return redirect()->to(site_url('admin'));
    }
}
