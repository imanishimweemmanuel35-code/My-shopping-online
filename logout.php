<?php
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out - E-Shopping</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .logout-container {
            max-width: 500px;
            margin: 8rem auto;
            background: white;
            padding: 3rem;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logout-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            color: white;
        }

        .logout-container h2 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .logout-container p {
            color: #7f8c8d;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        .logout-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .logout-buttons .btn {
            min-width: 150px;
        }

        .btn-home {
            background-color: #3498db;
        }

        .btn-home:hover {
            background-color: #2980b9;
        }

        .btn-login {
            background-color: #27ae60;
        }

        .btn-login:hover {
            background-color: #229954;
        }

        .role-badge {
            display: inline-block;
            padding: 0.3rem 1rem;
            background-color: #ecf0f1;
            color: #34495e;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            text-transform: capitalize;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">👋</div>
        <h2>Successfully Logged Out</h2>
        <?php if ($role): ?>
            <div class="role-badge"><?php echo ucfirst($role); ?> Account</div>
        <?php endif; ?>
        <p>Thank you, <?php echo htmlspecialchars($username); ?>! You have been safely logged out.</p>
        
        <div class="logout-buttons">
            <a href="index.html" class="btn btn-home">Go to Home</a>
            <a href="login.php" class="btn btn-login">Login Again</a>
        </div>
    </div>
</body>
</html>
