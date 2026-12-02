<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class InvitationController extends BaseController
{
    private function invitation(string $token): ?array
    {
        if (! preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return null;
        }
        return db_connect()->table('admin_invitations')->where('token_hash', hash('sha256', $token))
            ->where('used_at', null)->where('expires_at >', date('Y-m-d H:i:s'))->get()->getRowArray();
    }

    public function show(string $token)
    {
        $this->response->setHeader('Cache-Control', 'no-store')->setHeader('Referrer-Policy', 'no-referrer');
        return view('admin/invitation', ['invitation' => $this->invitation($token), 'token' => $token]);
    }

    public function accept(string $token)
    {
        $invitation = $this->invitation($token);
        if (! $invitation) {
            return redirect()->to(site_url('admin/invitation/' . $token));
        }
        $data = [
            'name' => trim((string) $this->request->getPost('name')),
            'password' => (string) $this->request->getPost('password'),
            'confirmation' => (string) $this->request->getPost('confirmation'),
        ];
        if (! $this->validateData($data, ['name' => 'required|max_length[120]', 'password' => 'required|min_length[12]|max_length[4096]', 'confirmation' => 'required|matches[password]'])) {
            return redirect()->to(site_url('admin/invitation/' . $token))->with('error', 'Enter your name and matching passwords of at least 12 characters.');
        }
        $db = db_connect();
        $db->transBegin();
        try {
            $db->table('admin_invitations')->where('id', $invitation['id'])->where('used_at', null)
                ->where('expires_at >', date('Y-m-d H:i:s'))->update(['used_at' => date('Y-m-d H:i:s')]);
            if ($db->affectedRows() !== 1 || (new UserModel())->where('email', $invitation['email'])->first()) {
                $db->transRollback();
                return redirect()->to(site_url('admin/invitation/' . $token))->with('error', 'This invitation cannot be used. Please contact the team administrator.');
            }
            (new UserModel())->insert(['name' => $data['name'], 'email' => $invitation['email'], 'role' => $invitation['role'], 'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT)]);
            if (! $db->transStatus()) {
                throw new \RuntimeException('Invitation transaction failed.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Could not accept a team invitation.');
            return redirect()->to(site_url('admin/invitation/' . $token))->with('error', 'Your account could not be created. Please contact the team administrator.');
        }
        return redirect()->to(site_url('admin/login'))->with('success', 'Your account is ready. Please sign in.');
    }
}
