<?php
/**
 * Plugin Name: Doctor Booking System
 * Description: Weekly doctor booking system with capacity
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

define('DBS_PATH', plugin_dir_path(__FILE__));
define('DBS_URL', plugin_dir_url(__FILE__));


require_once DBS_PATH . 'includes/roles.php';
require_once DBS_PATH . 'includes/database.php';
require_once DBS_PATH . 'includes/schedule.php';
require_once DBS_PATH . 'includes/bookings.php';
require_once DBS_PATH . 'includes/doctor-panel.php';
require_once DBS_PATH . 'includes/add-booking.php';
require_once DBS_PATH . 'includes/api.php';
require_once plugin_dir_path(__FILE__) . 'lib/jdf.php';

register_activation_hook(__FILE__, 'dbs_activate');
function dbs_activate() {
    dbs_create_roles();
    dbs_create_tables();
}

add_action('wp_enqueue_scripts', function () {
    $user_id = get_current_user_id();
    $doctor_id = get_queried_object()->ID;

    wp_enqueue_script(
        'dbs-booking',
        plugin_dir_url(__FILE__) . 'includes/booking.js',
        ['jquery'],
        '1.0',
        true
    );

        // CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
        [],
        '5.3.2'
    );

    // JS (bundle = همراه Popper)
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.2',
        true
    );

    wp_localize_script('dbs-booking', 'DBS', [
        'ajax_url'  => admin_url('admin-ajax.php'),
        'nonce'     => wp_create_nonce('dbs_nonce'),
        'doctor_id' => (int) $doctor_id,
        'user_id'   => (int) $user_id,

    ]);
});
