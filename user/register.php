<?php include('../includes/header.php'); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="register.php">Auth App | Register</a>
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
             if(isset($_POST['register_user'])){
                $username = trim($_POST['username']);
                $email =trim($_POST['email']);
                $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
                $usertype = 'User';
        

                //checking for existing username or email
                $sql = "SELECT * FROM users WHERE username=:username OR email=:email";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':username'=> $username,
                    ':email' => $email
                ]);
                $count = $stmt->rowCount();
                if($count > 0){
                echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                      <strong>Error!</strong> Username or email already exists.
                      <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                     </div>";
                }else{
                 $sql1 = "INSERT INTO users(username,email,password,usertype)
                          VALUES(:username,:email,:password,:usertype)";
                $stmt1 = $pdo->prepare($sql1);
                $stmt1->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':password' => $password,
                    ':usertype' => $usertype
                ]);
                echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                      <strong>Congratulations!</strong> Account created successfully. <a href=''> Login <a/>
                      <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                     </div>";
                }

             }
             }catch(PDOException $e){
              echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                      <strong>Error!</strong>". $e->getMessage()."
                      <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                     </div>"; 

             }
            ?>
            <div class="card">
                <div class="card-header">Register Form</div>
                <div class="card-body">
                    <form action="register.php" method="post">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <input type="submit" value="Register" name="register_user" class="btn btn-primary">
                        <p class="text-center mt-5">Already have an account? <a href="login.php">Login</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('../includes/footer.php'); ?>