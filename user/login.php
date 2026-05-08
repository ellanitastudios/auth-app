<?php include('../includes/header.php');?>
<?php session_start();?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="register.php">Auth App | Login</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav item">
                    <a href="../index.php" class="nav-link">Back</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
     <?php
        try{
            if(isset($_POST['login_user'])){
                $email = trim($_POST['email']);
                $password = trim($_POST['password']);

                //Fetching email with matching eamil
                $sql = "SELECT * FROM users  WHERE email=:email";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['email'=>$email]);
                $result = $stmt->rowCount();

                if($result > 0){
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    //verify the password
                    if(password_verify($password,$user['password'])){
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['usertype'] = $user['usertype'];
                            
                        if($user['usertype'] == 'User'){
                          header('Location:dashboard.php');
                          exit();
                        }else if($user['usertype' == 'Admin']){
                            header('Location:../admin/dashboard.php');
                            exit();
                        }
                    }else{
                        //invalid Password
                        echo "<div class='alert alert-danger'>Invalid email or password</div>";
                    }
                        
                }else{
                     echo "<div class='alert alert-danger'>Invalid email or password</div>"; 
                }
            }
      }catch(PDOException $e){
        echo "<div class='alert alert-danger'>". $e->getMessage(). "</div>"; 
      }
     ?>

            <div class="card">
                <div class="card-header">Login Form</div>
                <div class="card-body">
                    <form action="login.php" method="post"> 
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="" class="form-control" required>
                        </div>
                        <button type="submit" name="login_user" class="btn btn-primary">Login</button>
                        <p class="tex-ceter mt-5">You don't have an account? <a href="register.php">Register</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>