document.addEventListener("DOMContentLoaded", function () {
    const loginLink = document.querySelector("#loginLink");
    if (loginLink) {
        loginLink.addEventListener('click', function () {
            $('#loginModal').modal('show');
        });
    }

    const navToggle = document.querySelector('.js-custom-toggler');
    if (navToggle) {
    
        navToggle.addEventListener('click', function () {
            const navbar = document.querySelector('.js-navbar');
            navbar.classList.toggle('relative');
            
        });
    }

    window.addEventListener('scroll', function () {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('sticky');
        } else {
            navbar.classList.remove('sticky');
        }
    });
});