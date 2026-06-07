<?php
include 'db.php';

$error_msg = '';
$success_msg = '';

if(isset($_POST['register'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password){
        $error_msg = "Passwords do not match!";
    } 
    else if(strlen($password) < 6){
        $error_msg = "Password must be at least 6 characters!";
    } 
    else {

        $check_sql = "SELECT * FROM users WHERE email='$email' OR username='$username'";
        $check_result = mysqli_query($conn, $check_sql);

        if(mysqli_num_rows($check_result) > 0){
            $error_msg = "Email or Username already exists!";
        } 
        else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(username, email, password) 
                    VALUES('$username', '$email', '$hashed_password')";

            if(mysqli_query($conn, $sql)){
                $success_msg = "Registration Successful! You can now login.";
            } 
            else {
                $error_msg = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .strength-badge{
            display:block;
            margin-top:5px;
            margin-bottom:10px;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="form-container">

<h2>Create Account</h2>

<?php if($error_msg): ?>
    <div class="error-message"><?php echo $error_msg; ?></div>
<?php endif; ?>

<?php if($success_msg): ?>
    <div class="success-message"><?php echo $success_msg; ?></div>
    <p><a href="login.php">Click here to login</a></p>

<?php else: ?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" id="password" name="password" placeholder="Password (min 6 characters)" required>

<div id="strengthBadge" class="strength-badge">
    Password Strength
</div>

<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit" name="register">
    Register
</button>

</form>

<p>Already have an account? <a href="login.php">Login here</a></p>

<?php endif; ?>

</div>

<script>
const passwordInput = document.getElementById("password");
const strengthBadge = document.getElementById("strengthBadge");

passwordInput.addEventListener("keyup", function(){

    let password = passwordInput.value;
    let strength = 0;

    if(password.length >= 8) strength++;
    if(/[A-Z]/.test(password)) strength++;
    if(/[a-z]/.test(password)) strength++;
    if(/[0-9]/.test(password)) strength++;
    if(/[^A-Za-z0-9]/.test(password)) strength++;

    if(password.length === 0){
        strengthBadge.innerHTML = "Password Strength";
        strengthBadge.style.color = "black";
    }
    else if(strength <= 2){
        strengthBadge.innerHTML = "Weak Password";
        strengthBadge.style.color = "red";
    }
    else if(strength <= 4){
        strengthBadge.innerHTML = "Medium Password";
        strengthBadge.style.color = "orange";
    }
    else{
        strengthBadge.innerHTML = "Strong Password";
        strengthBadge.style.color = "green";
    }
});
</script>

<script src="js/script.js"></script>

</body>
</html>