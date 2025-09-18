<?php

include 'connect.php';



if(isset($_POST['submit'])){

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = $_POST['pass'];
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $sql="SELECT * FROM `admin` WHERE email = '$email' and password= '$pass' ";
   $result=mysqli_query($conn,$sql);
   if(mysqli_num_rows($result)>0){
   while ($row = mysqli_fetch_assoc($result)) {
    // Your code to process each row goes here
     setcookie('a_id', $row['id'], time() + 60*60*24*30, '/');
     header('location:index.php');
   
}}else{
    echo $email.' ' .$pass;
    echo " incorrect email or password";
}

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
  <div class="row justify-content-center mt-5">
    <div class="col-md-8 ">
      <div class="card shadow">
        <div class="card-header bg-danger text-white text-center">
          <h2>sing-in</h2>
        </div>
        <div class="card-body">
        <section class="form-container">
       
            <form action="" method="post" enctype="multipart/form-data" class="login was-validated">
                <div class="mb-3 mt-3">
                    <label for="email" class="form-label">Email address:</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address" required>
                    <div class="valid-feedback">Valid.</div>
                    <div class="invalid-feedback">Please enter a valid email address.</div>
                </div>
                <div class="mb-3">
                  <label for="pwd" class="form-label">Password:</label>
                  <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pass" required>
                  <div class="valid-feedback">Valid.</div>
                  <div class="invalid-feedback">Please fill out this field.</div>
                </div>
                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" id="myCheck" name="remember" required>
                  <label class="form-check-label" for="myCheck">I agree on blabla.</label>
                  <div class="valid-feedback">Valid.</div>
                  <div class="invalid-feedback">Check this checkbox to continue.</div>
                </div>
                <div class="link1 text-danger "><p class="link"></p><p class="link">don't have an account? <a href="signup.php">register new</a></p></div>
                <div class="submit text-center">
                <button type="submit" name="submit" class="btn btn-danger">Submit</button>
                </div>
              </form>
            </section>   
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
