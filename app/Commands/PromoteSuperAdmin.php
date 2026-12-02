<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class PromoteSuperAdmin extends BaseCommand
{
    protected $group = 'CMS';
    protected $name = 'cms:promote-super-admin';
    protected $description = 'Promote an existing CMS account to super admin.';
    protected $usage = 'cms:promote-super-admin <email>';

    public function run(array $params)
    {
        $email = strtolower(trim((string) ($params[0] ?? '')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            CLI::error('Provide the email of an existing CMS account.');
            return EXIT_ERROR;
        }
        $model = new UserModel();
        $user = $model->where('email', $email)->first();
        if (! $user) {
            CLI::error('No CMS account matches that email.');
            return EXIT_ERROR;
        }
        if (! $model->update($user['id'], ['role' => 'super_admin'])) {
            CLI::error('The account could not be updated.');
            return EXIT_ERROR;
        }
        CLI::write('Account promoted to super admin.', 'green');
        return EXIT_SUCCESS;
    }
}
