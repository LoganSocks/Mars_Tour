<?php
// start a session
session_start();
$error = "";
// check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // get the user id and password from the POST request
  $userid = trim($_POST["userid"] ?? "");
  $password = trim($_POST["password"] ?? "");
//   check if the user id and password are not empty
  if ($userid !== "" && $password !== "") {
    // Connect to mars_tours in MAMP
    $conn = new mysqli("localhost", "root", "root", "mars_tours", 8889);
    $stmt = $conn->prepare("SELECT full_name, password_hash FROM Employees WHERE userid = ? LIMIT 1");
    $stmt->bind_param("s", $userid);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    // check if the row exists and if the password matches the hash
    if ($row && ($password === $row["password_hash"] || password_verify($password, $row["password_hash"]))) {
      // set session flag on successful login
      $_SESSION["logged_in"] = true;
      $_SESSION["employee_name"] = $row["full_name"];
      header("Location: Intranet.php");
      exit;
    //   if not let the user know the login was incorrect
    } else {
      $error = "Invalid credentials.";
    }
    // if the user id or password is empty let the user know they are required
  } else {
    $error = "User ID and password are required.";
  }
}
?>
<!-- set to html -->
<!DOCTYPE html>
<!-- set language to english -->
<html lang="en">
<head>
  <meta charset="UTF-8">
  <!-- title for the page -->
  <title>Login - Mars Tours</title>
  <!-- link to the css -->
  <link rel="stylesheet" href="Main.css">
  <!-- link to the js -->
  <script src="Login.js" defer></script>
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
  <!-- header fot the login page -->
  <h1>Crew Login</h1>
  <?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <!-- set the form id -->
  <form id="employeeLoginForm" method="POST" action="Login.php">
    <!-- label for userid -->
    <label for="userid">User ID</label>
    <input type="text" id="userid" name="userid">
    <!-- label for password -->
    <label for="password">Password</label>
    <input type="password" id="password" name="password">
    <!-- submit button -->
    <button type="submit">Log In</button>
  </form>
</body>
</html>