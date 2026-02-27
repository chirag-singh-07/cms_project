// Dashboard JavaScript

document.addEventListener('DOMContentLoaded', async () => {
    const user = protectPage();
    if (!user) return;

    // Set profile data
    document.getElementById('user-name-display').textContent = user.name;
    document.getElementById('display-name').textContent = user.name.split(' ')[0];

    // Load dashboard data from API
    try {
        const result = await api.getDashboard();
        
        if (!result.success) {
            console.error('Failed to load dashboard:', result.message);
            return;
        }

        const stats = result.data.stats;
        const recentComplaints = result.data.recentComplaints;

        // Update stats
        document.getElementById('stat-total').textContent = stats.total;
        document.getElementById('stat-pending').textContent = stats.submitted + stats.inReview;
        document.getElementById('stat-resolved').textContent = stats.resolved;

        // Render recent complaints
        const listContainer = document.getElementById('recent-complaints-list');
        if (recentComplaints.length > 0) {
            listContainer.innerHTML = '';
            recentComplaints.forEach(c => {
                const card = document.createElement('div');
                card.className = 'complaint-card';
                const statusClass = c.status.toLowerCase().replace(/\s+/g, '-');
                card.innerHTML = `
                    <div class="complaint-info">
                        <h4>${c.title}</h4>
                        <div class="complaint-meta">
                            <span>ID: #${c.id}</span>
                            <span>Category: ${c.priority}</span>
                            <span>Date: ${formatDate(c.date)}</span>
                        </div>
                    </div>
                    <div class="complaint-status">
                        <span class="badge badge-status-${statusClass}">${c.status}</span>
                    </div>
                `;
                listContainer.appendChild(card);
            });
        } else {
            listContainer.innerHTML = '<div class="text-center p-4">No complaints filed yet.</div>';
        }
    } catch (error) {
        console.error('Error loading dashboard:', error);
    }
});

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}
