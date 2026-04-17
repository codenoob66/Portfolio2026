// Basic JavaScript for Portfolio Interactivity

document.addEventListener('DOMContentLoaded', () => {
    console.log('Portfolio Loaded Successfully');

    // Smooth Scrolling for navigation links
    const links = document.querySelectorAll('.nav-links a, .btn');
    
    for (const link of links) {
        link.addEventListener('click', smoothScroll);
    }

    function smoothScroll(e) {
        const href = this.getAttribute('href');
        if (href.startsWith('#')) {
            e.preventDefault();
            const targetId = href.substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 70, // Offset for sticky header
                    behavior: 'smooth'
                });
            }
        }
    }
});
