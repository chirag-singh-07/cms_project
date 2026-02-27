// Admin Users JS

document.addEventListener('DOMContentLoaded', async () => {
    const user = protectAdminPage();
    if (!user) return;

    document.getElementById('user-name-display').textContent = user.name;

    try {
        const result = await api.getUsers(1, 'All');
        
        if (!result.success) {
            console.error(result.message);
            return;
        }

        const users = result.data.users;
        const tbody = document.getElementById('users-tbody');

        if (users.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6">No users</td></tr>';
            return;
        }

        tbody.innerHTML = '';
        users.forEach(u => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${u.name}</td>
                <td>${u.email}</td>
                <td>${u.role}</td>
                <td>${u.department}</td>
                <td>${new Date(u.createdAt).toLocaleDateString()}</td>
                <td><button class="btn btn-danger btn-sm" onclick="deleteUser('${u.id}')">Delete</button></td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error:', error);
    }
});

function deleteUser(id) {
    if (confirm('Are you sure?')) {
        api.deleteUser(id).then(result => {
            if (result.success) {
                location.reload();
            }
        });
    }
}
