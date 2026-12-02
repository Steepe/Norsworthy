<?= $this->extend('admin/layout') ?><?= $this->section('content') ?>
<div class="cms-content"><header class="cms-list-head"><div><h1>Team &amp; permissions</h1><p>Manage access to the website editor.</p></div><a href="<?= site_url('admin/profile') ?>">My account</a></header>
<div class="cms-account-grid"><section class="cms-card cms-account-card"><h2>Team members</h2><p>Super admins manage team accounts. Admins and existing editors can manage website content and enquiries.</p>
<?php foreach ($users as $member): ?><div class="cms-team-row"><span><strong><?= esc($member['name']) ?></strong><span><?= esc($member['email']) ?></span></span><b class="cms-team-role"><?= esc(str_replace('_', ' ', $member['role'])) ?></b></div>
<?php if ($member['role'] !== 'super_admin'): ?><form method="post" action="<?= site_url('admin/team/'.$member['id'].'/role') ?>"><?= csrf_field() ?><label class="cms-field">Change role<select name="role"><option value="admin" <?= $member['role'] === 'admin' ? 'selected' : '' ?>>Admin</option><option value="super_admin">Super admin</option></select></label><button class="cms-primary">Update role</button></form><form method="post" action="<?= site_url('admin/team/'.$member['id'].'/remove') ?>" onsubmit="return confirm('Remove this account? This cannot be undone.')"><?= csrf_field() ?><button type="submit">Remove account</button></form><?php endif ?><hr><?php endforeach ?></section>
<section class="cms-card cms-account-card"><h2>Invite team member</h2><p>They will use a private link to enter their name and choose a password. Links expire after 48 hours and can be used once.</p><form id="invite-form" method="post" action="<?= site_url('admin/team/create') ?>"><?= csrf_field() ?><label class="cms-field">Email<input type="email" name="email" maxlength="191" required></label><label class="cms-field">Role<select name="role"><option value="admin">Admin</option><option value="super_admin">Super admin</option></select></label><button class="cms-primary" type="submit">Send invitation</button></form>
<div id="invite-result" <?= session('invite_link') ? '' : 'hidden' ?>><p id="invite-status" role="status"></p><label class="cms-field">Invitation link<input id="invite-link" value="<?= esc(session('invite_link') ?? '', 'attr') ?>" readonly></label><button id="invite-copy" type="button">Copy invitation link</button><p>Share this private link only with the invited person.</p></div><p>Super-admin accounts cannot be removed or demoted through this screen.</p></section></div></div>
<script>
(() => {
    const form = document.getElementById('invite-form'), result = document.getElementById('invite-result');
    const link = document.getElementById('invite-link'), status = document.getElementById('invite-status');
    document.getElementById('invite-copy').addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(link.value); status.textContent = 'Invitation link copied.'; }
        catch (_) { link.focus(); link.select(); status.textContent = 'Select and copy the link above.'; }
    });
    form.addEventListener('submit', async event => {
        event.preventDefault();
        const button = form.querySelector('button[type=submit]');
        button.disabled = true;
        status.textContent = 'Creating invitation…'; result.hidden = false; link.value = '';
        let resolveClipboard, rejectClipboard, copyAttempt;
        if (navigator.clipboard && window.ClipboardItem) {
            const content = new Promise((resolve, reject) => { resolveClipboard = resolve; rejectClipboard = reject; });
            try { copyAttempt = navigator.clipboard.write([new ClipboardItem({ 'text/plain': content })]).then(() => true, () => false); }
            catch (_) { copyAttempt = Promise.resolve(false); content.catch(() => {}); }
        }
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            const data = await response.json();
            if (data.csrf) document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach(input => input.value = data.csrf);
            if (!response.ok || !data.success) throw new Error(data.message || 'Could not create the invitation.');
            link.value = data.url;
            if (resolveClipboard) resolveClipboard(new Blob([data.url], { type: 'text/plain' }));
            let copied = copyAttempt ? await copyAttempt : false;
            if (!copied && navigator.clipboard) { try { await navigator.clipboard.writeText(data.url); copied = true; } catch (_) {} }
            status.textContent = data.message + (copied ? ' Link copied to clipboard.' : ' Use the copy button below to copy the link.');
            form.reset();
        } catch (error) {
            if (rejectClipboard) rejectClipboard(error);
            status.textContent = error.message || 'The invitation request failed. Check the team page before trying again.';
        } finally { button.disabled = false; }
    });
})();
</script>
<?= $this->endSection() ?>
