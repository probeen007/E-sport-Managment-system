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
    <title>View Participants - UK E-Sports League</title>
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
            max-width: 200px; 
            border: 1px solid #ff8800;  
            display: block;
            margin: 0 auto;         
        }

        a.btn-back:hover {
            background-color: #ff8800;
            transform: translateY(-2px);
        }

        .table-responsive {
            margin-top: 1rem;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #fff;
            margin: 0 auto;
        }

        table th,
        table td {
            padding: 0.6rem 0.8rem;
            border: 1px solid #333;
        }

        table th {
            background-color: #222;
        }

        table tr:nth-child(even) {
            background-color: #1a1a2e;
        }

        table tr td a.btn {
            font-size: 0.8rem;
            padding: 0.3rem 0.6rem;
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

            table th,
            table td {
                font-size: 0.8rem;
                padding: 0.4rem 0.6rem;
            }

            a.btn-back {
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>

    <h1>View All Participants</h1>
    <a href="admin_menu.php" class="btn-back">Back to Admin Menu</a>

    <?php
    include 'dbconnect.php';

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("SELECT p.id, p.firstname, p.surname, p.email, p.kills, p.deaths, t.name AS team_name
                                FROM participant p
                                LEFT JOIN team t ON p.team_id = t.id
                                ORDER BY p.id ASC");
        $stmt->execute();
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($participants) > 0) {
            echo '<div class="table-responsive"><table class="table text-center">';
            echo '<thead><tr><th>ID</th><th>Firstname</th><th>Surname</th><th>Email</th><th>Kills</th><th>Deaths</th><th>Team</th><th>Actions</th></tr></thead><tbody>';
            foreach ($participants as $p) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($p['id']) . '</td>';
                echo '<td>' . htmlspecialchars($p['firstname']) . '</td>';
                echo '<td>' . htmlspecialchars($p['surname']) . '</td>';
                echo '<td>' . htmlspecialchars($p['email']) . '</td>';
                echo '<td>' . htmlspecialchars($p['kills']) . '</td>';
                echo '<td>' . htmlspecialchars($p['deaths']) . '</td>';
                echo '<td>' . htmlspecialchars($p['team_name']) . '</td>';
                echo '<td>
                    <a class="btn btn-sm btn-primary me-1" href="edit_participant.php?id=' . $p['id'] . '">Edit</a>
                    <a class="btn btn-sm btn-danger" href="delete.php?id=' . $p['id'] . '" onclick="return confirm(\'Are you sure you want to delete this participant?\')">Delete</a>
                </td>';
                echo '</tr>';
            }
            echo '</tbody></table></div>';
        } else {
            echo '<div class="alert">No participants found.</div>';
        }
    } catch (PDOException $e) {
        echo '<div class="alert">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    ?>

    <footer>
        &copy; Dipesh Pokhrel
    </footer>

</body>

</html>