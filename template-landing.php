<?php
/**
 * Template Name: Il Melograno Landing
 */
get_header();

$whatsapp_number = get_theme_mod('whatsapp_number', '393274011138');
$primary_color = get_theme_mod('primary_color', '#e63946');
?>

<style>
  :root {
    --primary-color: <?php echo esc_attr($primary_color); ?>;
  }
  .hero-section {
    background: url('https://source.unsplash.com/1600x900/?restaurant,italian') center/cover no-repeat;
    height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
  }
  .hero-overlay {
    background: rgba(0,0,0,0.5);
    padding: 2rem;
  }
  .menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    padding: 3rem;\  }
  .menu-item {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }
  .map-container {
    height: 400px;
    margin: 2rem 0;
  }
</style>

<!-- Hero Section -->
<section class="hero-section">
  <div class="hero-overlay">
    <h1 style="color: white; font-size: 3.5rem;">Il Melograno</h1>
    <p style="color: white; font-size: 1.5rem; max-width: 600px;">Autentica cucina italiana nel cuore della città</p>
    <a href="https://wa.me/<?php echo esc_attr($whatsapp_number); ?>" class="whatsapp-cta">
      📱 Prenota un tavolo su WhatsApp
    </a>
  </div>
</section>

<!-- Menu Section -->
<section id="menu" style="background: #f8f9fa;">
  <h2 style="text-align: center; padding: 2rem;">Il Nostro Menu</h2>
  <div class="menu-grid">
    <?php for($i=1; $i<=6; $i++): ?>
    <div class="menu-item">
      <img src="https://source.unsplash.com/600x400/?food,italian-<?php echo $i; ?>" alt="Piatto" style="width:100%;">
      <div style="padding: 1rem;">
        <h3>Antipasto Classico</h3>
        <p>Descrizione piatto di esempio</p>
      </div>
    </div>
    <?php endfor; ?>
  </div>
</section>

<!-- Dove Siamo -->
<section id="location" style="padding: 3rem;">
  <h2 style="text-align: center;">Come Arrivare</h2>
  <p style="text-align: center; max-width: 800px; margin: 0 auto 2rem;">
    [Inserire indirizzo completo]<br>
    [Città, CAP]
  </p>
  <div class="map-container">
    <iframe src="https://www.google.com/maps/embed?pb=..." 
            width="100%" height="100%" style="border:0;" allowfullscreen>
    </iframe>
  </div>
</section>

<?php get_footer(); ?>