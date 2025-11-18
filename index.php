<?php
require_once 'config/database.php';
require_once 'includes/functions.php';


if (isset($_GET['logout'])) {
    
    session_destroy();
    
    header("Location: index.php");
    exit;
}


if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $_SESSION['message'] = "Please enter both username and password.";
        $_SESSION['message_type'] = "danger";
    } else {
        if (loginUser($username, $password)) {
            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['message'] = "Invalid username or password.";
            $_SESSION['message_type'] = "danger";
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['new_username']);
    $email = trim($_POST['email']);
    $password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
   
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['message'] = "Please fill in all fields.";
        $_SESSION['message_type'] = "danger";
    } elseif ($password !== $confirm_password) {
        $_SESSION['message'] = "Passwords do not match.";
        $_SESSION['message_type'] = "danger";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Please enter a valid email address.";
        $_SESSION['message_type'] = "danger";
    } else {
        if (registerUser($username, $email, $password)) {
            $_SESSION['message'] = "Registration successful! You can now log in.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Username or email already exists.";
            $_SESSION['message_type'] = "danger";
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white text-center py-3">
                <h2><i class="fas fa-wallet me-2"></i>Monefy</h2>
                <p class="mb-0">Get a grip on your expenses</p>
            </div>
            <div class="card-body p-4">
                
                <form id="login-form" action="index.php" method="post" class="<?php echo isset($_POST['register']) ? 'd-none' : ''; ?>">
                    <h3 class="text-center mb-4">Log In</h3>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username or Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="login" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Log In
                        </button>
                    </div>
                    
                    <hr>
                    
                    <p class="text-center">Don't have an account? <a href="#" id="show-register" class="text-decoration-none">Register</a></p>
                </form>
                
                
                <form id="register-form" action="index.php" method="post" class="<?php echo isset($_POST['register']) ? '' : 'd-none'; ?>">
                    <h3 class="text-center mb-4">Create an Account</h3>
                    
                    <div class="mb-3">
                        <label for="new_username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="new_username" name="new_username" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="register" class="btn btn-success">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </button>
                    </div>
                    
                    <hr>
                    
                    <p class="text-center">Already have an account? <a href="#" id="show-login" class="text-decoration-none">Log In</a></p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>