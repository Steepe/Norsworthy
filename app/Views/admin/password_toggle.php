<style>
  .cms-password-wrap { position: relative; display: block; }
  .cms-field .cms-password-wrap input { padding-right: 5rem; }
  .cms-password-toggle { position: absolute; right: .5rem; top: 50%; transform: translateY(-50%); border: 0; padding: .5rem; background: transparent; color: #1e5737; font-family: inherit; font-size: 14px; font-weight: 600; line-height: 1; cursor: pointer; }
  .cms-password-toggle:focus-visible { outline: 2px solid #1e5737; outline-offset: 2px; border-radius: 4px; }
</style>
<script>
  document.querySelectorAll('input[type="password"]').forEach((input, index) => {
    const wrapper = document.createElement('span');
    const button = document.createElement('button');
    const label = input.closest('label')?.childNodes[0]?.textContent.trim() || 'password';
    if (!input.id) input.id = `cms-password-${index + 1}`;
    wrapper.className = 'cms-password-wrap';
    button.type = 'button';
    button.className = 'cms-password-toggle';
    button.textContent = 'Show';
    button.setAttribute('aria-controls', input.id);
    button.setAttribute('aria-label', `Show ${label.toLowerCase()}`);
    button.setAttribute('aria-pressed', 'false');
    input.before(wrapper);
    wrapper.append(input, button);
    button.addEventListener('click', () => {
      const showing = input.type === 'password';
      input.type = showing ? 'text' : 'password';
      button.textContent = showing ? 'Hide' : 'Show';
      button.setAttribute('aria-label', `${showing ? 'Hide' : 'Show'} ${label.toLowerCase()}`);
      button.setAttribute('aria-pressed', String(showing));
    });
  });
</script>
