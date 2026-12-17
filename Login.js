// Ensure both userid and password are entered before submitting
document.getElementById("employeeLoginForm").addEventListener("submit", function (e) {
    // get the input for user id and trim whitespace
    const userid = document.getElementById("userid").value.trim();
    // get the password input and trim whitespace
    const password = document.getElementById("password").value.trim();
    // check if eithr the password or username is empty
    if (userid === "" || password === "") {
      e.preventDefault();
    //   if one is empty let the user know they need to put both in
      alert("Please enter a User ID and a Password.");
    }
  });