<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0d0d0d;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .result-card {
            background-color: rgba(0, 0, 0, 0.85);
            padding: 2rem;
            border-radius: 10px;
            margin: 50px auto;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 0 20px #ff0066;
        }

        .btn-home {
            background: linear-gradient(45deg, #ff0066, #6600ff);
            border: none;
            color: #fff;
            margin-top: 15px;
        }

        .btn-home:hover {
            opacity: 0.85;
        }
    </style>
</head>

<body>
    <div class="result-card">
        <?php
        include 'dbconnect.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $form_user = trim($_POST['username']);   // form input
            $form_pass = trim($_POST['password']);   // form input

            if (!$form_user || !$form_pass) {
                echo "<h2>Login Failed</h2><p>Please fill in all fields.</p>";
                echo '<a href="admin_login.html" class="btn btn-home">Back to Login</a>';
            } else {
                try {
                    // Connect to DB using MySQL root credentials from dbconnect.php
                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    // Check if form credentials exist in user table
                    $stmt = $conn->prepare("SELECT * FROM user WHERE username = :username AND password = :password");
                    $stmt->execute([
                        ':username' => $form_user,
                        ':password' => $form_pass
                    ]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($user) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['username'] = $user['username'];
                        header("Location: admin_menu.php");
                        exit;
                    } else {
                        echo "<h2>Login Failed</h2><p>Invalid username or password.</p>";
                        echo '<a href="admin_login.html" class="btn btn-home">Back to Login</a>';
                    }
                } catch (PDOException $e) {
                    echo "<h2>Database error:</h2><p>" . $e->getMessage() . "</p>";
                }
            }
        } else {
            echo "<h2>You're here by mistake.</h2>";
            echo '<a href="admin_login.html" class="btn btn-home">Back to Login</a>';
        }
        ?>
    </div>
</body>

</html>