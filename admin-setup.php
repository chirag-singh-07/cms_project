<?php
/**
 * Admin Setup Form
 * This page allows creating an admin account for the CMS system
 */

require_once __DIR__ . '/api/includes/config.php';

$conn = getDatabase();
$message = '';
$messageType = ''; // 'success' or 'error'
$adminExists = false;

// Check if admin already exists
$result = $conn->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
if ($result && $result->num_rows > 0) {
    $adminExists = true;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin'])) {
    if ($adminExists) {
        $message = 'Admin account already exists. Please use the login page.';
        $messageType = 'error';
    } else {
        // Get form data
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
        $department = isset($_POST['department']) ? trim($_POST['department']) : 'General';

        // Validation
        $errors = [];

        if (empty($name)) {
            $errors[] = 'Admin name is required';
        } elseif (strlen($name) < 3) {
            $errors[] = 'Admin name must be at least 3 characters';
        }

        if (empty($email)) {
            $errors[] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format';
        }

        if (empty($password)) {
            $errors[] = 'Password is required';
        } elseif (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match';
        }

        if (count($errors) > 0) {
            $message = implode('<br>', $errors);
            $messageType = 'error';
        } else {
            // Check if email already exists
            $email_escaped = $conn->real_escape_string($email);
            $checkResult = $conn->query("SELECT id FROM users WHERE email = '$email_escaped'");

            if ($checkResult && $checkResult->num_rows > 0) {
                $message = 'Email already registered. Please use a different email.';
                $messageType = 'error';
            } else {
                // Create admin account
                $name_escaped = $conn->real_escape_string($name);
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $password_escaped = $conn->real_escape_string($hashedPassword);
                $department_escaped = $conn->real_escape_string($department);

                $insertQuery = "INSERT INTO users (name, email, password, role, department) 
                               VALUES ('$name_escaped', '$email_escaped', '$password_escaped', 'admin', '$department_escaped')";

                if ($conn->query($insertQuery)) {
                    $message = '✓ Admin account created successfully! You can now <a href="client/auth.html" style="color: #fff; text-decoration: underline;">login here</a>.';
                    $messageType = 'success';
                    $adminExists = true;
                } else {
                    $message = 'Error creating admin account: ' . $conn->error;
                    $messageType = 'error';
                }
            }
        }
    }
}

