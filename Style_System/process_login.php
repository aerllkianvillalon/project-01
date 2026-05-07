<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check normal users
    $sql_user = "SELECT * FROM users WHERE email=?";
    $stmt_user = $conn->prepare($sql_user);
    $stmt_user->bind_param("s", $email);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();

    if ($result_user->num_rows == 1) {
        $user = $result_user->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];  // Changed from fullname
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = 'user';
            header("Location: profile.php");
            exit();
        } else {
            $error_msg = "Invalid Password!";
            $show_error = true;
        }
    }

    // Check admin users
    $sql_admin = "SELECT * FROM admins WHERE email=?";
    $stmt_admin = $conn->prepare($sql_admin);
    $stmt_admin->bind_param("s", $email);
    $stmt_admin->execute();
    $result_admin = $stmt_admin->get_result();

    if ($result_admin->num_rows == 1) {
        $admin = $result_admin->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['username'] = $admin['fullname'];  // Keep fullname for admin or change to username
            $_SESSION['email'] = $admin['email'];
            $_SESSION['role'] = 'admin';
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error_msg = "Invalid Password!";
            $show_error = true;
        }
    }

    // Check reviewers
    $sql_reviewer = "SELECT * FROM reviewers WHERE email=?";
    $stmt_reviewer = $conn->prepare($sql_reviewer);
    $stmt_reviewer->bind_param("s", $email);
    $stmt_reviewer->execute();
    $result_reviewer = $stmt_reviewer->get_result();

    if ($result_reviewer->num_rows == 1) {
        $reviewer = $result_reviewer->fetch_assoc();
        if (password_verify($password, $reviewer['password'])) {
            $_SESSION['reviewer_id'] = $reviewer['id'];
            $_SESSION['username'] = $reviewer['fullname'];  // Keep fullname for reviewer or change
            $_SESSION['email'] = $reviewer['email'];
            $_SESSION['role'] = 'reviewer';
            header("Location: reviewer_dashboard.php");
            exit();
        } else {
            $error_msg = "Invalid Password!";
            $show_error = true;
        }
    }

    // If neither found
    if (!isset($show_error)) {
        $error_msg = "User not found!";
        $show_error = true;
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ScholarFlow</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #771111;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .message-container {
            max-width: 500px;
            width: 90%;
            padding: 40px;
            text-align: center;
        }
        
        .error-box {
            background: #ffebee;
            border: 2px solid #f44336;
            border-radius: 10px;
            padding: 30px;
            animation: slideIn 0.5s ease;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            text-align: center;
        }
        
        .error-box h3 {
            color: #c62828;
            margin-bottom: 20px;
            font-size: 28px;
            text-align: center;
        }
        
        .btn-home {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #771111;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        .btn-home:hover {
            background: #ddaa02;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        @keyframes slideIn {
            from { 
                opacity: 0; 
                transform: translateY(-20px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
    </style>
</head>
<body>

<div class="message-container">

<?php if (isset($show_error) && $show_error): ?>

    <div class="error-box">
        <h3><?php echo $error_msg; ?></h3>
        <a href="login.php" class="btn-home">Try Again</a>
    </div>

<?php endif; ?>

</div>

</body>
</html>