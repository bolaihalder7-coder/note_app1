<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM users1");
?>
<h2>Dashboard</h2>
     <?php
    include 'db.php';
        $sql = "SELECT * FROM users";
        $result = $conn->query($sql);
    ?>
    <a href="logout.php"> logout</a>
   <a href="create.php">+ Add New Item</a>
<hr>
   <table border="1" cellpadding="8">
     <tr>
       <th>ID</th>
       <th>Name</th>
       <th>title</th>
       <th>content</th>

       <th>Action</th>
     </tr>

     
      <?php
         // output data of each row

          while ($row = $result->fetch_assoc()):

?>
        <tr>
             <td><?php echo $row['id']?></td>
             <td><?php echo $row['name']?></td>
             <td><?php echo $row['title']?></td>
             <td><?php echo $row['content']?></td>
             <td>
                <a href="edit.php?id=<?php echo $row['id']?>">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']?>">Delete</a>
             </td>
        </tr>
       <?php
           endwhile;
        ?>
