<?php
require_once 'connect.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $role = $_POST['role']; // 'member' or 'librarian'
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    
    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($role)) {
        $error = "All fields are required!";
    } else {
        if ($role == 'member') {
            // Register as Member
            $address = $_POST['address'];
            $city = $_POST['city'];
            $postal_code = $_POST['postal_code'];
            $membership_expiry = date("Y-m-d", strtotime("+1 year"));
            
            $sql = "INSERT INTO members (first_name, last_name, email, phone, address, city, postal_code, password, status, membership_expiry) 
                    VALUES ('$first_name', '$last_name', '$email', '$phone', '$address', '$city', '$postal_code', '$password', 'active', '$membership_expiry')";
            
            if (mysqli_query($conn, $sql)) {
                $success = "Member registered successfully! You can now login.";
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
            
        } elseif ($role == 'librarian') {
            // Register as Librarian
            $username = $_POST['username'];
            
            if (empty($username)) {
                $error = "Username is required for librarians!";
            } else {
                $sql = "INSERT INTO librarians (first_name, last_name, email, phone, username, password, role, status) 
                        VALUES ('$first_name', '$last_name', '$email', '$phone', '$username', '$password', 'librarian', 'active')";
                
                if (mysqli_query($conn, $sql)) {
                    $success = "Librarian registered successfully! You can now login.";
                } else {
                    $error = "Error: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Library Management System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .register-container {
            max-width: 600px;
            margin: 80px auto;
            padding: 20px;
        }
        
        .register-card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header h2 {
            color: #2563eb;
            margin-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #374151;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2563eb;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
        }
        
        .alert-success {
            background: #efe;
            color: #060;
            border: 1px solid #cfc;
        }
        
        .btn-register {
            width: 100%;
            background: #2563eb;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
        }
        
        .btn-register:hover {
            background: #1e40af;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .login-link a {
            color: #2563eb;
            text-decoration: none;
        }
        
        .hidden {
            display: none;
        }
        
        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .role-option {
            padding: 20px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .role-option:hover {
            border-color: #2563eb;
            background: #f0f7ff;
        }
        
        .role-option.active {
            border-color: #2563eb;
            background: #2563eb;
            color: white;
        }
        
        .role-option input[type="radio"] {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 1z"></path>
                </svg>
                <span class="logo-text">LibraryMS</span>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="books.php">Books</a></li>
            </ul>
            <div class="nav-buttons">
                <a href="login.php" class="btn btn-outline">Login</a>
            </div>
        </div>
    </nav>

    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h2>Create Account</h2>
                <p>Choose your account type and fill in your details</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <br><a href="login.php">Click here to login</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="registerForm">
                <!-- Role Selection -->
                <div class="role-selector">
                    <label class="role-option" id="memberOption">
                        <input type="radio" name="role" value="member" required>
                        <div>
                            <h3>📚 Member</h3>
                            <p>Borrow and read books</p>
                        </div>
                    </label>
                    
                    <label class="role-option" id="librarianOption">
                        <input type="radio" name="role" value="librarian" required>
                        <div>
                            <h3>👨‍💼 Librarian</h3>
                            <p>Manage library system</p>
                        </div>
                    </label>
                </div>
                
                <!-- Common Fields -->
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" required>
                </div>
                
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" required>
                </div>
                
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone">
                </div>
                
                <!-- Librarian Only Field -->
                <div class="form-group hidden" id="usernameField">
                    <label>Username *</label>
                    <input type="text" name="username">
                </div>
                
                <!-- Member Only Fields -->
                <div id="memberFields" class="hidden">
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" rows="2"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city">
                    </div>
                    
                    <div class="form-group">
                        <label>Postal Code</label>
                        <input type="text" name="postal_code">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-register">Register</button>
            </form>
            
            <div class="login-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>
    
    <script>
        // Handle role selection
        const memberOption = document.getElementById('memberOption');
        const librarianOption = document.getElementById('librarianOption');
        const memberFields = document.getElementById('memberFields');
        const usernameField = document.getElementById('usernameField');
        
        memberOption.addEventListener('click', function() {
            memberOption.classList.add('active');
            librarianOption.classList.remove('active');
            memberFields.classList.remove('hidden');
            usernameField.classList.add('hidden');
        });
        
        librarianOption.addEventListener('click', function() {
            librarianOption.classList.add('active');
            memberOption.classList.remove('active');
            memberFields.classList.add('hidden');
            usernameField.classList.remove('hidden');
        });
    </script>
</body>
</html>