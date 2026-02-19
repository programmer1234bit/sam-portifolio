<?php
// Added output buffering to help prevent "Headers already sent" errors that stop redirection.
ob_start();
// =========================================================================
// AUTH.PHP: Handles Login, Registration, and Password Reset requests.
// Hybrid mode: Admin is hardcoded; Regular users come from the database.
// =========================================================================
session_start();

// ---------------------------------------------------
// 1. Configuration and Database Connection
// ---------------------------------------------------

// Include the configuration file from the 'config' folder
// NOTE: Ensure 'config/config.php' exists and has your database credentials.
require_once 'config/config.php'; 

// Establish the database connection using credentials from config.php
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    // Log the error and display a generic message to the user
    error_log("Database Connection Failed: " . $conn->connect_error);
    // Note: Since regular login works, this error is unlikely, but kept for robustness.
    die("A server error occurred. Please try again later. (Check config/config.php for credentials)");
}

// Set character set for proper data handling (important for security)
$conn->set_charset(DB_CHARSET);

// ---------------------------------------------------
// 2. Utility Functions
// ---------------------------------------------------
/**
 * Redirects the user to a specified page with a session message.
 */
function redirect($page, $message, $type = 'error') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type; // 'success' or 'error'
    
    $target_page = $page;
    if (strpos($target_page, '.') === false) {
        // Assume default extension if none is provided
        $target_page .= '.php'; 
    }
    
    header("Location: $target_page");
    exit();
}

/**
 * Sanitizes input data before use in SQL or display.
 */
function sanitize_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    // Escape string for database use (prevents SQL injection)
    return $conn->real_escape_string($data);
}

// ---------------------------------------------------
// 3. ROUTING: Determine the request type
// ---------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $action = $_POST['action_type'] ?? '';

    switch ($action) {
        case 'login':
            handle_login();
            break;
            
        case 'register':
            handle_registration();
            break;
            
        case 'reset_request':
            handle_password_reset_request();
            break;
            
        default:
            redirect("login.php", "Invalid form submission.", 'error');
            break;
    }

} 
// Handle GET requests specifically for logout
else if (isset($_GET['action_type']) && $_GET['action_type'] === 'logout') {
    handle_logout();
}
else {
    // Prevent direct access to auth.php without an action
    redirect("dashboard.php", "Access Denied.", 'error');
}

// ---------------------------------------------------
// 4. HANDLER FUNCTIONS
// ---------------------------------------------------

function handle_login() {
    global $conn;

    // CSRF Token Validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        redirect("login.php", "Invalid request. Please try again.", 'error');
    }

    // Rate limiting check (simple implementation)
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['last_attempt'] = time();
    }
    
    if ($_SESSION['login_attempts'] >= 5 && (time() - $_SESSION['last_attempt']) < 300) {
        redirect("login.php", "Too many login attempts. Please try again in 5 minutes.", 'error');
    }

    // Data collection and sanitation
    $identifier = sanitize_input($_POST['text'] ?? ''); 
    $password = $_POST['password'] ?? ''; 
    
    if (empty($identifier) || empty($password)) {
        redirect("login.php", "Username/Email and Password are required.", 'error');
    }

    // Database User Check (including admin)
    $sql = "SELECT id, username, password, role FROM users WHERE username = ? OR email = ?";
    
    if (!$conn) {
        redirect("login.php", "Database connection not established.", 'error');
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify the stored hashed password against the submitted password
        if (password_verify($password, $user['password'])) {
            // SUCCESS: Database User Login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; 
            
            $welcome_message = "Login successful! Welcome back, " . htmlspecialchars($user['username']) . ".";
            redirect("index.php", $welcome_message, 'success'); 
        } else {
            // Failure: Password incorrect
            redirect("login.php", "Invalid username/email or password.", 'error');
        }
    } else {
        // Failure: User not found in DB
        redirect("login.php", "Invalid username/email or password.", 'error');
    }
}

function handle_registration() {
    global $conn;

    // Data collection and sanitation
    $username = sanitize_input($_POST['username'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Basic Validation Checks
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        redirect("signup.php", "All fields are required.", 'error');
    }
    if ($password !== $confirm_password) {
        redirect("signup.php", "Passwords do not match.", 'error');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirect("signup.php", "Invalid email format.", 'error');
    }

    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if user already exists
    $sql_check = "SELECT id FROM users WHERE username = ? OR email = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ss", $username, $email);
    $stmt_check->execute();
    
    if ($stmt_check->get_result()->num_rows > 0) {
        redirect("signup.php", "Username or Email already registered.", 'error');
    }
    
    // Insert new user record (Role defaults to 'user' in the database)
    $sql_insert = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt_insert->execute()) {
        redirect("index.php", "Account created successfully! Welcome to Sam Tech Hub!", 'success');
    } else {
        error_log("Registration failed: " . $conn->error);
        redirect("signup.php", "Registration failed due to a server error.", 'error');
    }
}

function handle_password_reset_request() {
    global $conn;
    
    // Data collection and sanitation
    $reset_identifier = sanitize_input($_POST['reset_identifier'] ?? '');

    if (empty($reset_identifier)) {
        redirect("reset.php", "Please enter your email or username.", 'error');
    }
    
    // For this demonstration, we'll only validate that the user exists in DB.
    $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $reset_identifier, $reset_identifier);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows === 1) {
        // Token generation and email sending logic would go here.
        // SUCCESS: Use a generic message for security
        redirect("login.php", "If an account exists, a password reset link has been sent to the associated email address.", 'success');
    } else {
        // FAILURE: Use the same generic message for security
        redirect("login.php", "If an account exists, a password reset link has been sent to the associated email address.", 'success');
    }
}

function handle_logout() {
    // Clear all session data
    $_SESSION = [];
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();

    // Redirect to a safe page after logout
    redirect("dashboard.php", "You have been logged out successfully.", 'success');
}
?>