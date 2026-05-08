<?php
session_start();
if(!isset($_SESSION['user_id'])|| $_SESSION['usertype'] !== 'User'){
    header('Location: login.php');
    exit();
}
?>
<div class ="container min-vh-100 d-flex justify-content-center align-items-center">
    <h1>Welcome, <?php echo $_SESSION['username']?></h1>
    <a href="../logout.php">Logout</a>
</div>