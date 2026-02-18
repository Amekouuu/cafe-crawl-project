function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("active");
}

function toggleMenu() {
    var menu = document.getElementById("mobile-menu");
    menu.classList.toggle("active");
}

// Function to open the modal with the clicked image
function openModal(imageSrc) {
    var modal = document.getElementById("image-modal");
    var modalImg = document.getElementById("modal-image");
    modal.style.display = "block";
    modalImg.src = imageSrc;
}

// Function to close the modal
function closeModal() {
    var modal = document.getElementById("image-modal");
    modal.style.display = "none";
}


// EDITING
function editUser(id, username) {
    let newUsername = prompt("Enter new username:", username);
    if (newUsername) {
        fetch('manage_data.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=edit_user&id=${id}&username=${encodeURIComponent(newUsername)}`
        }).then(res => res.text()).then(alert).then(() => location.reload());
    }
}

function deleteUser(id) {
    if (confirm("Are you sure?")) {
        fetch('manage_data.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=delete_user&id=${id}`
        }).then(res => res.text()).then(alert).then(() => location.reload());
    }
}

function editReview(id, review_text) {
    let newReview = prompt("Edit review:", review_text);
    if (newReview) {
        fetch('manage_data.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=edit_review&id=${id}&review_text=${encodeURIComponent(newReview)}`
        }).then(res => res.text()).then(alert).then(() => location.reload());
    }
}

function deleteReview(id) {
    if (confirm("Are you sure?")) {
        fetch('manage_data.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=delete_review&id=${id}`
        }).then(res => res.text()).then(alert).then(() => location.reload());
    }
}

function removeFavorite(id) {
    if (confirm("Are you sure?")) {
        fetch('manage_data.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=remove_favorite&id=${id}`
        }).then(res => res.text()).then(alert).then(() => location.reload());
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const bookmarkBtn = document.querySelector('.bookmark-btn');
    
    if (bookmarkBtn) {
        const cafeName = bookmarkBtn.getAttribute('data-cafe-name'); // Get the name of the cafe from the button

        // Check if the userId is available (it's embedded in the HTML via PHP)
        if (userId !== null) {
            console.log("User ID available:", userId);  // Debugging output
            bookmarkBtn.addEventListener('click', function () {
                // Send AJAX request to bookmark.php
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'bookmark.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            console.log("Response from server:", response);  // Debugging output

                            if (response.status === 'added') {
                                bookmarkBtn.textContent = "★ Added to Favorites";
                                bookmarkBtn.style.backgroundColor = "#FFD700";  // Gold
                            } else if (response.status === 'removed') {
                                bookmarkBtn.textContent = "☆ Add to Favorites";
                                bookmarkBtn.style.backgroundColor = "#f44336";  // Red
                            }
                        } catch (e) {
                            console.error("Error parsing response:", e);
                        }
                    }
                };
                xhr.send(`user_id=${userId}&cafe_name=${cafeName}`);
            });
        } else {
            console.log("User is not logged in.");
        }

        // Check if the cafe has been bookmarked using localStorage
        if (localStorage.getItem(cafeName) === 'Added to Favorites') {
            bookmarkBtn.textContent = '★ Added to Favorites'; // Set to Bookmarked!
            bookmarkBtn.classList.add('bookmarked'); // Optional: add a different class for styling
        }

        // Event listener for the bookmark button
        bookmarkBtn.addEventListener('click', function() {
            if (bookmarkBtn.textContent === '☆ Add to Favorites') {
                // Mark as bookmarked
                localStorage.setItem(cafeName, 'Added to Favorites');
                bookmarkBtn.textContent = '★ Added to Favorites';
                bookmarkBtn.classList.add('Added to Favorites');
            } else {
                // Unmark the bookmark
                localStorage.removeItem(cafeName);
                bookmarkBtn.textContent = '☆ Add to Favorites';
                bookmarkBtn.classList.remove('bookmarked');
            }
        });
    }
});

function removeFavorite(cafeName) {
    fetch("remove_favorite.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `cafe_name=${encodeURIComponent(cafeName)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "removed") {
            document.getElementById(`favorite-${cafeName}`).remove();
            alert("✅ Bookmark removed successfully!");
        } else {
            alert("❌ " + data.error);
        }
    })
    .catch(error => console.error("Error removing favorite:", error));
}
function deleteReview(reviewId) {
    if (confirm("Are you sure you want to delete this review?")) {
        fetch("member-dashboard.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "delete_review=" + encodeURIComponent(reviewId)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                document.getElementById("review-" + reviewId).remove();
                alert("✅ Review deleted successfully!");
            } else {
                alert("❌ " + data.message);
            }
        })
        .catch(error => console.error("Error deleting review:", error));
    }
}