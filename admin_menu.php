<?php
session_start();

// check if admin is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // not logged in → redirect to login page
    header("Location: admin_login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Menu - E-Sports League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #0a0a0a;
            color: #f0f0f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        h1 {
            color: #ff4d6d;
            text-shadow: 1px 1px 4px #6600ff;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        p {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        .btn-admin {
            width: 100%;
            max-width: 400px;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #0a0441ff, #2e21a8ff);
            border: none;
            color: #fff;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-admin:hover {
            opacity: 0.85;
        }

        footer {
            text-align: center;
            padding: 1rem 0;
            background: #111;
            color: #ff4d6d;
            font-size: 0.9rem;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container-main">
        <h1>E-Sports League Admin Portal</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <hr style="width: 100%; border-color: #e9da0eff;">
        <a href="search_form.php" class="btn btn-admin">Search for teams or participants</a>
        <a href="view_participants_edit_delete.php" class="btn btn-admin">View all participants to edit or delete</a>
        <a style="color: red;" href="logout.php" class="btn btn-admin">Logout</a>
    </div>

    <footer>&copy; Dipesh Pokhrel</footer>
</body>

</html>