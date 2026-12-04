<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** Set a new password for a CMS account from the terminal (for a forgotten password). */
class ResetPassword extends BaseCommand
{
    protected $group = 'CMS';
    protected $name = 'cms:reset-password';
    protected $description = 'Set a new password for an existing CMS account. The password is typed hidden.';
    protected $usage = 'cms:reset-password <email>';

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
        $password = $this->hidden('New password (12 or more characters): ');
        if (mb_strlen($password) < 12) {
            CLI::error('The password must be at least 12 characters. Nothing was changed.');
            return EXIT_ERROR;
        }
        if ($this->hidden('Type it again: ') !== $password) {
            CLI::error('The two passwords do not match. Nothing was changed.');
            return EXIT_ERROR;
        }
        if (! $model->update($user['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)])) {
            CLI::error('The account could not be updated.');
            return EXIT_ERROR;
        }
        CLI::write('Password updated. Sign in at /admin with ' . $email . '.', 'green');
        return EXIT_SUCCESS;
    }

    /** Read one line without echoing it to the screen. */
    private function hidden(string $prompt): string
    {
        CLI::print($prompt);
        $tty = function_exists('posix_isatty') ? posix_isatty(STDIN) : true;
        if ($tty) shell_exec('stty -echo');
        $line = fgets(STDIN);
        if ($tty) shell_exec('stty echo');
        CLI::newLine();
        return rtrim((string) $line, "\r\n");
    }
}
