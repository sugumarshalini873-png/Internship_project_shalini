// Simple intersection observer to add fade-in animations when scrolling
document.addEventListener('DOMContentLoaded', () => {
    // Check if form exists
    const donateForm = document.getElementById('donateForm');
    if (donateForm) {
        donateForm.addEventListener('submit', function(e) {
            const contact = document.getElementById('contact_number').value;
            // Very basic validation just to show JS usage
            if (contact.length < 5) {
                e.preventDefault();
                alert('Please enter a valid contact number.');
            }
        });
    }

    // Theme Switcher Logic
    const themeSwitch = document.getElementById('themeSwitch');
    if (themeSwitch) {
        const icon = themeSwitch.querySelector('i');
        
        // Check local storage for theme
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-theme');
            if(icon) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        }

        themeSwitch.addEventListener('click', () => {
            document.body.classList.toggle('dark-theme');
            if (document.body.classList.contains('dark-theme')) {
                localStorage.setItem('theme', 'dark');
                if(icon) {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                }
            } else {
                localStorage.setItem('theme', 'light');
                if(icon) {
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                }
            }
        });
    }

    // Animation on scroll
    const cards = document.querySelectorAll('.feature-card');
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = "1";
                entry.target.style.transform = "translateY(0)";
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(30px)";
        card.style.transition = `all 0.5s ease ${index * 0.1}s`;
        observer.observe(card);
    });
});