// Get departments for dropdown
$deptQuery = $conn->query("SELECT id, name FROM departments ORDER BY name ASC");
$departments = [];
if ($deptQuery) {
    while ($row = $deptQuery->fetch_assoc()) {
        $departments[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup - CampusVoice</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="client/css/variables.css">
    <link rel="stylesheet" href="client/css/styles.css">
    <style>
        .setup-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: var(--spacing-xxl) var(--spacing-md);
            background: linear-gradient(135deg, var(--primary-light) 0%, #f0e6d6 100%);
        }

        .setup-card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: var(--spacing-xl);
            max-width: 500px;
            width: 100%;
        }

        .setup-header {
            text-align: center;
            margin-bottom: var(--spacing-xl);
        }

        .setup-header h1 {
            font-size: 2rem;
            margin-bottom: var(--spacing-sm);
            color: var(--primary);
        }

        .setup-header .subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: var(--spacing-lg);
        }

        .form-group label {
            display: block;
            margin-bottom: var(--spacing-sm);
            font-weight: 600;
            color: var(--text-primary);
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e0e0e0;
            border-radius: var(--radius-md);
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 51, 153, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius-md);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: var(--spacing-md);
        }

        .submit-btn:hover {
            background: #5a3d99;
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .message {
            padding: var(--spacing-md);
            border-radius: var(--radius-md);
            margin-bottom: var(--spacing-lg);
            display: none;
        }

        .message.show {
            display: block;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .already-exists {
            padding: var(--spacing-xl);
            text-align: center;
        }

        .already-exists h2 {
            color: var(--primary);
            margin-bottom: var(--spacing-md);
        }

        .already-exists p {
            color: var(--text-muted);
            margin-bottom: var(--spacing-lg);
        }

        .button-group {
            display: flex;
            gap: var(--spacing-md);
        }

        .button-group a {
            flex: 1;
            padding: 12px;
            text-align: center;
            border-radius: var(--radius-md);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .button-group .btn-primary {
            background: var(--primary);
            color: white;
        }

        .button-group .btn-primary:hover {
            background: #5a3d99;
        }

        .button-group .btn-secondary {
            background: #f0f0f0;
            color: var(--primary);
        }

        .button-group .btn-secondary:hover {
            background: #e8e8e8;
        }

        .logo-section {
            text-align: center;
            margin-bottom: var(--spacing-xl);
            padding-bottom: var(--spacing-lg);
            border-bottom: 2px solid #f0f0f0;
        }

        .logo-section .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .logo-section .logo-accent {
            color: var(--accent);
        }

        .logo-section .logo-primary {
            color: var(--primary);
        }

        .location-section {
            background: #f9f9f9;
            padding: var(--spacing-md);
            border-radius: var(--radius-md);
            margin-top: var(--spacing-lg);
            font-size: 0.85rem;
            text-align: center;
            color: var(--text-muted);
        }

        .helptext {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-card">
            <div class="logo-section">
                <div class="logo">
                    <span class="logo-accent">Campus</span><span class="logo-primary">Voice</span>
                </div>
                <p style="margin: 8px 0 0 0; color: var(--text-muted); font-size: 0.9rem;">CMS Admin Setup</p>
            </div>

            <?php if ($adminExists): ?>
                <div class="already-exists">
                    <h2>✓ Admin Account Exists</h2>
                    <p>An admin account has already been created for this system.</p>
                    <p style="margin-bottom: var(--spacing-xl); font-size: 0.9rem; color: #666;">
                        If you've forgotten your password, please contact your system administrator.
                    </p>
                    <div class="button-group">
                        <a href="client/auth.html" class="btn-primary">Go to Login</a>
                        <a href="client/index.html" class="btn-secondary">Go to Home</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="setup-header">
                    <h1>Create Admin Account</h1>
                    <p class="subtitle">Set up the first administrator account for CampusVoice</p>
                </div>

                <?php if (!empty($message)): ?>
                    <div class="message show <?php echo $messageType; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="adminForm">
                    <div class="form-group">
                        <label for="name">Admin Full Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-control" 
                            placeholder="Enter full name"
                            required
                            minlength="3"
                            value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                        />
                        <div class="helptext">At least 3 characters</div>
                    </div>

                    <div class="form-group">
                        <label for="email">Admin Email *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-control" 
                            placeholder="Enter email address"
                            required
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                        />
                        <div class="helptext">Must be a valid email address</div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Enter a strong password"
                            required
                            minlength="6"
                        />
                        <div class="helptext">At least 6 characters, should contain uppercase, lowercase, and numbers</div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            class="form-control" 
                            placeholder="Re-enter your password"
                            required
                        />
                        <div class="helptext">Must match the password above</div>
                    </div>

                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" class="form-control">
                            <option value="General">General</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo htmlspecialchars($dept['name']); ?>">
                                    <?php echo htmlspecialchars($dept['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="helptext">Select the primary department (Optional)</div>
                    </div>

                    <input type="hidden" name="create_admin" value="1">
                    <button type="submit" class="submit-btn">Create Admin Account</button>
                </form>

                <div class="location-section">
                    <strong>Database Configuration:</strong><br/>
                    Host: localhost | Database: cms_project
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Form validation
        const form = document.getElementById('adminForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('confirm_password').value;

                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return false;
                }

                if (password.length < 6) {
                    e.preventDefault();
                    alert('Password must be at least 6 characters long!');
                    return false;
                }
            });
        }
    </script>
</body>
</html>
