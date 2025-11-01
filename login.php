<?php
session_start();
include 'db.php';
include 'helper.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = input_test($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users1 WHERE email='$email'");
    
    if($result && $result->num_rows > 0){
        $user = $result->fetch_assoc();

       if(password_verify($password, $user['password'])){
    $_SESSION['user_id'] = $user['id'];
    echo "Session set: " . $_SESSION['user_id'];
    header("Location: dashboard.php");
    exit();


        } else {
            echo " Invalid password";
        }
    } else {
        echo "Invalid email or password";
    }
}
?>

<form method="POST">
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>
