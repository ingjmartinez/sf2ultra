const passwordInput = document.getElementById('password-input');
const passwordToggle = document.getElementById('password-addon');
const passwordIcon = passwordToggle.querySelector('i');

passwordToggle.hidden = false;
passwordToggle.addEventListener('click', () => {
    const visible = passwordInput.type === 'password';
    passwordInput.type = visible ? 'text' : 'password';
    passwordToggle.setAttribute('aria-pressed', String(visible));
    passwordIcon.classList.toggle('ri-eye-fill', !visible);
    passwordIcon.classList.toggle('ri-eye-off-fill', visible);
});
