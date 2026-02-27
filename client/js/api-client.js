// API Client for CMS Project

const API_BASE = '../api';

class APIClient {
    constructor() {
        this.baseURL = API_BASE;
    }

    getToken() {
        return localStorage.getItem('cms_token');
    }

    getHeaders() {
        const headers = {
            'Content-Type': 'application/json'
        };
        
        const token = this.getToken();
        if (token) {
            headers['Authorization'] = 'Bearer ' + token;
        }
        
        return headers;
    }

    async request(endpoint, options = {}) {
        const url = this.baseURL + endpoint;
        const config = {
            ...options,
            headers: this.getHeaders()
        };

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            if (!response.ok && response.status === 401) {
                // Token expired or invalid
                localStorage.removeItem('cms_token');
                localStorage.removeItem('cms_currentUser');
                window.location.href = 'auth.html';
            }

            return data;
        } catch (error) {
            return {
                success: false,
                message: 'Network error: ' + error.message
            };
        }
    }

    async get(endpoint, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const url = queryString ? `${endpoint}?${queryString}` : endpoint;
        
        return this.request(url, {
            method: 'GET'
        });
    }

    async post(endpoint, data = {}) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }

    async put(endpoint, data = {}) {
        return this.request(endpoint, {
            method: 'PUT',
            body: JSON.stringify(data)
        });
    }

    async delete(endpoint, data = {}) {
        return this.request(endpoint, {
            method: 'DELETE',
            body: JSON.stringify(data)
        });
    }

    // Auth methods
    async login(email, password) {
        return this.post('/auth.php', {
            action: 'login',
            email: email,
            password: password
        });
    }

    async register(name, email, password, role, department = 'General') {
        return this.post('/auth.php', {
            action: 'register',
            name: name,
            email: email,
            password: password,
            role: role,
            department: department
        });
    }

    async logout() {
        return this.post('/logout.php');
    }

    // Complaint methods
    async submitComplaint(title, description, category, priority = 'Medium', isAnonymous = false) {
        return this.post('/complaints.php', {
            title: title,
            description: description,
            category: category,
            priority: priority,
            isAnonymous: isAnonymous
        });
    }

    async getComplaints(page = 1, category = 'All', priority = 'All', sort = 'newest') {
        return this.get('/complaints.php', {
            page: page,
            category: category,
            priority: priority,
            sort: sort
        });
    }

    async getMyComplaints(page = 1) {
        return this.get('/my-complaints.php', {
            page: page
        });
    }

    async upvoteComplaint(complaintId) {
        return this.post('/upvote.php', {
            complaintId: complaintId
        });
    }

    // Dashboard methods
    async getDashboard() {
        return this.get('/dashboard.php');
    }

    // Profile methods
    async getProfile() {
        return this.get('/profile.php');
    }

    async updateProfile(name, department) {
        return this.put('/profile.php', {
            name: name,
            department: department
        });
    }

    // Admin methods
    async getAdminOverview() {
        return this.get('/admin/overview.php');
    }

    async getAdminComplaints(page = 1, status = 'All', category = '') {
        return this.get('/admin/complaints.php', {
            page: page,
            status: status,
            category: category
        });
    }

    async updateComplaintStatus(complaintId, status, note = '') {
        return this.put('/admin/complaints.php', {
            complaintId: complaintId,
            status: status,
            note: note
        });
    }

    async getUsers(page = 1, role = 'All') {
        return this.get('/admin/users.php', {
            page: page,
            role: role
        });
    }

    async createUser(name, email, password, role, department = 'General') {
        return this.post('/admin/users.php', {
            name: name,
            email: email,
            password: password,
            role: role,
            department: department
        });
    }

    async deleteUser(userId) {
        return this.delete('/admin/users.php', {
            userId: userId
        });
    }

    async getDepartments() {
        return this.get('/admin/departments.php');
    }

    async createDepartment(name, description = '') {
        return this.post('/admin/departments.php', {
            name: name,
            description: description
        });
    }

    async updateDepartment(id, name, description) {
        return this.put('/admin/departments.php', {
            id: id,
            name: name,
            description: description
        });
    }

    async deleteDepartment(id) {
        return this.delete('/admin/departments.php', {
            id: id
        });
    }

    async getSettings() {
        return this.get('/admin/settings.php');
    }

    async updateSettings(settings) {
        return this.put('/admin/settings.php', {
            settings: settings
        });
    }
}

// Create global instance
const api = new APIClient();
