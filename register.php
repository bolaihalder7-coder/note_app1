<?php
include 'db.php';
include 'helper.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = input_test($_POST['name']);
    $email = input_test($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users1 WHERE email='$email'");
    if($check->num_rows > 0){
        echo " Email already exists!";
    } else {
        $conn->query("INSERT INTO users1 (name,email,password) VALUES ('$name','$email','$password')");
        echo " Registration successful. <a href='login.php'>Login here</a>";
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>
