<?php include 'connect.php';
// if(isset($_COOKIE['a_id'])){
//     $a_id = $_COOKIE['a_id'];
//  }else{
//     $a_id = '';
//     header('location:login.php');
//  }
date_default_timezone_set('Asia/Kolkata');
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $dob=$_POST['dob'];
    $gender=$_POST['gender'];
    $ph_no=$_POST['ph_no'];
    $email=$_POST['email'];
    $time=$_POST['time'];

    $sql="INSERT INTO `details`( `name`, `dob`, `gender`, `ph_no`, `email`, `w_time`) VALUES ('$name','$dob','$gender','$ph_no','$email','$time')";
    if (mysqli_query($conn, $sql)) {
        echo '<script>alert("Successfully added details");</script>';
    }
}
if(isset($_POST['delete'])){
    $d_id=$_POST['d_id'];
    $sql="DELETE FROM `details` WHERE id = $d_id ";
    mysqli_query($conn,$sql);

    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="cake-icon.png">
    <title>Birthday wish</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
 .header h1{
    font-size:10vw;
    background-image:url('friends.jpg');
    background-position: center;
    background-size:cover;
    background-clip:text;
    -webkit-background-clip:text;
    color:transparent;
 }
 
@media (max-width: 600px) {
    .table-scrollable {
  overflow-x: auto;
  max-width: 600px;
  height:100%;
  box-shadow: inset 0 0 5px rgba(150, 150 ,150,0.35);
  margin: auto;
}
}
</style>
</head>
<body >

    <header class="header text-center">
        
        <h1 class="text-overlay">Friend details</h1>
    
    </header>
    <section class="container w-100 shadow-sm p-1 ">

    <div class="card">
    <form action="" method="post"  class=" row m-1 align-items-center " >
        <div class="col-md-6 col-12 mt-3">
            <label for="name"  class="form-label">Friend name:</label>
            <input type="text" id="name" class="form-control" name="name" placeholder="enter the name" required>
        </div>
        <br>
        <div class="col-md-6 col-12 mt-3">
            <label for="dob"  class="form-label">Date of birth:</label>
            <input type="date" name="dob" class="form-control" id="dob" placeholder="brith date" required>
        </div>
        <br>
        <div class="col-md-6 col-12 ">
        <label for="gender" class="form-label">Gender:</label>
        <select name="gender" id="gender" class="form-control" required>
            <option value="" disabled selected hidden>--select gender--</option>
            <option value="male">male</option>
            <option value="female">female</option>
            <option value="other">other</option>
        </select>
        </div>
        <br>
        <div class="col-md-6 col-12">
        <label for="ph_no" class="form-label">Phone number:</label>
        <input type="tel" class="form-control" name="ph_no" id="ph_no" placeholder="enter phone number" required>
        
        </div>
        <br>
        <div class="col-md-6 col-12">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="enter email address" required>
        <br>
        </div>
        <div class="col-md-6 col-12">
        <label for="time" class="form-label">birthday Wishes time</label>
        <input type="time" class="form-control" id="time" name="time" placeholder="enter email address" required>
        <br>
        </div>
        <div class="col-12 text-center">
        <input type="submit" class="btn btn-success w-100" name="submit" value="Submit" class="btn">
        </div>
    </form>
    </div>
   </section>
    <section class="container shadow-sm d-flex my-2">
        
        <h2 class="my-3">wish him on his birthday today</h2>
        <a class="my-4 mx-2 btn btn-info " style="width:70px" href="brithday_wishemail.php">wish</a>
        
    </section>
    </section>

    <section class="container shadow-sm">
        <h2>List of your friends Information</h2>
        <div class="table-scrollable">
        <table  class="table table-success table-striped p-2 mt-3">
            <tr>
                <th>Sl no</th>
                <th>name</th>
                <th>gender</th>
                <th>Date of birth</th>
                <th>Current age</th>
                <th>phone number</th>
                <th>email</th>
                <th>action</th>
            </tr>
            <?php 
              $sql="SELECT * FROM `details`";
              $result= mysqli_query($conn,$sql);
              $id=0;
              if(mysqli_num_rows($result)>0){

                while($row = mysqli_fetch_assoc($result)){
                    $id++;
                    $dob = new DateTime($row['dob']);
                    $now = new DateTime();
                    $age = $now->diff($dob)->y;
              
            ?>
            <tr>
                <td><?= $id ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= date('d-m-y', strtotime($row['dob'])) ?></td>
                <td><?= $age ?></td>
                <td><?= $row['ph_no'] ?></td>
                
                <td><?= $row['email'] ?></td>
                <td>
                    <form action="" method="post">
                    <input type="hidden" name="d_id" value="<?= $row['id']; ?>">
           
                    <button type="submit" class="btn btn-danger" name="delete" onclick="return confirm('delete this details?');">delete</button>
                    </form>
                </td>
            </tr>
            <?php
              }
              } ?>
        </table>
        </div>

    </section>
</body>
</html>