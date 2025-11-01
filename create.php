<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
</head>
<body>

<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    
    $sql = "INSERT INTO users (name, title, content)
            VALUES ('$name', '$title', '$content')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>User added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
$conn->close();
?>
<br><a href="view.php"> See data</a>

<h2>Add New User</h2>
<form method="POST">
    <input type="text" name="name" required placeholder="Enter user name"><br><br>
    <input type="text" name="title" required placeholder="Enter title"><br><br>
    <textarea name="content" required placeholder="Enter content" rows="4" cols="30"></textarea><br><br>
    <button type="submit">Save</button>
</form>

</body>
</html>

