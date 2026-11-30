// functions/card.js
document.addEventListener('DOMContentLoaded', function() {
    const serviceImages = document.querySelectorAll('.service-image');
    if (!serviceImages || serviceImages.length === 0) {
        return; // no images to bind, so bail early
    }

    serviceImages.forEach(function(image) {
        image.addEventListener('click', function() {
            const serviceId = this.getAttribute('data-service');
            console.log('Service ID clicked:', serviceId);

            loadServiceDetails(serviceId);
        });
    });

    function loadServiceDetails(serviceId) {
        const showcaseContainer = document.querySelector('#conshowcase');
        if (!showcaseContainer) {
            console.error('Error: No element with ID "#conshowcase" found in DOM.');
            return;
        }

        // Show a loading indicator
        showcaseContainer.innerHTML = '<p>Loading service details…</p>';

        // === CHANGE THIS PATH if your PHP moved somewhere else! ===
        const url = `service/serviceDetails.php?serviceId=${encodeURIComponent(serviceId)}`;

        fetch(url)
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                return response.text();
            })
            .then(function(data) {
                console.log('Data fetched:', data);
                showcaseContainer.innerHTML = data;
            })
            .catch(function(error) {
                console.error('Error loading service details:', error);
                showcaseContainer.innerHTML = '<p>Error loading service details. Please try again later.</p>';
            });
    }
});
