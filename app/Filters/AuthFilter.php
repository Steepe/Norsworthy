<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('cms_user_id')) {
            return redirect()->to(site_url('admin/login'))->with('error', 'Please sign in to continue.');
        }
        $user = (new UserModel())->find(session()->get('cms_user_id'));
        if (! $user || ! in_array($user['role'], ['super_admin', 'admin', 'editor'], true)) {
            session()->destroy();
            return redirect()->to(site_url('admin/login'))->with('error', 'Please sign in to continue.');
        }
        session()->set(['cms_user_name' => $user['name'], 'cms_user_role' => $user['role']]);
        if ($arguments && in_array('super_admin', $arguments, true) && $user['role'] !== 'super_admin') {
            return service('response')->setStatusCode(403)->setBody('You do not have permission to manage team accounts.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): void
    {
    }
}
