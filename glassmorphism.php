<?php
/*
 * Plugin Name: Glassmorphism
 * Version:     0.0.1
 * Author:      Kyle Bignell
 * Author URI:  https://kylebignell.co.uk
 */

function add_glassmorphism_css() {
    wp_enqueue_style( 'glassmorphism', plugins_url( 'glassmorphism.css', __FILE__ ));
}
add_action( 'wp_enqueue_scripts', 'add_glassmorphism_css' );
?>