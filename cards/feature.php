<?php
/**
 * cards/feature.php
 *
 * Default “feature” view when no specific service or company card is selected.
 * Included by index.php when the query string does not match a valid card.
 */
?>
<div class="box-servicecard">
  <!-- 1) Default background image for the feature view -->
  <img
    src="imgs/feat.jpg"
    class="service-image img-fluid"
    alt="Cleanital Feature"
  />

  <!-- 2) Frosted‐glass overlay: title + default description -->
  <div class="showcase-print">
    <h3>Welcome to Cleanital</h3>
    <p>
      Cleanital delivers premier janitorial and facility services across the Carolinas. 
      Click on any tile above to see detailed information about our offerings, or scroll 
      through the carousel to explore our full range of services.
    </p>
  </div>

  <!-- 3) (Optional) Additional prompt inside the same .box-servicecard -->
  <!--
  <div class="feature-details" style="padding: 1rem; color: #000;">
    <h4>Getting Started</h4>
    <p>
      Whether you need daily office cleaning, specialized construction cleanup, 
      or eco-friendly solutions, Cleanital has you covered. Contact us to request a 
      consultation or learn more about our customized service packages.
    </p>
  </div>
  -->
</div>
