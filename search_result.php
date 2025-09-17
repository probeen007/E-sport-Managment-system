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
    <title>Search Results - UK E-Sports League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0f0f17;
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            text-align: center;
            padding: 1rem;
        }

        h1,
        h2 {
            color: #ff8800;
            /* Orange accent */
        }

        a.btn-back {
            display: inline-block;
            text-decoration: none;
            color: #fff;
            background-color: #1a1a2e;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            font-size: 0.9rem;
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
            color: #0f0303ff;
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



    <?php
    include 'dbconnect.php';

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if (isset($_POST['participant']) && $_POST['participant'] == "1") {
            $search = trim($_POST['firstname_surname']);
            $stmt = $conn->prepare("SELECT p.*, t.name AS team_name FROM participant p LEFT JOIN team t ON p.team_id = t.id WHERE p.firstname LIKE :search OR p.surname LIKE :search");
            $stmt->execute([':search' => "%$search%"]);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($results) > 0) {
                echo '<h2>Participant Results</h2>';
                echo '<div class="table-responsive"><table class="table table-striped text-center">';
                echo '<thead><tr><th>ID</th><th>Firstname</th><th>Surname</th><th>Email</th><th>Kills</th><th>Deaths</th><th>Team</th></tr></thead><tbody>';
                foreach ($results as $p) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($p['id']) . '</td>';
                    echo '<td>' . htmlspecialchars($p['firstname']) . '</td>';
                    echo '<td>' . htmlspecialchars($p['surname']) . '</td>';
                    echo '<td>' . htmlspecialchars($p['email']) . '</td>';
                    echo '<td>' . htmlspecialchars($p['kills']) . '</td>';
                    echo '<td>' . htmlspecialchars($p['deaths']) . '</td>';
                    echo '<td>' . htmlspecialchars($p['team_name']) . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table></div>';
            } else {
                echo '<div class="alert">No participants found.</div>';
            }
        } else {
            $team_name = trim($_POST['team']);
            $stmt = $conn->prepare("SELECT * FROM team WHERE name LIKE :team");
            $stmt->execute([':team' => "%$team_name%"]);
            $team = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($team) {
                echo '<h2>Team: ' . htmlspecialchars($team['name']) . ' (' . htmlspecialchars($team['location']) . ')</h2>';
                echo '<hr>';
                $stmt2 = $conn->prepare("SELECT * FROM participant WHERE team_id = :team_id");
                $stmt2->execute([':team_id' => $team['id']]);
                $players = $stmt2->fetchAll(PDO::FETCH_ASSOC);

                if (count($players) > 0) {
                    $total_kills = 0;
                    $total_deaths = 0;

                    echo '<div class="table-responsive"><table class="table table-striped text-center">';
                    echo '<thead><tr><th>ID</th><th>Firstname</th><th>Surname</th><th>Kills</th><th>Deaths</th><th>K/D Ratio</th></tr></thead><tbody>';

                    foreach ($players as $p) {
                        $kd = ($p['deaths'] == 0) ? $p['kills'] : round($p['kills'] / $p['deaths'], 2);
                        $total_kills += $p['kills'];
                        $total_deaths += $p['deaths'];

                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($p['id']) . '</td>';
                        echo '<td>' . htmlspecialchars($p['firstname']) . '</td>';
                        echo '<td>' . htmlspecialchars($p['surname']) . '</td>';
                        echo '<td>' . htmlspecialchars($p['kills']) . '</td>';
                        echo '<td>' . htmlspecialchars($p['deaths']) . '</td>';
                        echo '<td>' . $kd . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table></div>';

                    $team_kd = ($total_deaths == 0) ? $total_kills : round($total_kills / $total_deaths, 2);
                    echo '<div class="alert">Team K/D Ratio: ' . $team_kd . '</div>';
                } else {
                    echo '<div class="alert">No players found in this team.</div>';
                }
            } else {
                echo '<div class="alert">Team not found.</div>';
            }
        }
    } catch (PDOException $e) {
        echo '<div class="alert">DB Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    ?>
    <hr>
    <a style="max-width: 250px; border: 1px solid #ff8800;" href="search_form.php" class="btn-back">Back to Search</a>
    <footer>
        &copy; Dipesh Pokhrel
    </footer>

</body>

</html>