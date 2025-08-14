document.addEventListener('DOMContentLoaded', () => {
  let userBox = document.querySelector('.header .header-2 .user-box');
  let navbar = document.querySelector('.header .header-2 .navbar');
  let accountBox = document.querySelector('.header .account-box');

  // Toggle the visibility of userBox and accountBox when user-btn is clicked
  document.querySelector('#user-btn').onclick = () => {
     userBox.classList.toggle('active'); // Toggle userBox visibility
     accountBox.classList.remove('active'); // Ensure accountBox is hidden
     navbar.classList.remove('active'); // Ensure navbar is hidden
  }

  // Toggle the visibility of navbar when menu-btn is clicked
  document.querySelector('#menu-btn').onclick = () => {
     navbar.classList.toggle('active');
     userBox.classList.remove('active'); // Ensure userBox is hidden
     accountBox.classList.remove('active'); // Ensure accountBox is hidden
  }

  // Ensure elements exist before trying to remove or add classes
  window.onscroll = () => {
      if (userBox && navbar && accountBox) {
          userBox.classList.remove('active');
          navbar.classList.remove('active');
          accountBox.classList.remove('active');
      }

      if (window.scrollY > 60) {
          let header = document.querySelector('.header .header-2');
          if (header) {
              header.classList.add('active');
          }
      } else {
          let header = document.querySelector('.header .header-2');
          if (header) {
              header.classList.remove('active');
          }
      }
  }
});

// code for the slides in home.php //

let slideIndex = 0;

document.addEventListener("DOMContentLoaded", () => {
  const slides = document.querySelectorAll(".slide");
  
  // Run slideshow logic only if slides exist
  if (slides.length > 0) {
    showSlides();
    
    document.querySelector(".prev").addEventListener("click", () => changeSlide(-1));
    document.querySelector(".next").addEventListener("click", () => changeSlide(1));
  }
});

function showSlides() {
  const slides = document.querySelectorAll(".slide");
  
  if (slides.length === 0) {
    console.error("No slides found.");
    return; // Stop the function if no slides exist
  }
  
  slides.forEach((slide) => (slide.style.display = "none")); // Hide all slides
  slideIndex++;
  if (slideIndex > slides.length) {
    slideIndex = 1;
  } // Loop back to the first slide
  slides[slideIndex - 1].style.display = "block"; // Show the current slide
  setTimeout(showSlides, 5000); // Change image every 5 seconds
}

function changeSlide(n) {
  const slides = document.querySelectorAll(".slide");
  slides[slideIndex - 1].style.display = "none"; // Hide current slide
  slideIndex += n;
  if (slideIndex > slides.length) {
    slideIndex = 1;
  }
  if (slideIndex < 1) {
    slideIndex = slides.length;
  }
  slides[slideIndex - 1].style.display = "block"; // Show the updated slide
}

// Show the selected recipe image
function showRecipe(image) {
  const displaySection = document.getElementById('recipe-display');
  const recipeImage = document.getElementById('recipe-image');

  // Check if display section and image element exist
  if (displaySection && recipeImage) {
      // Toggle the display section
      if (displaySection.style.display === 'block' && recipeImage.src.includes(image)) {
          displaySection.style.display = 'none'; // Hide if the same image is clicked again
      } else {
          recipeImage.src = `images/${image}`; // Update the image source
          displaySection.style.display = 'block'; // Show the display section
      }
  } else {
      console.error("Recipe display section or image element not found.");
  }
}

// Congratulatory message after user successfully posts something
document.addEventListener('DOMContentLoaded', () => {
  const messageDiv = document.getElementById('message');

  // Ensure the PHP message is passed correctly
  const phpMessage = "<?php echo isset($message) ? addslashes($message) : ''; ?>";

  if (phpMessage.trim()) {
      // Set the message content and make it visible
      messageDiv.innerHTML = `
          <span>${phpMessage}</span>
          <i id="close-message" title="Close">&times;</i>
      `;
      messageDiv.style.display = 'flex';

      // Add event listener to the close button
      const closeButton = document.getElementById('close-message');
      closeButton.addEventListener('click', () => {
          messageDiv.style.display = 'none'; // Hide message on close
      });

      // Auto-hide message after 3 seconds
      setTimeout(() => {
          messageDiv.style.display = 'none'; // Automatically hide the message
      }, 3000);
  }
});

// this handles the button click for the deletion, confirms it, and shows me a message // 
document.addEventListener('DOMContentLoaded', () => {
  const messageDiv = document.getElementById('delete-message');

  // Get the delete message from the data attribute
  const deleteMessage = messageDiv.getAttribute('data-message');

  if (deleteMessage.trim()) {
      messageDiv.innerHTML = `
          <span>${deleteMessage}</span>
          <i id="close-delete-message" title="Close">&times;</i>
      `;
      messageDiv.style.display = 'flex';

      const closeButton = document.getElementById('close-delete-message');
      if (closeButton) {
          closeButton.addEventListener('click', () => {
              messageDiv.style.display = 'none';
          });
      }

      setTimeout(() => {
          messageDiv.style.display = 'none';
      }, 3000);
  }
});


// Check if a comment was successfully added
if (typeof commentSuccess !== 'undefined' && commentSuccess) {
  alert('Comment posted successfully!');
}



// Show the popup
function openPopup(popupId) {
  const popup = document.getElementById(popupId);
  if (popup) {
      popup.style.display = "flex";
  }
}

// Close the popup
function closePopup(popupId) {
  const popup = document.getElementById(popupId);
  if (popup) {
      popup.style.display = "none";
  }
}

// Toggle to show login form inside the popup
function toggleLogin() {
  const loginSection = document.getElementById("login-section");
  const registerForm = loginSection.previousElementSibling;

  registerForm.style.display = "none"; // Hide registration form
  loginSection.style.display = "block"; // Show login form
}

// Toggle back to show the registration form
function toggleRegister() {
  const loginSection = document.getElementById("login-section");
  const registerForm = loginSection.previousElementSibling;

  loginSection.style.display = "none"; // Hide login form
  registerForm.style.display = "block"; // Show registration form
}

// Close popup if clicked outside
window.addEventListener("click", (event) => {
  const popups = document.querySelectorAll(".popup-container");
  popups.forEach((popup) => {
      if (event.target === popup) {
          popup.style.display = "none";
      }
  });
});

//cookie code //
// Select the cookie notification and button
const cookieNotification = document.getElementById("cookie-notification");
const acceptButton = document.getElementById("accept-cookies");

// Check if cookies were previously accepted
if (localStorage.getItem("cookiesAccepted") === "true") {
  cookieNotification.style.display = "none"; // Hide the notification
}

// Add event listener for the "Accept" button
acceptButton.addEventListener("click", () => {
  // Hide the notification
  cookieNotification.style.display = "none";

  // Save the cookie acceptance status in local storage
  localStorage.setItem("cookiesAccepted", "true");
});


