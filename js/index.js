 // Wait until the DOM is fully loaded
 document.addEventListener("DOMContentLoaded", function () {
    const header = document.querySelector('.header');

    // Listen to the scroll event
    window.addEventListener('scroll', function () {
        // Add or remove the 'stretched' class based on the scroll position
        if (window.scrollY > 0) {
            header.classList.add('stretched');
        } else {
            header.classList.remove('stretched');
        }
    });
});
