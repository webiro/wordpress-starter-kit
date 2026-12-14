/**
 * Branded login page behaviour: password visibility toggle.
 *
 * The form still posts to wp-login.php; this script never handles credentials.
 */
(() => {
  'use strict';

  const config = window.webiroLogin || {};
  const showLabel = config.showPassword || 'Show password';
  const hideLabel = config.hidePassword || 'Hide password';

  const input = document.getElementById('user_pass');
  if (!input) return;

  const wrap = document.createElement('span');
  wrap.className = 'wb-password-wrap';

  input.parentNode.insertBefore(wrap, input);
  wrap.appendChild(input);

  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'wb-password-toggle';
  button.setAttribute('aria-pressed', 'false');
  button.setAttribute('aria-label', showLabel);
  button.textContent = showLabel;

  wrap.appendChild(button);

  button.addEventListener('click', () => {
    const visible = input.type === 'text';
    input.type = visible ? 'password' : 'text';
    button.setAttribute('aria-pressed', visible ? 'false' : 'true');
    button.setAttribute('aria-label', visible ? showLabel : hideLabel);
    button.textContent = visible ? showLabel : hideLabel;
    input.focus({ preventScroll: true });
  });
})();
