<?php include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM notes WHERE id=$id");
$note = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("UPDATE notes SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Edit Note</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Note</h1>
    <form method="post">
        <input type="text" name="title" value="<?= htmlspecialchars($note['title']) ?>" required><br><br>
        <textarea name="content" rows="5" cols="40"><?= htmlspecialchars($note['content']) ?></textarea><br><br>
        <button type="submit">Update</button>
    </form>
    <a href="index.php">Back</a>
</body>
</html>

