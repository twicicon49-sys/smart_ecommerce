// Login form validation
const form = document.getElementById("loginForm");

if(form){

form.addEventListener("submit", function(e){

    e.preventDefault();

    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let error = document.getElementById("error");

    if(email === "" || password === ""){
        error.innerHTML = "All fields are required";
        return;
    }

    if(password.length < 2){
        error.innerHTML = "Password must be at least 2 characters";
        return;
    }

    error.innerHTML = "Validation successful";

});

}

// Password strength checker for registration
const passwordInput = document.getElementById("password");
const strengthIndicator = document.querySelector(".password-strength");

if(passwordInput){
    passwordInput.addEventListener("input", function(){
        checkPasswordStrength(this.value);
    });
}

function checkPasswordStrength(password){
    const strengthBadge = document.getElementById("strengthBadge");
    let strength = 0;
    let text = "Weak Password";
    let className = "strength-weak";

    if(password.length === 0){
        strengthBadge.classList.remove("strength-weak", "strength-fair", "strength-good", "strength-strong");
        strengthBadge.textContent = "—";
        return;
    }

    // Check length
    if(password.length >= 8) strength++;
    if(password.length >= 12) strength++;

    // Check for lowercase letters
    if(/[a-z]/.test(password)) strength++;

    // Check for uppercase letters
    if(/[A-Z]/.test(password)) strength++;

    // Check for numbers
    if(/[0-9]/.test(password)) strength++;

    // Check for special characters
    if(/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) strength++;

    // Determine strength level
    if(strength <= 1){
        text = "Weak Password";
        className = "strength-weak";
    } else if(strength <= 2){
        text = "Fair Password";
        className = "strength-fair";
    } else if(strength <= 4){
        text = "Good Password";
        className = "strength-good";
    } else {
        text = "Strong Password";
        className = "strength-strong";
    }

    strengthBadge.classList.remove("strength-weak", "strength-fair", "strength-good", "strength-strong");
    strengthBadge.classList.add(className);
    strengthBadge.textContent = text;
}