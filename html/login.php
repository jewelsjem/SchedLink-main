<?php
session_start();
include 'db.php';
// Login Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $conn->real_escape_string($_POST['role']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email' AND role = '$role' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Tinitingnan kung tama ang password gamit ang password_verify
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];

            echo "<script>alert('Login Successful! Welcome " . ucfirst($user['role']) . ".'); window.location.href='dashboard.php';</script>";
            exit();
        } else {
            $error_msg = "Wrong password, try again";
        }
    } else {
        $error_msg = "No account found for this role and email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Access System - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet" href="../css/logIn.css">
    
    <style>
        /* Dagdag na style para sa error message box */
        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: center;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="left-panel">
        <img src="../media/cvsulogo.png" class="logo" alt="CvSU Logo">
        <h1>Faculty Access System</h1>
        <p>
            A centralized academic platform that allows students,
            faculty members, and administrators to efficiently access
            instructor schedules, faculty assignments, and class
            information within Cavite State University.
        </p>

        <div class="features">
            <div class="feature-item">
                <div class="feature-icon">✓</div>
                View faculty schedules instantly
            </div>
            <div class="feature-item">
                <div class="feature-icon">✓</div>
                Search instructors by section or subject
            </div>
            <div class="feature-item">
                <div class="feature-icon">✓</div>
                Upload and process Excel schedules
            </div>
            <div class="feature-item">
                <div class="feature-icon">✓</div>
                Role-based access for students, faculty, and admins
            </div>
        </div>
    </div>

    <div class="right-panel">
        <h2>Welcome Back</h2>
        <p class="subtitle">Login using your institutional account</p>

        <?php if (!empty($error_msg)): ?>
            <div class="error-box">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">

            <label for="role">LOGIN AS</label>
            <select id="role" name="role" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="faculty">Faculty</option>
                <option value="admin">Administrator</option>
            </select>

            <label for="email">SCHOOL EMAIL</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="example@cvsu.edu.ph"
                required
            >

            <label for="password">PASSWORD</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit" class="login-btn">LOGIN</button>

        </form>

        <div class="footer-text">
            Don’t have an account yet?
            <a href="signupSYSTEM.html">Register</a>
        </div>
    </div>

</div>

</body>
</html>