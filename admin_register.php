<?php
session_start();
include 'db.php';

// Function to validate password strength
function validatePasswordStrength($password) {
    $errors = [];
    
    // Check length
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }
    
    // Check for uppercase
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter.";
    }
    
    // Check for lowercase
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least one lowercase letter.";
    }
    
    // Check for numbers
    if (!preg_match('/\d/', $password)) {
        $errors[] = "Password must contain at least one number.";
    }
    
    // Check for special characters
    if (!preg_match('/[!@#$%^&*()\-_=+{};:,<.>]/', $password)) {
        $errors[] = "Password must contain at least one special character.";
    }
    
    return [
        'isValid' => empty($errors),
        'errors' => $errors
    ];
}

// The secret numeric code required for admin registration
$admin_code = "123456"; // Change this to your desired secret code

$error_message = "";
$success_message = "";
$password_errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the entered code matches the required admin code
    if ($_POST['admin_code'] == $admin_code) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        $full_name = $_POST['full_name'];
        
        // Validate inputs
        if (empty($username) || empty($password) || empty($email) || empty($full_name)) {
            $error_message = "All fields are required";
        } else {
            // Validate password strength
            $passwordValidation = validatePasswordStrength($password);
            if (!$passwordValidation['isValid']) {
                $error_message = "Password is not strong enough!";
                $password_errors = $passwordValidation['errors'];
            } else {
                // Check if username already exists
                $check = $conn->prepare("SELECT * FROM admin_users WHERE username = ?");
                $check->bind_param("s", $username);
                $check->execute();
                $result = $check->get_result();
                
                if ($result->num_rows > 0) {
                    $error_message = "Username already exists!";
                } else {
                    // Hash the password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Insert new admin
                    $stmt = $conn->prepare("INSERT INTO admin_users (username, password, email, full_name) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $username, $hashed_password, $email, $full_name);
                    
                    if ($stmt->execute()) {
                        $success_message = "Admin registration successful! <a href='admin_login.php'>Login now</a>";
                    } else {
                        $error_message = "Registration failed: " . $conn->error;
                    }
                }
            }
        }
    } else {
        $error_message = "Invalid admin code!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        .error {
            color: red;
            margin-bottom: 15px;
        }
        .success {
            color: green;
            margin-bottom: 15px;
        }
        button {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .password-requirements {
            font-size: 0.85em;
            margin: 10px 0;
            padding: 10px 15px;
            background-color: #f8f8f8;
            border-radius: 5px;
        }
        .password-requirements p {
            margin: 0 0 5px 0;
            font-weight: bold;
        }
        .password-requirements ul {
            margin: 0;
            padding-left: 20px;
        }
        .password-requirements li {
            margin: 3px 0;
            color: #555;
        }
        .password-requirements li.valid {
            color: #00cc66;
        }
        .password-strength-meter {
            height: 5px;
            margin: 10px 0;
            background: #e0e0e0;
            border-radius: 3px;
            overflow: hidden;
        }
        .password-strength-meter div {
            height: 100%;
            width: 0;
            border-radius: 3px;
            transition: width 0.3s ease-in-out, background-color 0.3s ease-in-out;
        }
        button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <h2>Admin Registration</h2>
    
    <?php if (!empty($error_message)): ?>
        <div class="error">
            <?php echo $error_message; ?>
            <?php if (!empty($password_errors)): ?>
                <ul>
                    <?php foreach($password_errors as $err): ?>
                        <li><?php echo $err; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($success_message)): ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php else: ?>
    
    <form method="POST" id="admin-register-form">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="full_name" required>
        </div>
        
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" id="password" required>
            <div class="password-requirements">
                <p>Password must contain:</p>
                <ul>
                    <li id="length">At least 8 characters</li>
                    <li id="uppercase">At least one uppercase letter</li>
                    <li id="lowercase">At least one lowercase letter</li>
                    <li id="number">At least one number</li>
                    <li id="special">At least one special character</li>
                </ul>
            </div>
            <div class="password-strength-meter">
                <div id="strength-bar"></div>
            </div>
        </div>
        
        <div class="form-group">
            <label>Admin Registration Code:</label>
            <input type="text" name="admin_code" required>
        </div>
        
        <button type="submit" id="register-button">Register</button>
    </form>
    
    <p>Already have an admin account? <a href="admin_login.php">Login here</a></p>
    <p><a href="login.html">Back to User Login</a></p>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('admin-register-form');
            const passwordInput = document.getElementById('password');
            const lengthCheck = document.getElementById('length');
            const uppercaseCheck = document.getElementById('uppercase');
            const lowercaseCheck = document.getElementById('lowercase');
            const numberCheck = document.getElementById('number');
            const specialCheck = document.getElementById('special');
            const strengthBar = document.getElementById('strength-bar');
            const registerButton = document.getElementById('register-button');
            
            // Function to validate password
            function validatePassword(password) {
                const minLength = 8;
                const hasUpperCase = /[A-Z]/.test(password);
                const hasLowerCase = /[a-z]/.test(password);
                const hasNumbers = /\d/.test(password);
                const hasSpecialChar = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
                
                // Update checklist
                lengthCheck.className = password.length >= minLength ? 'valid' : '';
                uppercaseCheck.className = hasUpperCase ? 'valid' : '';
                lowercaseCheck.className = hasLowerCase ? 'valid' : '';
                numberCheck.className = hasNumbers ? 'valid' : '';
                specialCheck.className = hasSpecialChar ? 'valid' : '';
                
                // Calculate strength
                let strength = 0;
                if (password.length >= minLength) strength++;
                if (hasUpperCase) strength++;
                if (hasLowerCase) strength++;
                if (hasNumbers) strength++;
                if (hasSpecialChar) strength++;
                
                // Update strength bar
                strengthBar.className = '';
                if (strength > 0) {
                    if (strength <= 2) {
                        strengthBar.style.width = '33%';
                        strengthBar.style.backgroundColor = '#ff6666';
                    } else if (strength <= 4) {
                        strengthBar.style.width = '66%';
                        strengthBar.style.backgroundColor = '#ffcc00';
                    } else {
                        strengthBar.style.width = '100%';
                        strengthBar.style.backgroundColor = '#00cc66';
                    }
                } else {
                    strengthBar.style.width = '0%';
                }
                
                return strength === 5; // All criteria met
            }
            
            // Check password as user types
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    validatePassword(this.value);
                });
            }
        });
    </script>
</body>
</html>