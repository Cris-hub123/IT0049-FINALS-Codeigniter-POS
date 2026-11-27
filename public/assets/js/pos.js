// Shared authentication, management, modal and upload behavior. Sale estimates live in sales.js.
'use strict';
const toggle = document.querySelector('#pwToggle');
const password = document.querySelector('#p');
toggle?.addEventListener('click', () => {
  const show = password.type === 'password';
  password.type = show ? 'text' : 'password';
  toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  toggle.setAttribute('aria-pressed', String(show));
  toggle.querySelector('.bi-eye').classList.toggle('d-none', show);
  toggle.querySelector('.bi-eye-slash').classList.toggle('d-none', !show);
});
const modal = document.querySelector('#del');
modal?.addEventListener('show.bs.modal', event => {
  const trigger = event.relatedTarget;
  const form = modal.querySelector('[data-delete-form]');
  document.querySelector('#delName').textContent = trigger?.dataset.name || '';
  const action = trigger?.dataset.action;
  const valid = action && new URL(action, location.href).origin === location.origin;
  form.querySelector('[type="submit"]').disabled = !valid;
  if (valid) form.action = action; else form.removeAttribute('action');
});
document.querySelectorAll('[data-preview]').forEach(input => {
  let objectUrl;
  const image = document.getElementById(input.dataset.preview);
  const originalSource = image.src;
  input.addEventListener('change', () => {
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    if (input.files[0]) { objectUrl = URL.createObjectURL(input.files[0]); image.src = objectUrl; } else { image.src = originalSource; }
  });
});
document.querySelectorAll('form[data-saving]').forEach(form => {
  form.addEventListener('submit', () => {
    const button = form.querySelector('[type="submit"]');
    button.disabled = true; button.classList.add('btn-loading');
    button.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>');
  });
});
