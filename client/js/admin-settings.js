// Admin Settings JS

document.addEventListener('DOMContentLoaded', async () => {
    const user = protectAdminPage();
    if (!user) return;

    document.getElementById('user-name-display').textContent = user.name;

    // Load settings
    try {
        const result = await api.getSettings();
        
        if (result.success && result.data) {
            // Display current settings
            console.log('Settings loaded:', result.data);
        }
    } catch (error) {
        console.error('Error:', error);
    }
});

async function saveSettings() {
    const settings = {
        systemName: document.getElementById('system-name')?.value || 'CampusVoice',
        maxUploadSize: document.getElementById('max-upload')?.value || 5242880
    };

    try {
        const result = await api.updateSettings(settings);
        if (result.success) {
            alert('Settings saved!');
        }
    } catch (error) {
        alert('Error saving settings: ' + error.message);
    }
}
