<?php
session_start();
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
    <title>Update Participant Score</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0f0f17;
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            text-align: center;
            padding: 1rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1 {
            color: #ff8800;
            margin-bottom: 2rem;
        }

        a.btn-back {
            display: inline-block;
            text-decoration: none;
            color: #fff;
            background-color: #1a1a2e;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            border: 1px solid #ff8800;
            max-width: 200px;
            display: block;
            margin: 0 auto;
        }

        a.btn-back:hover {
            background-color: #ff8800;
            transform: translateY(-2px);
        }

        form {
            max-width: 400px;
            margin: 0 auto;
            text-align: left;
        }

        label {
            display: block;
            margin-top: 1rem;
            margin-bottom: 0.3rem;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 0.5rem;
            border-radius: 6px;
            border: 1px solid #444;
            background-color: #1a1a2e;
            color: #fff;
        }

        input[type="submit"] {
            margin-top: 1.5rem;
            width: 100%;
            padding: 0.6rem;
            background-color: #1a1a2e;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #ff8800;
            color: #000;
        }

        .alert {
            display: inline-block;
            color: #fff;
            border: 1px solid #ff8800;
            padding: 0.5rem 1rem;
            margin-top: 1rem;
            background-color: #1a1a2e;
            text-align: center;
        }

        footer {
            margin-top: auto;
            text-align: center;
            font-size: 0.9rem;
            color: #888;
            border-top: 1px solid #222;
            padding-top: 1rem;
        }

        @media (max-width: 576px) {
            form {
                width: 90%;
            }

            input[type="submit"] {
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>

    <h1>Update Participant Score</h1>
    <a href="view_participants_edit_delete.php" class="btn-back">Back to Participants</a>

    <?php
    include 'dbconnect.php';

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $kills = $_POST['kills'];
            $deaths = $_POST['deaths'];

            if (!is_numeric($kills) || !is_numeric($deaths)) {
                echo '<div class="alert">Kills and Deaths must be numeric.</div>';
                exit;
            }

            $stmt = $conn->prepare("UPDATE participant SET kills = :kills, deaths = :deaths WHERE id = :id");
            $stmt->execute([':kills' => $kills, ':deaths' => $deaths, ':id' => $id]);

            echo '<div class="alert">Participant updated successfully.</div>';
            echo '<a class="btn-back" href="view_participants_edit_delete.php">Back to Participants</a>';
        } else {
            if (!isset($_GET['id'])) {
                header("Location: view_participants_edit_delete.php");
                exit;
            }

            $id = $_GET['id'];
            $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $p = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$p) {
                echo '<div class="alert">Participant not found.</div>';
                exit;
            }

            $firstname = $p['firstname'];
            $surname = $p['surname'];
            $kills = $p['kills'];
            $deaths = $p['deaths'];
    ?>

            <form action="edit_participant.php" method="POST">
                <label>Firstname</label>
                <input type="text" name="firstname" value="<?php echo htmlspecialchars($firstname); ?>" disabled>

                <label>Surname</label>
                <input type="text" name="surname" value="<?php echo htmlspecialchars($surname); ?>" disabled>

                <label>Kills</label>
                <input type="number" name="kills" value="<?php echo htmlspecialchars($kills); ?>" required>

                <label>Deaths</label>
                <input type="number" name="deaths" value="<?php echo htmlspecialchars($deaths); ?>" required>

                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                <input type="submit" value="Update Participant">
            </form>

    <?php
        }
    } catch (PDOException $e) {
        echo '<div class="alert">DB Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    ?>

    <footer>
        &copy; Dipesh Pokhrel
    </footer>

</body>

</html>