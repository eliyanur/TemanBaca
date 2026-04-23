function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    input.type = input.type === 'password' ? 'text' : 'password';

    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
}