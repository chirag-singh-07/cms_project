// Admin Complaints JS

document.addEventListener('DOMContentLoaded', async () => {
    const user = protectAdminPage();
    if (!user) return;

    document.getElementById('user-name-display').textContent = user.name;

    try {
        const result = await api.getAdminComplaints(1, 'All', '');
        
        if (!result.success) {
            console.error(result.message);
            return;
        }

        const complaints = result.data.complaints;
        const tbody = document.getElementById('complaints-tbody');

        if (complaints.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6">No complaints</td></tr>';
            return;
        }

        tbody.innerHTML = '';
        complaints.forEach(c => {
            const tr = document.createElement('tr');
            const statusClass = c.status.toLowerCase().replace(/\s+/g, '-');
            tr.innerHTML = `
                <td>${c.userName}</td>
                <td>${c.title}</td>
                <td>${c.category}</td>
                <td>${c.upvotes}</td>
                <td><span class="badge badge-status-${statusClass}">${c.status}</span></td>
                <td><button class="btn btn-secondary btn-sm" onclick="editComplaint('${c.id}')">Edit</button></td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error:', error);
    }
});

function editComplaint(id) {
    alert('Edit complaint #' + id);
}
