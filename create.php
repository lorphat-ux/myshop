<?php

$servername = "localhost";
$username = "root";
$password = "0101"; 
$database = "myshop";
$port = 3306;

$connection = new mysqli($servername, $username, $password, $database);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}        
          
$name = "";
$email = "";
$phone = "";
$address = "";
$errorMessage = "";
$successMessage = "";
if ($_SERVER['REQUEST_METHOD']=='POST'){
  $name=$_POST["name"];
  $email=$_POST["email"];
  $phone=$_POST["phone"];
  $address=$_POST["address"];
  
  do{
    if(empty($name) || empty($email) || empty($phone) || empty($address)){
      $errorMessage="All use field are requird";
      break;
    }
    $sql="INSERT INTO clients (name, email, phone, address) ".
       "VALUES ('$name', '$email', '$phone', '$address')";
    $result= $connection-> query($sql);
    if (!$result){
        $errorMessage = "invalid query:". $connection->error;
    }  
    
    $name="";
    $email="";
    $phone="";
    $address="";
    $successMessage="client adddes correctly";
    header ("location: /myshop/index.php");
    exit;
    
  }while(false);
  
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<body>
    <div class="container my-5">
      <h2>New client</h2>
      
      <?php
      if (!empty($errorMessage)){
         
      }
      ?>
        <form method="post">
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Name</label>
                <div class="col-sm-6">
                <input type="text" class="form-control" name="name" value="<?php echo $name; ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Email</label>
                <div class="col-sm-6">
                <input type="text" class="form-control" name="email" value="<?php echo $email; ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Phone</label>
                <div class="col-sm-6">
                <input type="text" class="form-control" name="phone" value="<?php echo $phone; ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Address</label>
                <div class="col-sm-6">
                <input type="text" class="form-control" name="address" value="<?php echo $address; ?>">
                </div>
            </div>
            <?php
            if (!empty($successMessage)){
              echo"
              <div class='row mb-3'>
                <div class=''offset-sm-3 col-3 col-sm-6'>
                  <div class='alert alert-success alert-dimissible fade show''role'alert'>
                    <strong>$successMessage</strong>
                    <button type='button' class=' btn-close' data-bs-dismiss='alert' aria-lable>
                  </div>
                </div>
              </div>
                ";                  
            }
            ?>
            <div class="row mb-3">
                <div class="col-sm-3"></div>
                <div class="col-sm-6">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a class="btn btn-outline-primary" href="/myshop/index.php">Cancel</a>
                </div>
            </div>
        </form>

</body>
</html>