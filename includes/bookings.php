<?php
function dbs_count_bookings($doctor_id, $date, $start, $end) {
    global $wpdb;
    $table = $wpdb->prefix . 'doctor_bookings';

    return (int) $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table 
             WHERE doctor_id=%d AND booking_date=%s 
             AND start_time=%s AND end_time=%s",
            $doctor_id, $date, $start, $end
        )
    );
}

function dbs_add_booking($data) {
    global $wpdb;
    $table = $wpdb->prefix . 'doctor_bookings';

    return $wpdb->insert($table, $data);
}
