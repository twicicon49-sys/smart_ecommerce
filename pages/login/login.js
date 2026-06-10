// Login Client Side Validation
document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            const inputField = document.getElementById("identity").value.trim();
            const passwordField = document.getElementById("password").value;
            const errorDiv = document.getElementById("client-error");

            if (errorDiv) {
                errorDiv.style.display = "none";
                errorDiv.textContent = "";
            }

            if (inputField === "" || passwordField === "") {
                e.preventDefault();
                showError("Username/Email and Password are required.");
                return;
            }

            if (passwordField.length < 6) {
                e.preventDefault();
                showError("Password must be at least 6 characters.");
                return;
            }
        });
    }

    function showError(message) {
        const errorDiv = document.getElementById("client-error");
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.style.display = "block";
        }
    }
});
