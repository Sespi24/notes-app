<?php include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("INSERT INTO notes (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $content);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Add Note</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Note</h1>
    <form method="post">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="content" placeholder="Note content" rows="5" cols="40"></textarea>
	<button class='save-button' type="submit">Save</button>
	<button onclick="location.href='index.php'" class='back-button' type="button">Back</button>
    </form>
</body>
</html>

