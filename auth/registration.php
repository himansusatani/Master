
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  include '../config/dbcon.php';
  
  $profilePicPath = null;
  if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
      $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
      $profilePicPath = 'uploads/profile_' . time() . '_' . rand(1000,9999) . '.' . $ext;
      move_uploaded_file($_FILES['profile_pic']['tmp_name'], '../' . $profilePicPath);
  }

  header('Content-Type: application/json; charset=utf-8');

  $username = mysqli_real_escape_string($con, $_POST['username']);
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $password = mysqli_real_escape_string($con, $_POST['password']);

  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

  $emailquery = "SELECT * FROM users WHERE email = '$email'";
  $query = mysqli_query($con, $emailquery);

  if (mysqli_num_rows($query) > 0) {
    echo json_encode(["status" => "error", "message" => "Email Already Exists"]);
    exit;
  }

  session_start();
  if (!isset($_SESSION["captchacode"]) || $_SESSION["captchacode"] !== $_POST['captcha']) {
    echo json_encode(["status" => "error", "message" => "Invalid Captcha"]);
    exit;
  }
  session_destroy();

  $token = bin2hex(random_bytes(32));
  $insertquery = "INSERT INTO users (username, email, password, token, profile_pic) VALUES ('$username','$email','$hashedPassword', '$token', '$profilePicPath')";
  if (mysqli_query($con, $insertquery)) {
    $user_id = mysqli_insert_id($con);
    echo json_encode([
      "status" => "success",
      "message" => "Registered Successfully",
      "user" => [
        "id" => $user_id,
        "username" => $username,
        "email" => $email,
        "token" => $token,
        "profile_pic" => $profilePicPath
      ]
    ]);
  } else {
    echo json_encode(["status" => "error", "message" => "Registration Failed"]);
  }
  exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Account</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../style/style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
</head>

<script>
$(document).ready(function(){
    $("#signupForm").on("submit", function(e){
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: "registration.php",
            type: "POST",
            data: formData,
            dataType: "json",
            processData: false,
            contentType: false,
            success: function(response){
                if(response.status === "success" && response.user){
                    localStorage.setItem("user", JSON.stringify(response.user));
                    alert(response.message);
                    window.location.href = "../index.php"; 
                } else {
                    alert(response.message);
                }
            },
            error: function(){
                $("#signupForm")[0].reset();
                alert("Something went wrong. Try again.");
            }
        });
    });
});
</script>

<body style="background: url('https://media.istockphoto.com/id/1945538809/vector/speech-bubble-talking-chatting-quote-communication-abstract-background.jpg?s=612x612&w=0&k=20&c=eG7i2WH3JOmjaKP6FfK7B36VTK16QP0jvSaUW8DOpHY=') no-repeat center center fixed; background-size: cover;">
  <div class="container register-container">
    <form class="signup-form" id="signupForm" enctype="multipart/form-data">
      <h2>Welcome to Chat App</h2>
      <p style="text-align: center;">Create Your Free Account</p>

      <a href="google_login.php" class="social-btn gmail" style="text-decoration: none;">
        <i class="fab fa-google"></i> Login via Google
      </a>

      <div class="divider"><span>OR</span></div>

      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="username" placeholder="Full Name" required/>
      </div>

      <div class="input-group">
        <i class="fas fa-user-circle"></i>
        <input type="file" name="profile_pic" accept="image/*">
      </div>

      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email Address" required/>
      </div>

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Create Password" required/>
      </div>

      <div class="input-group">
        <i class="fa-solid fa-user-check"></i>
        <input type="text" name="captcha" placeholder="Enter Captcha" required/>
        <img src="captcha.php" alt="captcha">
      </div>

      <input type="submit" name="submit" value="Create Account" class="create-btn">

      <p class="login-link">Have an account? <a href="login.php">Log In</a></p>
    </form>
  </div>
</body>
</html>
