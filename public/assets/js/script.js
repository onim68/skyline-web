// Get the navbar element
const navbar = document.querySelector('.navbar');

// Listen for scroll events
window.addEventListener('scroll', function() {
  console.log("Scroll Position:", window.scrollY); // Debug log for scroll position

  if (window.scrollY > 50) {
    navbar.classList.add('shrink'); // Add the 'shrink' class when scrolling down
    console.log("Shrinking header!"); // Debug log for shrinking
  } else {
    navbar.classList.remove('shrink'); // Remove the 'shrink' class when scrolling back up
    console.log("Header back to normal!"); // Debug log for normal header
  }
});

// Get the navbar element


// Listen for scroll events
window.addEventListener('scroll', function() {
  if (window.scrollY > 50) {
    navbar.classList.add('shrink'); // Add 'shrink' class when scrolling down
  } else {
    navbar.classList.remove('shrink'); // Remove 'shrink' class when scrolling back up
  }
});