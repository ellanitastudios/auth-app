<?php
session_start();
if(!isset($_SESSION['id'])|| $_SESSION['usertype'] !== 'Admin'){
    header('Location: login.php');
    exit();
}
?>
<div class ="container min-vh-100 d-flex justify-content-center align-items-center">
    <h1>Welcome, <?php echo $_SESSION['username']?></h1>
    <a href="../logout.php">Logout</a>
</div>