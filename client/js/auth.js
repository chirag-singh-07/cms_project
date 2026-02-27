// Authentication Logic for CampusVoice

const API_BASE = '../api';

document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const roleOptions = document.querySelectorAll('.role-option');
    const errorMsg = document.getElementById('error-msg');

    let selectedRole = 'student';

    // Role Selection Handling
    roleOptions.forEach(opt => {
        opt.addEventListener('click', () => {
            roleOptions.forEach(o => o.classList.remove('active'));
            opt.classList.add('active');
            selectedRole = opt.dataset.role;
        });
    });

    // Toggle between Login and Register
    window.toggleAuth = (type) => {
        const loginTab = document.querySelector('.auth-tab:nth-child(1)');
        const registerTab = document.querySelector('.auth-tab:nth-child(2)');
        const title = document.getElementById('auth-title');
        const subtitle = document.getElementById('auth-subtitle');

        errorMsg.style.display = 'none';

        if (type === 'login') {
            loginTab.classList.add('active');
            registerTab.classList.remove('active');
            loginForm.classList.remove('hidden');
            registerForm.classList.add('hidden');
            title.textContent = 'Welcome Back';
            subtitle.textContent = 'Login to your account to continue';
        } else {
            loginTab.classList.remove('active');
            registerTab.classList.add('active');
            loginForm.classList.add('hidden');
            registerForm.classList.remove('hidden');
            title.textContent = 'Join CampusVoice';
            subtitle.textContent = 'Create an account to voice your opinion';
        }
    };

    // Handle Login
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;

            try {
                const response = await fetch(`${API_BASE}/auth.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'login',
                        email: email,
                        password: password
                    })
                });

                const result = await response.json();

                if (result.success) {
                    localStorage.setItem('cms_currentUser', JSON.stringify(result.data.user));
                    localStorage.setItem('cms_token', result.data.token);
                    redirectToDashboard(result.data.user.role);
                } else {
                    showError(result.message || 'Login failed');
                }
            } catch (error) {
                showError('Error: ' + error.message);
            }
        });
    }

    // Handle Registration
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('reg-name').value;
            const email = document.getElementById('reg-email').value;
            const password = document.getElementById('reg-password').value;

            try {
                const response = await fetch(`${API_BASE}/auth.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'register',
                        name: name,
                        email: email,
                        password: password,
                        role: selectedRole
                    })
                });

                const result = await response.json();

                if (result.success) {
                    localStorage.setItem('cms_currentUser', JSON.stringify(result.data.user));
                    localStorage.setItem('cms_token', result.data.token);
                    redirectToDashboard(selectedRole);
                } else {
                    showError(result.message || 'Registration failed');
                }
            } catch (error) {
                showError('Error: ' + error.message);
            }
        });
    }

    function showError(message) {
        errorMsg.textContent = message;
        errorMsg.style.display = 'block';
    }

    function redirectToDashboard(role) {
        if (role === 'admin') window.location.href = 'admin-panel.html';
        else window.location.href = 'feed.html';
    }
});
