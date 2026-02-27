document.addEventListener('DOMContentLoaded', () => {
    const API_BASE = '../api';
    const feedElement = document.getElementById('complaintFeed');
    const totalCount = document.getElementById('totalComplaints');
    const resolvedCount = document.getElementById('resolvedComplaints');

    let currentFilter = 'All';
    let currentPriority = 'All';
    let currentSort = 'newest';
    let currentPage = 1;

    async function renderFeed() {
        feedElement.innerHTML = '<div class="card p-4 text-center">Loading...</div>';

        const token = localStorage.getItem('cms_token');
        const headers = {
            'Content-Type': 'application/json'
        };
        
        if (token) {
            headers['Authorization'] = 'Bearer ' + token;
        }

        const params = new URLSearchParams({
            page: currentPage,
            category: currentFilter,
            priority: currentPriority,
            sort: currentSort
        });

        try {
            const response = await fetch(`${API_BASE}/complaints.php?${params}`, {
                headers: headers
            });

            const result = await response.json();

            if (!result.success) {
                feedElement.innerHTML = '<div class="card p-4 text-center">Error loading complaints</div>';
                return;
            }

            const complaints = result.data.complaints;

            feedElement.innerHTML = '';

            if (complaints.length === 0) {
                feedElement.innerHTML = '<div class="card p-4 text-center">No complaints found in this category.</div>';
                return;
            }

            complaints.forEach(complaint => {
                const card = document.createElement('div');
                card.className = 'complaint-card';

                const displayName = complaint.isAnonymous ? 'Anonymous User' : complaint.userName;
                const upvotes = complaint.upvotes || 0;

                card.innerHTML = `
                    <div class="upvote-section">
                        <button class="upvote-btn ${complaint.hasUpvoted ? 'active' : ''}" onclick="handleUpvote('${complaint.id}')">▲</button>
                        <span class="upvote-count">${upvotes}</span>
                    </div>
                    <div class="card-content">
                        <div class="card-meta">
                            Posted by <strong>${displayName}</strong> in <span>${complaint.category}</span> • ${formatDate(complaint.date)}
                        </div>
                        <h3 class="card-title">${complaint.title}</h3>
                        <p class="card-body">${complaint.description}</p>
                        <div class="card-footer">
                            <span class="badge badge-status-${complaint.status.replace(/\s+/g, '-').toLowerCase()}">${complaint.status}</span>
                            <span class="badge" style="background: #eee;">${complaint.priority} Priority</span>
                        </div>
                    </div>
                `;
                feedElement.appendChild(card);
            });

            // Update Stats
            totalCount.textContent = result.data.total;
            resolvedCount.textContent = result.data.complaints.filter(c => c.status === 'Resolved').length;
        } catch (error) {
            feedElement.innerHTML = '<div class="card p-4 text-center">Error: ' + error.message + '</div>';
        }
    }

    window.handleUpvote = async (complaintId) => {
        const token = localStorage.getItem('cms_token');
        if (!token) {
            alert('Please login to upvote!');
            window.location.href = 'auth.html';
            return;
        }

        try {
            const response = await fetch(`${API_BASE}/upvote.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({
                    complaintId: complaintId
                })
            });

            const result = await response.json();

            if (result.success) {
                renderFeed();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            alert('Error: ' + error.message);
        }
    };

    function formatDate(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    // Event Listeners
    document.querySelectorAll('.cat-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelector('.cat-btn.active').classList.remove('active');
            btn.classList.add('active');
            currentFilter = btn.dataset.category;
            currentPage = 1;
            renderFeed();
        });
    });

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelector('.filter-btn.active').classList.remove('active');
            btn.classList.add('active');
            currentSort = btn.dataset.sort;
            currentPage = 1;
            renderFeed();
        });
    });

    document.querySelectorAll('.priority-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelector('.priority-btn.active').classList.remove('active');
            btn.classList.add('active');
            currentPriority = btn.dataset.priority;
            currentPage = 1;
            renderFeed();
        });
    });

    renderFeed();

    window.logout = async () => {
        const token = localStorage.getItem('cms_token');
        if (token) {
            try {
                await fetch(`${API_BASE}/logout.php`, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    }
                });
            } catch (error) {
                console.error('Logout error:', error);
            }
        }
        localStorage.removeItem('cms_currentUser');
        localStorage.removeItem('cms_token');
        window.location.href = 'index.html';
    };
});
