setInterval(function() {
    fetch('fetch_notifications.php')
        .then(response => response.json())
        .then(data => {
            const notificationCount = document.getElementById('notification-count');
            notificationCount.textContent = data.unread_count;
        });
}, 5000); 