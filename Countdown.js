document.addEventListener("DOMContentLoaded", function () {
    const timerContainer = document.getElementById("timer-container");
    const clockElement = document.getElementById("clock");
    const statusElement = document.getElementById("status-message");
  
    // Read target launch timestamp (in milliseconds) passed from PHP
    const launchTimeMs = Number(timerContainer.getAttribute("data-launch-ms"));
  
    function updateCountdown() {
      const nowMs = Date.now();
      const diffMs = launchTimeMs - nowMs;
  
      // Control structure: check if launch time has already passed
      if (diffMs <= 0) {
        clockElement.textContent = "0 Days, 0 Hours, 0 Minutes";
        statusElement.textContent = "Liftoff achieved! The Ares shuttle is currently en route to Mars.";
        return;
      }
  
      // Calculate days, hours, and minutes remaining
      const totalMinutes = Math.floor(diffMs / (1000 * 60));
      const days = Math.floor(totalMinutes / (60 * 24));
      const hours = Math.floor((totalMinutes % (60 * 24)) / 60);
      const minutes = totalMinutes % 60;
  
      // Update the clock text
      clockElement.textContent = days + " Days, " + hours + " Hours, " + minutes + " Minutes";
  
      // Update status message dynamically based on time left
      if (days < 1) {
        statusElement.textContent = "Final boarding call! Report to Launchpad 39A immediately.";
      } else if (days < 7) {
        statusElement.textContent = "Pack your bags! Less than a week remains until departure.";
      } else if (days < 30) {
        statusElement.textContent = "Final pre-flight simulations underway. Confirm your zero-G gear.";
      } else {
        statusElement.textContent = "Mission window scheduled. Plenty of time to complete astronaut training.";
      }
    }
  
    // Run immediately on page load so there is no 1-minute delay
    updateCountdown();
  
    // Update the clock every minute
    setInterval(updateCountdown, 60000);
  });