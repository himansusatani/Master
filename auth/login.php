<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../config/dbcon.php';
    header('Content-Type: application/json; charset=utf-8');

    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    if ($email == "admin@gmail.com" && $password == "admin") {
        echo json_encode([
            "status" => "success",
            "role" => "admin",
            "message" => "Admin Login Successful"
        ]);
        exit();
    }

    $emailsearch = "SELECT * FROM users WHERE email = '$email'";
    $query = mysqli_query($con, $emailsearch);

    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        if (password_verify($password, $user['password'])) {
            $token = bin2hex(random_bytes(32));
            mysqli_query($con, "UPDATE users SET token='$token' WHERE id=".$user['id']);
            echo json_encode([
                "status" => "success",
                "message" => "Login Successful",
                "user" => [
                    "id" => $user['id'],
                    "username" => $user['username'],
                    "email" => $user['email'],
                    "token" => $token
                ]
            ]);
            exit();
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid Credentials"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid Credentials"]);
    }
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../style/style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
</head>

<script>
$(document).ready(function(){
    $("#loginForm").on("submit", function(e){
        e.preventDefault();

        $.ajax({
            url: "login.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response){
                if(response.status === "success" && response.role === "admin"){
                    alert(response.message);
                    window.location.href = "admin_dashboard.php";
                } else if(response.status === "success" && response.user){
                    localStorage.setItem("user", JSON.stringify(response.user));
                    alert(response.message);
                    window.location.href = "../index.php";
                } else {
                    alert(response.message);
                }
            },
            error: function(){
                $("#loginForm")[0].reset();
                alert("Something went wrong. Try again.");
            }
        });
    });
});
</script>

<body style="background: url('https://media.istockphoto.com/id/1945538809/vector/speech-bubble-talking-chatting-quote-communication-abstract-background.jpg?s=612x612&w=0&k=20&c=eG7i2WH3JOmjaKP6FfK7B36VTK16QP0jvSaUW8DOpHY=') no-repeat center center fixed; background-size: cover;">

  <div class="container login-container">
    <form class="signup-form" id="loginForm">
      <h2>Welcome Back !</h2>
      <p>Login to Continue Conversations</p>


      <a href="google_login.php" class="social-btn gmail" style="text-decoration: none;">
        <i class="fab fa-google"></i> Login via Google
      </a>

      <div class="divider"><span>OR</span></div>

      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email Address" value="<?php if(isset($_COOKIE['emailcookie'])) { echo $_COOKIE['emailcookie']; } ?>" required/>
      </div>

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" value="<?php if(isset($_COOKIE['passwordcookie'])) { echo $_COOKIE['passwordcookie']; } ?>" required/>
      </div>

      <div style="display: block; text-align: left; width: 100%;">
        <input type="checkbox" name="rememberme" <?php if(isset($_COOKIE['remember'])) echo "checked"; ?> /> Remember Me
      </div><br>

      <input type="submit" name="submit" value="Login Now" class="create-btn">

      <p class="login-link">Don't Have an account? <a href="registration.php">Register</a></p>

    </form>
  </div>

</body>
</html>