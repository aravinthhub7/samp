document.addEventListener('DOMContentLoaded', () => {
    const deleteButtons = document.querySelectorAll('.delete-btn');

    // Create popup element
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
        popup.style.boxShadow = "0 2px 6px rgba(0,0,0,0.2)";
        popup.style.transition = "opacity 0.5s ease";
        popup.style.opacity = "1";

        setTimeout(() => {
            popup.style.opacity = "0";
            setTimeout(() => popup.style.display = "none", 500);
        }, 2000);
    };

    deleteButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const listItem = button.closest('.list-item');
            const id = button.dataset.id;

            if (!id) {
                showPopup("❌ ID not found!", false);
                return;
            }

            if (confirm("Are you sure you want to delete this report?")) {
                fetch(`delete.php?id=${id}`)
                    .then(res => res.text())
                    .then(response => {
                        response = response.trim();

                        switch(response) {
                            case "deleted":
                                // Remove item from DOM
                                listItem.style.transition = "opacity 0.3s ease";
                                listItem.style.opacity = "0";
                                setTimeout(() => listItem.remove(), 300);
                                showPopup("✅ Annual Report Deleted successfully!");
                                break;
                            case "file_error":
                                showPopup("⚠️ File deletion failed!", false);
                                break;
                            case "error":
                                showPopup("❌ Failed to delete record!", false);
                                break;
                            default:
                                showPopup("⚠️ Unknown server response!", false);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        showPopup("⚠️ Server error!", false);
                    });
            }
        });
    });
});
