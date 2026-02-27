// Track Complaints JavaScript

document.addEventListener('DOMContentLoaded', async () => {
    const user = protectPage();
    if (!user) return;

    // Set user name in nav
    document.getElementById('user-name-display').textContent = user.name;

    const tbody = document.getElementById('complaints-tbody');

    try {
        const result = await api.getMyComplaints(1);

        if (!result.success) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Error loading complaints</td></tr>';
            return;
        }

        const complaints = result.data.complaints;

        if (complaints.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">No complaints filed yet.</td></tr>';
            return;
        }

        tbody.innerHTML = '';
        complaints.forEach(c => {
            const tr = document.createElement('tr');
            const statusClass = c.status.toLowerCase().replace(/\s+/g, '-');
            tr.innerHTML = `
                <td>#${c.id}</td>
                <td><strong>${c.title}</strong></td>
                <td>${c.category}</td>
                <td><span class="priority-${c.priority.toLowerCase()}">${c.priority}</span></td>
                <td>${formatDate(c.date)}</td>
                <td><span class="badge badge-status-${statusClass}">${c.status}</span></td>
                <td><button class="btn btn-secondary btn-sm" onclick="viewDetails('${c.id}')">View</button></td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">Error: ' + error.message + '</td></tr>';
    }
});

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function viewDetails(id) {
    alert('Viewing details for complaint #' + id + '. (Detailed view coming soon)');
}
