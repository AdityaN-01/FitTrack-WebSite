document.addEventListener("DOMContentLoaded", function () {
    const logoutBtn = document.getElementById("logoutBtn");

    if (logoutBtn) {
        logoutBtn.addEventListener("click", function () {
            let confirmLogout = confirm("Do you really want to log out?");
            if (confirmLogout) {
                // Clear session storage (if used)
                sessionStorage.clear();
                // Redirect to login page
                window.location.href = "login.html";
            }
        });
    }
});