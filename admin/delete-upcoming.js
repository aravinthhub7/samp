document.addEventListener('DOMContentLoaded', () => {
    const eventList = document.getElementById('upcoming-events-list');
    if (!eventList) return;

    // Popup element
    const popup = document.createElement('div');
    popup.id = "popup-message";
    document.body.appendChild(popup);

    const showPopup = (message, success = true) => {
        popup.textContent = message;
        popup.style.display = "block";
        popup.style.position = "fixed";
        popup.style.top = "20px";
        popup.style.right = "20px";
        popup.style.padding = "10px 15px";
        popup.style.color = "#fff";
        popup.style.backgroundColor = success ? "#4caf50" : "#f44336";
        popup.style.borderRadius = "5px";
        popup.style.zIndex = "1000";
        popup.style.opacity = "1";

        setTimeout(() => {
            popup.style.opacity = "0";
            setTimeout(() => popup.style.display = "none", 500);
        }, 2000);
    };

    // Event delegation for delete buttons
    eventList.addEventListener('click', (e) => {
        const button = e.target.closest('.delete-upcoming-btn');
        if (!button) return;

        const listItem = button.closest('.list-item');
        if (!listItem) return;

        const id = button.dataset.id;
        if (!id) {
            showPopup("❌ ID not found!", false);
            return;
        }

        if (!confirm("Are you sure you want to delete this event?")) return;

        fetch(`delete-upcoming.php?id=${id}`)
            .then(res => res.text())
            .then(response => {
                response = response.trim();

                if (response === "deleted") {
                    listItem.remove();
                    showPopup(`✅ Previous Event deleted successfully!`);
                } else {
                    showPopup("❌ Failed to delete record!", false);
                }
            })
            .catch(() => showPopup("⚠️ Server error!", false));
    });
});
