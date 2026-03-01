<?php
// Enqueue styles
function il_melograno_child_enqueue_styles() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style'));
}
add_action('wp_enqueue_scripts', 'il_melograno_child_enqueue_styles');

// Theme supports
add_theme_support('custom-logo');
add_theme_support('html5', array('search-form', 'comment-form', 'comment-list'));

// Customizer settings
function il_melograno_customize_register($wp_customize) {
    // WhatsApp settings
    $wp_customize->add_section('whatsapp_section', array(
        'title' => __('WhatsApp Settings', 'il-melograno-child'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('whatsapp_number', array(
        'default' => '393274011138',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('whatsapp_number', array(
        'label' => __('Numero WhatsApp (con prefisso +39)', 'il-melograno-child'),
        'section' => 'whatsapp_section',
        'type' => 'text',
    ));

    // Color settings
    $wp_customize->add_setting('primary_color', array(
        'default' => '#e63946',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label' => __('Primary Color', 'il-melograno-child'),
        'section' => 'colors',
    )));

    // Business details
    $wp_customize->add_section('business_details', array(
        'title' => __('Dettagli Ristorante', 'il-melograno-child'),
        'priority' => 35,
    ));

    $wp_customize->add_setting('business_address', array(
        'default' => 'Via Roma 123',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('business_address', array(
        'label' => __('Indirizzo', 'il-melograno-child'),
        'section' => 'business_details',
    ));

    $wp_customize->add_setting('business_city', array(
        'default' => 'Milano',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('business_city', array(
        'label' => __('Città', 'il-melograno-child'),
        'section' => 'business_details',
    ));

    $wp_customize->add_setting('business_postal_code', array(
        'default' => '20121',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('business_postal_code', array(
        'label' => __('CAP', 'il-melograno-child'),
        'section' => 'business_details',
    ));

    $wp_customize->add_setting('business_phone', array(
        'default' => '+39 02 1234567',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('business_phone', array(
        'label' => __('Telefono', 'il-melograno-child'),
        'section' => 'business_details',
    ));
}
add_action('customize_register', 'il_melograno_customize_register');

// Schema.org markup
function il_melograno_schema_markup() {
    $address = get_theme_mod('business_address', 'Via Roma 123');
    $city = get_theme_mod('business_city', 'Milano');
    $postal_code = get_theme_mod('business_postal_code', '20121');
    $phone = get_theme_mod('business_phone', '+39 02 1234567');

    echo '<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Restaurant",
        "name": "Il Melograno",
        "image": "https://example.com/placeholder-ristorante.jpg",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "' . esc_js($address) . '",
            "addressLocality": "' . esc_js($city) . '",
            "postalCode": "' . esc_js($postal_code) . '",
            "addressCountry": "IT"
        },
        "telephone": "' . esc_js($phone) . '",
        "openingHours": "Lun-Dom 12:00-15:00, 19:00-23:00"
    }
    </script>';
}
add_action('wp_footer', 'il_melograno_schema_markup');