<?php
function dbs_get_slots_by_date($doctor_id, $date) {

    $weekday  = strtolower(date('l', strtotime($date)));
    $schedule = dbs_get_schedule($doctor_id);

    if (empty($schedule[$weekday])) {
        return [];
    }

    $slots = $schedule[$weekday];

    foreach ($slots as &$slot) {
        $count = dbs_count_bookings(
            $doctor_id,
            $date,
            $slot['start'],
            $slot['end']
        );

        $slot['available'] = ($count < $slot['capacity']);
    }

    return $slots;
}

add_action('wp_ajax_dbs_get_slots', 'dbs_get_slots_ajax');
add_action('wp_ajax_nopriv_dbs_get_slots', 'dbs_get_slots_ajax');

function dbs_get_slots_ajax() {

    check_ajax_referer('dbs_nonce', 'nonce');

    $doctor_id = intval($_POST['doctor_id'] ?? 0);
    $date      = sanitize_text_field($_POST['date'] ?? '');

    if (!$doctor_id || !$date) {
        wp_send_json_error('invalid_data');
    }

    $slots = dbs_get_slots_by_date($doctor_id, $date);

    wp_send_json_success($slots);
}




add_action('wp_ajax_dbs_add_booking', 'dbs_add_booking_ajax');
add_action('wp_ajax_nopriv_dbs_add_booking', 'dbs_add_booking_ajax');
function dbs_add_booking_ajax() {

    check_ajax_referer('dbs_nonce', 'nonce');

    $doctor_id = intval($_POST['doctor_id']);
    $user_id   = intval($_POST['user_id']);
    $date      = sanitize_text_field($_POST['date']);
    $start     = sanitize_text_field($_POST['start']);
    $end       = sanitize_text_field($_POST['end']);

    if (!$doctor_id || !$date || !$start || !$end) {
        wp_send_json_error('invalid_data');
    }


    $schedule = dbs_get_schedule($doctor_id);
    $weekday  = strtolower(date('l', strtotime($date)));

    $slot = null;
    foreach ($schedule[$weekday] as $s) {
        if ($s['start'] === $start && $s['end'] === $end) {
            $slot = $s;
            break;
        }
    }

    if (!$slot) {
        wp_send_json_error('slot_not_found');
    }

    $count = dbs_count_bookings($doctor_id, $date, $start, $end);

    if ($count >= $slot['capacity']) {
        wp_send_json_error('slot_full');
    }

    // ثبت رزرو
    dbs_add_booking([
        'doctor_id'    => $doctor_id,
        'user_id'      => $user_id,
        'booking_date' => $date,
        'start_time'   => $start,
        'end_time'     => $end,
    ]);

    wp_send_json_success();
}

