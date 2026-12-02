<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class TeamController extends BaseController
{
    public function index(): string
    {
        return view('admin/team', ['title' => 'Team & permissions', 'users' => (new UserModel())->orderBy('name', 'ASC')->findAll()]);
    }

    public function create()
    {
        $data = [
            'name' => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'role' => (string) $this->request->getPost('role'),
            'password' => (string) $this->request->getPost('password'),
            'confirmation' => (string) $this->request->getPost('confirmation'),
        ];
        if (! $this->validateData($data, ['name' => 'required|max_length[120]', 'email' => 'required|valid_email|max_length[191]', 'role' => 'required|in_list[admin,super_admin]', 'password' => 'required|min_length[12]|max_length[4096]', 'confirmation' => 'required|matches[password]'])) {
            return redirect()->back()->with('error', 'Enter a name, valid email, role and matching password of at least 12 characters.');
        }
        $model = new UserModel();
        if ($model->where('email', $data['email'])->first()) {
            return redirect()->back()->with('error', 'An account with that email already exists.');
        }
        try {
            $model->insert(['name' => $data['name'], 'email' => $data['email'], 'role' => $data['role'], 'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT)]);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            log_message('error', 'Team account creation failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'The account could not be created. Check that the email is not already in use.');
        }
        return redirect()->to(site_url('admin/team'))->with('success', 'Team account created.');
    }

    public function role(int $id)
    {
        $model = new UserModel();
        $user = $model->find($id);
        $role = (string) $this->request->getPost('role');
        // Super admins cannot be demoted or removed through the web interface.
        if (! $user || $user['role'] === 'super_admin' || ! in_array($role, ['admin', 'super_admin'], true)) {
            return redirect()->back()->with('error', 'That role change is not available.');
        }
        $model->update($id, ['role' => $role]);
        return redirect()->to(site_url('admin/team'))->with('success', 'Role updated.');
    }

    public function remove(int $id)
    {
        $model = new UserModel();
        $user = $model->find($id);
        if (! $user || $user['role'] === 'super_admin' || (int) $user['id'] === (int) session()->get('cms_user_id')) {
            return redirect()->back()->with('error', 'That account cannot be removed here.');
        }
        $model->delete($id);
        return redirect()->to(site_url('admin/team'))->with('success', 'Team account removed.');
    }
}
