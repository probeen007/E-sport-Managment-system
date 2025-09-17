<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update participant scores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-4">
        <h1>Edit Participant Scores</h1>
        <form action="edit_participant.php" method="POST">
            <div class="mb-3">
                <label>Firstname</label>
                <input type="text" class="form-control" disabled value="<?php echo htmlspecialchars($firstname); ?>">
            </div>
            <div class="mb-3">
                <label>Surname</label>
                <input type="text" class="form-control" disabled value="<?php echo htmlspecialchars($surname); ?>">
            </div>
            <div class="mb-3">
                <label>Kills</label>
                <input type="text" class="form-control" name="kills" value="<?php echo htmlspecialchars($kills); ?>" required>
            </div>
            <div class="mb-3">
                <label>Deaths</label>
                <input type="text" class="form-control" name="deaths" value="<?php echo htmlspecialchars($deaths); ?>" required>
            </div>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button type="submit" class="btn btn-primary">Update Participant</button>
            <a href="view_participants_edit_delete.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>