<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Delete participant</title>
</head>

<body>
    <?php
    session_start();
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header("Location: admin_login.html");
        exit;
    }
    include 'dbconnect.php';

    if (!isset($_GET['id'])) {
        header("Location: view_participants_edit_delete.php");
        exit;
    }

    $id = $_GET['id'];

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("DELETE FROM participant WHERE id = :id");
        $stmt->execute([':id' => $id]);

        echo '<div class="alert alert-success">Participant deleted successfully.</div>';
        echo '<a class="btn btn-secondary" href="view_participants_edit_delete.php">Back to participants</a>';
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    ?>

</body>

</html>