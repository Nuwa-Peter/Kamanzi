document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const nav = document.querySelector('nav ul');
    const hamburger = document.createElement('button');
    hamburger.innerHTML = '&#9776;';
    hamburger.classList.add('hamburger');
    document.querySelector('header .container').appendChild(hamburger);

    hamburger.addEventListener('click', function() {
        nav.classList.toggle('show');
    });

    // Contact form validation
    const contactForm = document.querySelector('.contact-form form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const message = document.getElementById('message').value;

            if (name === '' || email === '' || message === '') {
                e.preventDefault();
                alert('Please fill in all fields.');
            }
        });
    }
});
