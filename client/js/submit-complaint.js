// Submit Complaint JavaScript

document.addEventListener('DOMContentLoaded', async () => {
    const user = protectPage();
    if (!user) return;

    const form = document.getElementById('complaint-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const title = document.getElementById('title').value;
        const description = document.getElementById('description').value;
        const category = document.getElementById('category').value;
        const priority = document.getElementById('priority').value;
        const isAnonymous = document.getElementById('isAnonymous').checked;

        try {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';

            const result = await api.submitComplaint(title, description, category, priority, isAnonymous);

            if (result.success) {
                alert('Complaint submitted successfully!');
                window.location.href = 'feed.html';
            } else {
                alert('Error: ' + result.message);
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit Complaint';
            }
        } catch (error) {
            alert('Error: ' + error.message);
            form.querySelector('button[type="submit"]').disabled = false;
        }
    });
});
