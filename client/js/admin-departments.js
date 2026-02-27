// Admin Departments JS

document.addEventListener('DOMContentLoaded', async () => {
    const user = protectAdminPage();
    if (!user) return;

    document.getElementById('user-name-display').textContent = user.name;

    try {
        const result = await api.getDepartments();
        
        if (!result.success) {
            console.error(result.message);
            return;
        }

        const depts = result.data;
        const tbody = document.getElementById('departments-tbody');

        if (depts.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4">No departments</td></tr>';
            return;
        }

        tbody.innerHTML = '';
        depts.forEach(d => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${d.name}</td>
                <td>${d.description || ''}</td>
                <td>${new Date(d.createdAt).toLocaleDateString()}</td>
                <td><button class="btn btn-danger btn-sm" onclick="deleteDept('${d.id}')">Delete</button></td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error:', error);
    }
});

function deleteDept(id) {
    if (confirm('Are you sure?')) {
        api.deleteDepartment(id).then(result => {
            if (result.success) {
                location.reload();
            }
        });
    }
}
