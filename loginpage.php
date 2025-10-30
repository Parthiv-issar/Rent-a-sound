<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.0/animate.min.css">
    <link rel="stylesheet" href="style.css">
  </head>
  <style>
    *{
    font-family: Montserrat;
    color: #fff;
  }
  
  body{
    background: #331f13;
    background: color(#52301c);
    background-image: url("./background/bg1.png");
  }
  
  @media screen and (max-width: 480px) {
    *{
      overflow-x: hidden;
    }
  }
  
  body {
    overflow-x: hidden;
  }
  
  .main-section {
    margin: 30px auto;
    height: 90vh;
  }
  
  .detail-section {
    background: #52301c;
    background: #764626;
    border-radius: 45px;
  }
  
  .form-section {
    background: rgb(0, 0, 0);
    background: linear-gradient(90deg, rgb(0, 0, 0) 0%, rgb(0, 0, 0) 50%, rgb(0, 0, 0) 100%);
    border-radius: 45px;
  }
  
  .information {
    margin: 150px 45px;
  }
  
  .form-conatiner {
    margin: 70px 45px;
  }
  
  .heading__h2 {
    font-weight: 700;
  }
  
  .heading__h3 {
    text-align: center;
    font-size: 1.2em;
    font-weight: 700;
  }
  
  .little-info {
    margin: 20px 50px 8px 50px;
  }
  
  .heading_h2_1 {
    font-weight: 700;
    font-size: 1.4em;
  }
  
  .little-info li {
    margin: 19px 0;
    font-weight: 700;
  }
  
  .links__p {
    font-size: 1.2em;
  }
  
  .links__p a {
    text-decoration: none;
    color: #fff;
    font-weight: 500;
  }
  
  label {
    font-weight: 700;
    color: #fff;
    letter-spacing: 0.07em;
  }
  
  input[type=text] {
    border: none;
    margin: auto auto 24px auto;
    min-width: 100%;
    background: transparent;
    color: #fff;
    border-bottom: 2px solid #fff;
  }
  
  .button {
    border-radius: 16px;
    padding: 4px 12px;
    background: #fff;
    background-color: #764626;
    font-size: 1.4em;
    font-weight: 600;
    box-shadow: 0;
    border: 0;
    color: #000000;
  }
  </style>
  <body>
    <div class="fluid-container">
      <div class="container">
        <div class="col-lg-12 row main-section animated jackInTheBox">
          <div class="col-lg-5 detail-section">
            <div class="information">
                <h2>LOGIN TO YOUR EXISTING ACCOUNT</h2>
                <br>
                
              <h3 class="heading__h3"></h3>
              <div class="little-info">
                
                <li style="color: rgb(255, 255, 255);">Access your account</li>
                <li style="color: rgb(255, 255, 255);">View your purchases</li>
                <li style="color: rgb(255, 255, 255);">Verify your identity</li>
                <li style="color: rgb(255, 255, 255);">Member bonuses</li>
                <span style="font-size:0.85em;"></span>
                <br>
                <span style="font-size:0.85em;"></span>
              </div>
              <p style="font-size:0.6em; margin:0 auto; padding:0;"></p>
            </div>
          </div>
          <div class="col-lg-7 form-section">
            <div class="form-conatiner">
                <h2><img src="./pngs/png1.png" alt="Logo" style="width: 170px; height: 170px;" style="height: 1.5em;"> RENT A SOUND</h2>
                <br><br>
                
                <form action="" method="get">
                  <label for="email">EMAIL</label>
                  <br>
                  <input type="text" id="email" name="email" placeholder="Enter your email address  or username">
                  <br>
                  <label for="password">PASSWORD</label>
                  <br>
                  <input type="text" id="password" name="password" placeholder="Enter your password">
                  <br>
                  <br>
                  
                  <center><button class="button" name="submit"><a style="text-decoration: none; color: white;" href="./index.html">Login</a></button></center>
                  <br>
                    <label for="text">Don't have an account? <a href="http://localhost/website/signin.php">Sign up</a></label>
                </form>
                
                
                </form>
              </div>
          </div>
        </div>
    <?php
    $count = 0;
    $count1 = 0;
    if (isset($_GET['submit'])) {
      $email1 = $_GET['email'];
      $password = $_GET['password'];
      $conn = new mysqli("localhost", "root", "", "rentasound",3306);
      if (!$conn) {
          die("Failed to connect: " . mysqli_connect_error());
      } 
      else {
          $select = $conn->prepare("SELECT * from details where Email = ?");
          $select->bind_param("s", $email1);
          $select->execute();
          $select_result = $select->get_result();
          $data = $select_result->fetch_all(MYSQLI_ASSOC);
          if (!empty($data)) {
              $_SESSION['user-website'] = $data[0]['Username'];
              if ($data[0]['Password'] === $password) {
                  echo "<script>";
                  echo "login1 = true;";
                  echo "let change123 = document.getElementById('login');";
                  echo "let username1 = '" . $data[0]['Username'] . "';";
                  echo "change123.textContent = 'Welcome! ' + username1;";
                  echo "change123.onclick = '';";
                  echo "change123.style = '';";
                  echo "change123.className = 'except';";
                  echo "change123.style.cursor = 'text';";
                  echo "</script>";
              } 
              elseif ($data[0]['Password'] != $password) {
                  echo "<script>";
                  echo "alert('Wrong Password')";
                  echo "</script>";
              } 
              elseif ($data[0]['E_mail'] != $email1) {
                  echo "<script>";
                  echo "alert('Invalid E-mail')";
                  echo "</script>";
              } else {
                  $count1++;
              }
          } 
          else {
              echo "<script>";
              echo "alert('This E-mail is not registered');";
              echo "</script>";
          }
      }
  }
  ?>
  </body>
  </html>