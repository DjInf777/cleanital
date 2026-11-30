// functio /nav.js

document.addEventListener('DOMContentLoaded', function() {
    // Add click event to dropdown links
    document.querySelectorAll('.dropdown > a').forEach(dropdownToggle => {
        dropdownToggle.addEventListener('click', function(event) {
            event.preventDefault();

            const expanded = this.getAttribute('aria-expanded') === 'true' || false;
            this.setAttribute('aria-expanded', !expanded);

            const dropdownMenu = this.nextElementSibling;
            if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
                dropdownMenu.classList.toggle('active');
            }
        });
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
            if (!menu.contains(event.target) && !menu.previousElementSibling.contains(event.target)) {
                menu.classList.remove('active');
                menu.previousElementSibling.setAttribute('aria-expanded', 'false');
            }
        });
    });

    // Responsive menu toggle (Menu / Close text)
    const menuToggle = document.getElementById('menu-icon');
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            const nav = document.querySelector('.nav');
            nav.classList.toggle('responsive');

            const isResponsive = nav.classList.contains('responsive');
            menuToggle.textContent = isResponsive ? 'Close' : 'Menu';

            menuToggle.setAttribute('aria-expanded', isResponsive);
            resetDropdowns();
        });
    }
});

// Reset all dropdown menus when toggling responsive
function resetDropdowns() {
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        menu.classList.remove('active');
        if (menu.previousElementSibling) {
            menu.previousElementSibling.setAttribute('aria-expanded', 'false');
        }
    });
}
