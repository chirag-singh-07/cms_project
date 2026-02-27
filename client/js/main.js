// Main JS for shared functionality
console.log('CampusVoice App Initialized');

// Check auth state on load
document.addEventListener('DOMContentLoaded', () => {
    const user = JSON.parse(localStorage.getItem('cms_currentUser'));
    
    // If we were on a protected page, we would redirect here.
    // For index.html, we might change the "Login" button to "Dashboard"
    if (user) {
        const loginBtn = document.querySelector('a[href="auth.html"]');
        if (loginBtn) {
            loginBtn.textContent = 'Go to Feed';
            // redirect based on role
            if (user.role === 'admin') {
                loginBtn.textContent = 'Go to Admin Panel';
                loginBtn.href = 'admin-panel.html';
            } else {
                loginBtn.href = 'feed.html';
            }
        }
    }
});

// Common logout handler
window.logout = async () => {
    const token = localStorage.getItem('cms_token');
    if (token) {
        try {
            await api.logout();
        } catch (error) {
            console.error('Logout error:', error);
        }
    }
    localStorage.removeItem('cms_currentUser');
    localStorage.removeItem('cms_token');
    window.location.href = 'index.html';
};

// Redirect to dashboard helper
function redirectToDashboard(role) {
    if (role === 'admin') {
        window.location.href = 'admin-panel.html';
    } else {
        window.location.href = 'dashboard.html';
    }
}

// Check if page is protected and redirect if not authenticated
function protectPage() {
    const user = JSON.parse(localStorage.getItem('cms_currentUser'));
    const token = localStorage.getItem('cms_token');
    
    if (!user || !token) {
        window.location.href = 'auth.html';
        return null;
    }
    
    return user;
}

// Check if admin
function protectAdminPage() {
    const user = protectPage();
    if (!user || user.role !== 'admin') {
        window.location.href = 'dashboard.html';
        return null;
    }
    return user;
}
