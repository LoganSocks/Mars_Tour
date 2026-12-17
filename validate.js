// Wait for DOM to load
document.addEventListener("DOMContentLoaded", function () {
    // get form elements
  const form = document.getElementById("pilotForm");
//get error text elements
  const errorText = document.getElementById("form-error");
    // add event listener for form submission
  form.addEventListener("submit", function (e) {
    // Collect field values for each user input
    const fullName = document.getElementById("fullName").value.trim();
    const callSign = document.getElementById("callSign").value.trim();
    const flightHours = document.getElementById("flightHours").value.trim();
    const shipType = document.getElementById("shipType").value;
    const gForce = document.getElementById("gForce").value.trim();
    // check if any of the user inputs are blank
    if (!fullName || !callSign || !flightHours || !shipType || !gForce) {
        // do not let the form submit 
      e.preventDefault();
    // display the error message to user
      errorText.textContent = "Please fill out all fields before submitting.";
      return;
    }
    // check if the users flight hours are below 100
    if (Number(flightHours) < 100) {
        // do not let the form submit
      e.preventDefault();
    // display the error message to user
      errorText.textContent = "You must have at least 100 flight hours.";
      return;
    }

    //clear the errors if everything passes
    errorText.textContent = "";
  });
});