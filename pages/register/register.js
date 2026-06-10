// Register Client Side Validation and Password Strength Check
document.addEventListener("DOMContentLoaded", function () {
    const passwordInput = document.getElementById("password");
    const confirmInput = document.getElementById("confirm_password");
    const strengthFill = document.getElementById("strengthFill");
    const strengthText = document.getElementById("strengthText");
    const registerForm = document.getElementById("registerForm");

    if (passwordInput) {
        passwordInput.addEventListener("input", function () {
            checkPasswordStrength(this.value);
        });
    }

    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            const username = document.getElementById("username").value.trim();
            const email = document.getElementById("email").value.trim();
            const password = passwordInput.value;
            const confirmPassword = confirmInput.value;
            const errorDiv = document.getElementById("client-error");

            if (errorDiv) {
                errorDiv.style.display = "none";
                errorDiv.textContent = "";
            }

            if (username === "" || email === "" || password === "" || confirmPassword === "") {
                e.preventDefault();
                showError("All fields are required.");
                return;
            }

            if (password !== confirmPassword) {
                e.preventDefault();
                showError("Passwords do not match.");
                return;
            }

            if (password.length < 6) {
                e.preventDefault();
                showError("Password must be at least 6 characters.");
                return;
            }
        });
    }

    function checkPasswordStrength(password) {
        if (!strengthFill || !strengthText) return;

        let strength = 0;
        if (password.length === 0) {
            strengthFill.style.width = "0%";
            strengthFill.style.backgroundColor = "#cbd5e1";
            strengthText.textContent = "Enter password";
            return;
        }

        // Checks
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        if (password.length < 6) {
            strengthFill.style.width = "15%";
            strengthFill.style.backgroundColor = "#ef4444"; // Red
            strengthText.textContent = "Too short";
        } else if (strength <= 2) {
            strengthFill.style.width = "40%";
            strengthFill.style.backgroundColor = "#f97316"; // Orange
            strengthText.textContent = "Weak";
        } else if (strength <= 4) {
            strengthFill.style.width = "75%";
            strengthFill.style.backgroundColor = "#eab308"; // Yellow
            strengthText.textContent = "Medium";
        } else {
            strengthFill.style.width = "100%";
            strengthFill.style.backgroundColor = "#22c55e"; // Green
            strengthText.textContent = "Strong";
        }
    }

    function showError(message) {
        const errorDiv = document.getElementById("client-error");
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.style.display = "block";
        }
    }
});
