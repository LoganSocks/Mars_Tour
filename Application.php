<!-- Sets doctype to html -->
<!DOCTYPE html>
<!-- sets language to English -->
<html lang="en">
<head>
  <!-- Meta data for browser and readability -->
  <meta charset="UTF-8">
  <!-- title that will be on the browser tab -->
  <title>Apply to Pilot for Lil Wayne's Mars Tours</title>
  <!-- link to the css file (capital M to match Main.css) -->
  <link rel="stylesheet" href="Main.css">
</head>
<body>

  <!-- Navigation Menu -->
  <nav>
    <!-- link to the homepage -->
    <a href="HomePage.php">Home</a>
    <!-- Link to the application page with active highlight -->
    <a href="Application.php" class="active">Pilot Application</a>
    <!-- link to the countdown page -->
    <a href="Countdown.php">Countdown to Next Shuttle</a>
    <!-- Link to login page -->
    <a href="Login.php"> Login</a>
    <!-- link to intranet -->
     <a href="Intranet.php"> Intranet</a>
  </nav>

  <!-- Main content card container -->
  <main class="container">
    <!-- header for the application page -->
    <h1>Mars Pilot Application</h1>
    <!-- container for error messages (lowercase class="error" to match Main.css) -->
    <p id="Form_Error" class="error"></p>

    <!-- Form transfers data to success.php via POST -->
    <form id="Pilot_Form" action="success.php" method="POST">
      <!-- First question -->
      <label for="Full_Name">Full Name:</label>
      <input type="text" id="Full_Name" name="Full_Name">

      <!-- Second question -->
      <label for="Call_Sign">Pilot Call Sign:</label>
      <input type="text" id="Call_Sign" name="Call_Sign">

      <!-- Third question -->
      <label for="Flight_Hours">Total Flight Hours:</label>
      <input type="number" id="Flight_Hours" name="Flight_Hours">

      <!-- Fourth Question -->
      <label for="Ship_Type">Spacecraft Type Experience:</label>
      <select id="Ship_Type" name="Ship_Type">
        <option value="">-- Select an option --</option>
        <option value="Orbital Shuttle">Orbital Shuttle</option>
        <option value="Lunar Lander">Lunar Lander</option>
        <option value="X-Wing">X-Wing</option>
      </select>

      <!-- Fifth Question -->
      <label for="G_Force">Max G-Force Sustained:</label>
      <input type="number" id="G_Force" name="G_Force">

      <!-- This is where the submit button will go -->
      <input type="submit" value="Submit Application">
    </form>
  </main>

  <!-- Link to the javascript (capital V to match Validate.js) -->
  <script src="Validate.js"></script>
</body>
</html>