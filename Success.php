<?php
// Capture user input values
// these will be default values
$Full_Name    = isset($_POST["Full_Name"]) ? $_POST["Full_Name"] : "Not provided";
$Call_Sign    = isset($_POST["Call_Sign"]) ? $_POST["Call_Sign"] : "Not provided";
$Flight_Hours = isset($_POST["Flight_Hours"]) ? $_POST["Flight_Hours"] : "0";
$Ship_Type    = isset($_POST["Ship_Type"]) ? $_POST["Ship_Type"] : "Not provided";
$G_Force      = isset($_POST["G_Force"]) ? $_POST["G_Force"] : "0";
?>
<!-- set doctype to html -->
<!DOCTYPE html>
<!-- set language to English -->
<html lang="en">
<head>
  <!-- set meta data for compatibility -->
  <meta charset="UTF-8">
  <!-- set the title -->
  <title>Application Received - Lil Wayne's Mars Tours</title>
  <!-- link to the css file -->
  <link rel="stylesheet" href="Main.css">
</head>
<body>

  <!-- Navigation menu -->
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

  <!-- Main content card container -->
  <main class="container">
    <!-- let the user know their application has been received -->
    <h1>Application Received</h1>
    <p>Thank you, <strong><?php echo htmlspecialchars($Full_Name); ?></strong>. Here is the data we received:</p>
    <ul>
      <!-- set the values to the user input values -->
      <li><strong>Call Sign:</strong> <?php echo htmlspecialchars($Call_Sign); ?></li>
      <!-- display the flight hours -->
      <li><strong>Flight Hours:</strong> <?php echo htmlspecialchars($Flight_Hours); ?></li>
      <!-- display the ship type -->
      <li><strong>Craft Experience:</strong> <?php echo htmlspecialchars($Ship_Type); ?></li>
      <!-- display the max g-force -->
      <li><strong>Max G-Force:</strong> <?php echo htmlspecialchars($G_Force); ?> Gs</li>
    </ul>

    <p>While our flight crew reviews your dossier, check out the <a href="Countdown.php">Countdown to Next Shuttle</a> to see when the next Mars tour blasts off!</p>
  </main>

</body>
</html>