<?php include("db.php"); ?>

<?php
// Add Task
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    if (!empty($title)) {
        $conn->query("INSERT INTO tasks (title) VALUES ('$title')");
    }
}

// Delete Task
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id=$id");
}

// Mark as Done
if (isset($_GET['done'])) {
    $id = $_GET['done'];
    $conn->query("UPDATE tasks SET status=1 WHERE id=$id");
}

// Mark as Undone
if (isset($_GET['undone'])) {
    $id = $_GET['undone'];
    $conn->query("UPDATE tasks SET status=0 WHERE id=$id");
}

$tasks = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <div class="container">
        <h1>Task List</h1>
        <form method="POST" class="add-form">
            <input type="text" name="title" placeholder="Enter new task...">
            <button type="submit" name="add">Add</button>
        </form>
        
        <ul>
            <?php while ($row = $tasks->fetch_assoc()): ?>
                <li class="<?= $row['status'] ? 'done' : '' ?>">
                    <?= htmlspecialchars($row['title']) ?>
                    <div class="actions">
                        <?php if ($row['status']): ?>
                            <a href="?undone=<?= $row['id'] ?>">❌ Undo</a>
                        <?php else: ?>
                            <a href="?done=<?= $row['id'] ?>">✅ Done</a>
                        <?php endif; ?>
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete task?')">🗑️ Delete</a>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>

    </div>
    
   
 
</body>
</html>
