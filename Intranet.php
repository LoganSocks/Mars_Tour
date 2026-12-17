<?php
session_start();
// Block access unless authenticated through Login.php
if (empty($_SESSION["logged_in"])) {
  header("Location: Login.php");
  exit;
}
// logout if requested
if (isset($_GET["logout"])) {
    // destroy the sessing
  session_destroy();
// at the login header
  header("Location: Login.php");
  exit;
}
// This will be the variable that will show the number of people booked for tours
$touristsBooked = 24;
?>
<!-- set it to html -->
<!DOCTYPE html>
<!-- set language to english -->
<html lang="en">
<head>
  <meta charset="UTF-8">
  <!-- title of the page -->
  <title>Employee Intranet - Mars Tours</title>
  <!-- link to the css -->
  <link rel="stylesheet" href="Main.css">
</head>
<body>
  <nav>
    <!-- link to the home page -->
    <a href="HomePage.php">Home</a>
    <!-- link to the application page -->
    <a href="Application.php">Pilot Application</a>
    <!-- link to the countdown page -->
    <a href="Countdown.php">Countdown to Next Shuttle</a>
    <!-- link to login page -->
    <a href="Login.php"> Login</a>
    <!-- link to intranet -->
    <a href="Intranet.php"> Intranet</a>
  </nav>
  <!-- Centered white card container matching Main.css -->
  <div class="container">
    <!-- Intranet header -->
    <h1>Employee Intranet</h1>
    <!-- greet the eployee using their na,me -->
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["employee_name"]); ?></strong>.</p>
    <!-- this will hold the number of tourist booked -->
    <div class="status-banner">
        <!-- display the number of tourist booked -->
      Tourists booked for the next flight: <?php echo $touristsBooked; ?>
    </div>
    <!-- this is where the fake hr links will be -->
    <h2>HR Liability Waivers</h2>
    <!-- text saying were not responsible for stolen spacecraft -->
    <p>Required release forms relieving Lil Wayne's Mars Tours from liability if an employee steals a spacecraft and flies to another planet:</p>
    <ul>
        <!-- links to the waivers -->
      <li><a href="#waiver-stolen-ship">Form HR-404: Release of Liability for Unauthorized Planetary Diversion</a></li>
      <li><a href="#waiver-offworld-route">Form HR-808: Off-World Starship Theft &amp; Non-Mars Destination Waiver</a></li>
    </ul>
  </div>

</body>
</html>