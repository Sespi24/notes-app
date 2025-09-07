<php include 'db.php'; ?>


<!DOCTYPE html>
<html>
  <head>
    <title>My Notes</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <div class='container'>
      <h1>Notes</h1>
      <p><a href="add.php">Add New Note</a></p>
    </div>

    <?php
    $result = $conn->query("SELECT * FROM notes ORDER BY created_at DESC");
    while($row = $result->fetch_assoc()):
    ?>
      <div>
        <h2><?= htmlspecialchars($row['title']) ?></h2>
        <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
        <small><?= $row['created_at'] ?></small>
    
        <p>
          <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
          <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this note?')">Delete</a>
        </p>
      </div>
    <?php endwhile; ?>
  </body>
</html>
