# Norsworthy

## CMS administration

The CMS supports `super_admin`, `admin`, and legacy `editor` accounts. Super admins can create accounts, promote admins and remove non-super-admin accounts under **Team & permissions**. Admins and legacy editors can manage content, media and enquiries. Super admins cannot be removed or demoted through the web interface. Account permissions are rechecked on each request.

To grant the first super-admin role to an existing account, a trusted server operator can run from the application directory:

```sh
php spark cms:promote-super-admin person@example.com
```

The command changes the role of an existing account only; it does not create an account or change its password. For a new installation, the seeder creates an initial super admin only when `CMS_ADMIN_EMAIL` and `CMS_ADMIN_PASSWORD` are configured, and the password is at least 12 characters. It has no fallback password. Do not run the seeder to create accounts on an existing site without reviewing its other content-seeding effects.

The login endpoint limits requests by IP using the configured cache. Production must have a working shared cache if the application runs on multiple servers; the dummy cache cannot enforce limits. Account creation requires an initial password, which must be delivered securely outside the application. Two-factor authentication, self-service recovery, forced password change, and an audit log are not yet implemented.

