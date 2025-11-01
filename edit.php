<?php
include 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid ID");
}

$id = (int) $_GET['id'];

$sql = "SELECT id, name FROM users WHERE id = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Record not found");
}

$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $name = $conn->real_escape_string($name);

    $update_sql = "UPDATE users SET name = '$name' WHERE id = $id";
    
    if ($conn->query($update_sql) === TRUE) {
        echo ">Record updated successfully.";
       
    } else {
        echo "Error updating record:  . $conn->error . ";
    }
}

$conn->close();
?>
     <h1>editing</h1>
    <form method="POST">
        <input type="text" name="name" 
               value="<?php echo htmlspecialchars($row['name']); ?>" 
               required placeholder="Enter name">
        <button type="submit">Save</button>
    </form>

