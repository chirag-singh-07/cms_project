// Admin Panel JavaScript

document.addEventListener('DOMContentLoaded', async () => {
    const user = protectAdminPage();
    if (!user) return;

    // Set user name in nav
    document.getElementById('user-name-display').textContent = user.name;

    try {
        const result = await api.getAdminOverview();

        if (!result.success) {
            console.error('Failed to load admin overview:', result.message);
            return;
        }

        const stats = result.data.stats;
        const recentComplaints = result.data.recentComplaints;

        // Update Stats
        document.getElementById('admin-stat-total').textContent = stats.totalComplaints;
        document.getElementById('admin-stat-pending').textContent = stats.submitted + stats.inReview;
        document.getElementById('admin-stat-resolved').textContent = stats.resolved;

        // Render Table (Recent complaints)
        const tbody = document.getElementById('admin-complaints-tbody');
        
        if (recentComplaints.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">No complaints found</td></tr>';
            return;
        }

        tbody.innerHTML = '';
        recentComplaints.slice(0, 5).forEach(c => {
            const tr = document.createElement('tr');
            const statusClass = c.status.toLowerCase().replace(/\s+/g, '-');
            const userDisplay = c.userName === 'Anonymous' ? 
                `<div style="font-weight: 600; color: #666;">${c.userName}</div>` : 
                `<div style="font-weight: 600;">${c.userName}</div>`;
            
            tr.innerHTML = `
                <td>
                    ${userDisplay}
                    <div style="font-size: 0.75rem; color: var(--text-muted);">${c.userEmail || 'N/A'}</div>
                </td>
                <td>
                    <div style="font-weight: 500;">${c.title}</div>
                    <div style="font-size: 0.8rem; color: #777;">#${c.id}</div>
                </td>
                <td>${c.category}</td>
                <td><strong>${c.upvotes || 0}</strong></td>
                <td><span class="badge badge-status-${statusClass}">${c.status}</span></td>
                <td>
                    <button class="btn btn-secondary btn-sm" onclick="manageComplaint('${c.id}')">View</button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error loading admin overview:', error);
    }
});

let currentComplaintId = null;

async function manageComplaint(id) {
    try {
        const result = await api.getAdminComplaints(1, 'All', '');
        
        if (!result.success) {
            alert('Error loading complaint details');
            return;
        }

        const complaint = result.data.complaints.find(c => c.id == id);
        if (!complaint) return;

        currentComplaintId = id;
        document.getElementById('detail-id').textContent = '#' + id;
        document.getElementById('detail-user').textContent = complaint.userName + ' (' + complaint.userEmail + ')';
        document.getElementById('detail-title').textContent = complaint.title;
        document.getElementById('detail-category').textContent = complaint.category;
        document.getElementById('detail-priority').innerHTML = `<span class="priority-${complaint.priority.toLowerCase()}">${complaint.priority}</span>`;
        document.getElementById('detail-description').textContent = complaint.description;
        const statusClass = complaint.status.toLowerCase().replace(/\s+/g, '-');
        document.getElementById('detail-status').innerHTML = `<span class="badge badge-status-${statusClass}">${complaint.status}</span>`;
        document.getElementById('update-status-select').value = complaint.status;

        document.getElementById('complaint-modal').style.display = 'block';
    } catch (error) {
        alert('Error: ' + error.message);
    }
}

function closeModal() {
    document.getElementById('complaint-modal').style.display = 'none';
}

async function updateStatus() {
    if (!currentComplaintId) return;

    const newStatus = document.getElementById('update-status-select').value;
    
    try {
        const result = await api.updateComplaintStatus(currentComplaintId, newStatus, 'Status updated by Admin.');
        
        if (result.success) {
            alert('Status updated successfully!');
            location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        alert('Error: ' + error.message);
    }
}

window.onclick = function (event) {
    const modal = document.getElementById('complaint-modal');
    if (event.target == modal) {
        closeModal();
    }
}
