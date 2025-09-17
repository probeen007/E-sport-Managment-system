<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register your interest</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h1 class="mb-4">Merchandise Registration</h1>

        <?php
        include 'dbconnect.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $firstname = trim($_POST['firstname']);
            $surname = trim($_POST['surname']);
            $email = trim($_POST['email']);
            $terms = isset($_POST['terms']) ? 1 : 0;

            if (!$firstname || !$surname || !$email || !$terms) {
                echo '<div class="alert alert-danger">All fields are required and terms must be accepted.</div>';
                exit;
            }

            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $stmt = $conn->prepare("INSERT INTO merchandise (firstname, surname, email, terms) VALUES (:firstname, :surname, :email, :terms)");
                $stmt->execute([
                    ':firstname' => $firstname,
                    ':surname' => $surname,
                    ':email' => $email,
                    ':terms' => $terms
                ]);

                echo '<div class="alert alert-success">You have successfully registered for merchandise!</div>';
                echo '<a href="index.html" class="btn btn-primary">Back to Home</a>';
            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">DB Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        } else {
            echo '<div class="alert alert-danger">Invalid request method.</div>';
        }
        ?>


        <a href="index.html" class="btn btn-secondary mt-3">Back to Home</a>
    </div>

</body>

</html>