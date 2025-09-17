<?php
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - E-Sports League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #0d0d0d;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 2rem;
        }

        h1 {
            color: #ff6f00;
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-container {
            max-width: 500px;
            margin: 1rem auto;
            padding: 1.5rem;
            background: #1a1a1a;
            border-radius: 10px;
            box-shadow: 0 0 5px #ff6f00;
        }

        label {
            color: #fff;
        }

        input[type="text"] {
            width: 100%;
            padding: 0.5rem;
            margin-bottom: 1rem;
            border-radius: 5px;
            border: none;
            background: #2a2a2a;
            color: #fff;
        }

        .btn-search {
            width: 100%;
            padding: 0.5rem;
            font-weight: 600;
            border-radius: 6px;
            border: none;
            background-color: #1c1c1c;
            color: #fff;
            transition: all 0.3s ease;
        }

        .btn-search:hover {
            background-color: #ff6f00;
            box-shadow: 0 0 8px #ff6f00 inset;
            color: #fff;
        }

        a.btn-back {
            display: inline-block;
            margin-bottom: 1rem;
            text-decoration: none;
            color: #fff;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            background-color: #1c1c1c;
            transition: all 0.3s ease;
            display: block;
            margin: 0 auto;
            max-width: 130px;
        }

        a.btn-back:hover {
            background-color: #ff6f00;
            box-shadow: 0 0 8px #ff6f00 inset;
            color: #fff;
        }

        footer {
            text-align: center;
            margin-top: 2rem;
            color: #ff6f00;
        }
    </style>
</head>

<body>

    <h1>Search</h1>
    <hr>
    <div class="form-container">
        <h5>Search for an Individual Participant</h5>
        <hr>
        <form action="search_result.php" method="POST">
            <label style="margin-bottom: 8px;">Participant firstname or surname</label>
            <input type="text" name="firstname_surname" required>
            <input type="hidden" name="participant" value="1">
            <button style="border: 1px solid #ff6f00;" type="submit" class="btn-search">Search Participant</button>
        </form>
    </div>
    <hr>
    <div class="form-container">
        <h5>Search for a Team</h5>
        <hr>
        <form action="search_result.php" method="POST">
            <label style="margin-bottom: 8px;">Team name</label>
            <input type="text" name="team" required>
            <button style="border: 1px solid #ff6f00;" type="submit" class="btn-search">Search Team</button>
        </form>

    </div>
    <hr>
    <a style="border: 1px solid #ff6f00;" href="index.html" class="btn-back">Back to index</a>
    <footer>&copy; Dipesh Pokhrel</footer>
</body>

</html>