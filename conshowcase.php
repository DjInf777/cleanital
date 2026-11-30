<?php
// Check if 'id' is passed in the request
if (isset($_GET['id'])) {
    $serviceId = $_GET['id'];

    // Array of service details (this could be replaced with a database query)
    $services = [
        1 => [
            'title' => 'Floor Cleaning',
            'description' => 'We provide expert floor cleaning services for commercial properties using state-of-the-art equipment.',
            'image' => 'images/floor_cleaning.jpg' // Make sure this path is correct
        ],
        2 => [
            'title' => 'Carpet Cleaning',
            'description' => 'Our carpet cleaning services ensure deep cleaning and sanitation of your commercial carpets.',
            'image' => 'images/carpet_cleaning.jpg'
        ],
        3 => [
            'title' => 'Window Cleaning',
            'description' => 'Professional window cleaning services for streak-free, crystal-clear windows.',
            'image' => 'images/window_cleaning.jpg'
        ]
    ];

    // Check if the service exists
    if (array_key_exists($serviceId, $services)) {
        $service = $services[$serviceId];

        // Output the service details
        echo '<div class="service-detail">';
        echo '<h2>' . htmlspecialchars($service['title']) . '</h2>';
        echo '<img src="' . htmlspecialchars($service['image']) . '" alt="' . htmlspecialchars($service['title']) . '">';
        echo '<p>' . htmlspecialchars($service['description']) . '</p>';
        echo '</div>';
    } else {
        // If the service ID is not found
        echo '<div class="service-detail">';
        echo '<h2>Service Not Found</h2>';
        echo '<p>The service you are looking for does not exist.</p>';
        echo '</div>';
    }
} else {
    // If no ID is provided
    echo '<div class="service-detail">';
    echo '<h2>No Service Selected</h2>';
    echo '<p>Please select a service to see the details.</p>';
    echo '</div>';
}
?>
