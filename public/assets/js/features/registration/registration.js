/* Feature: Registration. Validate password confirmation and initialize password visibility. */
(() => {
  const panel = document.querySelector('.mm-register-panel');
  if (!panel || panel.dataset.initialized) return;
  panel.dataset.initialized = 'true';
  window.MiniMatesAuth.initializePasswordVisibility(panel);
  const password = panel.querySelector('#register-password');
  const confirmation = panel.querySelector('#register-confirm');
  function validateConfirmation() {
    confirmation.setCustomValidity(
      confirmation.value && password.value !== confirmation.value
        ? 'Passwords do not match.'
        : '',
    );
  }
  password.addEventListener('input', validateConfirmation);
  confirmation.addEventListener('input', validateConfirmation);
})();
