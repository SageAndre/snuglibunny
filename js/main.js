/* === Mobile Navigation Toggle === */

// 1. Find the button and the navigation menu
const navToggle = document.querySelector('.nav-toggle');
const navMenu = document.querySelector('.nav');

// 2. Add a "click" event listener to the button
if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
        // 3. When clicked, toggle the 'nav-open' class on the menu
        navMenu.classList.toggle('nav-open');
        
        // (Optional) Add a class to the body to prevent scrolling
        document.body.classList.toggle('no-scroll');
    });
}