<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please login first.');
        }

        $userRole = session()->get('user_role');
        $allowedRoles = is_array($arguments) ? $arguments : [];

        if (! in_array($userRole, $allowedRoles, true)) {
            $body = view('layouts/header', ['title' => 'Access Denied'])
                . view('errors/forbidden')
                . view('layouts/footer');

            return service('response')
                ->setStatusCode(403)
                ->setBody($body);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing needed after response
    }
}
