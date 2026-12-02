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
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'role' => (string) $this->request->getPost('role'),
        ];
        if (! $this->validateData($data, ['email' => 'required|valid_email|max_length[191]', 'role' => 'required|in_list[admin,super_admin]'])) {
            return $this->inviteResponse(false, 'Enter a valid email address and role.');
        }
        if ((new UserModel())->where('email', $data['email'])->first()) {
            return $this->inviteResponse(false, 'An account with that email already exists.');
        }
        try {
            $token = bin2hex(random_bytes(32));
            db_connect()->table('admin_invitations')->insert([
                'email' => $data['email'], 'role' => $data['role'],
                'token_hash' => hash('sha256', $token),
                'created_at' => date('Y-m-d H:i:s'), 'expires_at' => date('Y-m-d H:i:s', time() + 48 * 3600),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Could not create team invitation.');
            return $this->inviteResponse(false, 'The invitation could not be created. Please try again.');
        }

        $url = site_url('admin/invitation/' . $token);
        $config = config('Email');
        $message = 'Email is not configured. Share the invitation link directly.';
        if (filter_var($config->fromEmail, FILTER_VALIDATE_EMAIL)) {
            try {
                $email = service('email');
                $email->setFrom($config->fromEmail, $config->fromName ?: 'Norsworthy Farms');
                $email->setTo($data['email']);
                $email->setSubject('Your Norsworthy Farms admin invitation');
                $email->setMailType('text');
                $email->setMessage("You have been invited to join the Norsworthy Farms website team.\n\nOpen this link to enter your details and choose your password:\n" . $url . "\n\nThis link expires in 48 hours and can be used once.");
                $message = $email->send() ? 'Invitation submitted to the mail service. You can also share the link directly.' : 'Email could not be sent. Share the invitation link directly.';
            } catch (\Throwable $e) {
                $message = 'Email could not be sent. Share the invitation link directly.';
            }
        }
        return $this->inviteResponse(true, $message, $url);
    }

    private function inviteResponse(bool $success, string $message, string $url = '')
    {
        if ($this->request->isAJAX()) {
            return $this->response->setHeader('Cache-Control', 'no-store')->setJSON([
                'success' => $success, 'message' => $message, 'url' => $url,
                'csrf' => csrf_hash(),
            ]);
        }
        $redirect = redirect()->to(site_url('admin/team'));
        return $success ? $redirect->with('success', $message)->with('invite_link', $url) : $redirect->with('error', $message);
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
