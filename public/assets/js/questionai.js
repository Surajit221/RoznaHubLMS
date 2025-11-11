const assignStudentButton = document.getElementById("questionAiBtn");
const designNowPopup = document.getElementById("popupai");
const designNowOverlay = document.getElementById("popSidebarOverlay");

// Function to open the popup and show the overlay
function openDesignNowPopup() {
  designNowPopup.style.display = "block";
  designNowOverlay.style.display = "block";
}

// Function to close the popup and hide the overlay
function closeDesignNowPopup() {
  designNowPopup.style.display = "none";
  designNowOverlay.style.display = "none";
}

// Event listener to open the popup when the button is clicked
assignStudentButton.addEventListener("click", openDesignNowPopup);

// Event listener to close the popup when clicking outside of it
document.addEventListener("click", (event) => {
  if (event.target === designNowOverlay) {
    closeDesignNowPopup();
  }
});

// Prevent closing the popup when clicking inside it
designNowPopup.addEventListener("click", (event) => {
  event.stopPropagation();
});
