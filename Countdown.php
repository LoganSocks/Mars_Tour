<?php
// Set the timezone 
Date_Default_Timezone_Set("America/New_York");
// Set next Mars launch date 
$Launch_Timestamp = strtotime("+1 days 4 hours");
// set current timestap to the time array
$Current_Timestamp = time();
// Calculate difference in seconds and convert to days
$Seconds_Left = $Launch_Timestamp - $Current_Timestamp;
// Set the days left by doing math woth the seconds
$Days_Left = Floor($Seconds_Left / (60 * 60 * 24));
//this loop will get the initial status message
if ($Seconds_Left <= 0) {
    // If there is no time left display the lifotoff message
    $Status_Message = "Liftoff achieved! The Ares shuttle is currently en route to Mars.";
    // Check if there is less than a day left
} elseif ($Days_Left < 1) {
    // If less than a day left display a final warning message
    $Status_Message = "Final boarding call...Get to the shuttle immediately.";
    // Check if there are less than 7 days left
} elseif ($Days_Left < 7) {
    // if so display the week warning message
    $Status_Message = " Less than a week remains until departure.";
    // check if there are less than 30 days left
} elseif ($Days_Left < 30) {
    // display another wanring messgage
    $Status_Message = "Final pre-flight simulations underway.";
} else {
    // if more than 30 days display a mesage for that
    $Status_Message = "Mission window scheduled. Plenty of time to complete astronaut training.";
}
// Format date string for display
$Formatted_Launch_Date = Date("",$Launch_Timestamp);
?>
<!-- set doc to HTML -->
<!DOCTYPE html>
<!-- set language to English -->
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Next Launch Countdown | Lil Wayne's Mars Expeditions</title>
  <link rel="stylesheet" href="Main.css">
</head>
<body>

  <!-- Professional Navigation Menu -->
  <nav class="navbar">
    <a href="Homepage.php" a>
    <!-- navigation panel -->
    <div class="nav-links">
        <!-- link to the homepage -->
      <a href="Homepage.php">Home</a>
      <!-- link to the countdown page -->
      <a href="Countdown.php" class="active">Launch Countdown</a>
      <!-- link to the application page -->
      <a href="Application.php">Pilot Application</a>
      <!-- Link to login page -->
      <a href="Login.php"> Login</a>
      <!-- link to intranet -->
     <a href="Intranet.php"> Intranet</a>
    </div>
  </nav>
  <main class="container">
    <!-- header -->
    <h1>Next Mars Tour Departure</h1>
    <p><strong>Scheduled Launch Window:</strong> <?php echo $Formatted_Launch_Date; ?></p>
    <!-- Container for the countdown clock -->
    <div class="countdown-box" id="timer-container" data-launch-ms="<?php echo $Launch_Timestamp * 1000; ?>">
      <div>TIME REMAINING UNTIL LIFTOFF</div>
      <div class="clock-display" id="clock">Calculating...</div>
    </div>
    <!-- this will hold the messages -->
    <div class="status-banner" id="status-message">
      <?php echo $Status_Message; ?>
    </div>
    <!-- upcoming launches -->
    <h3>Upcoming Tourist Flight Windows</h3>
    <ul>
      <?php
      // Loop through the nect expeditions
      $Seasons = ["Winter Window", "Spring Window", "Autumn Window"];
    // go through the seasons and increment the date by 3 months for each season
      for ($i = 0; $i < count($Seasons); $i++) {
        // get the future date for each season
          $Future_Date = date("F Y", strtotime("+" . (($i + 1) * 3) . " months", $Launch_Timestamp));
        //   display the season and the future date
          echo "<li><strong>" . $Seasons[$i] . ":</strong> " . $Future_Date . "</li>";
      }
      ?>
    </ul>
  </main>
  <script src="Countdown.js"></script>
</body>
</html>