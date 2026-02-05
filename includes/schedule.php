<?php
function dbs_save_schedule($doctor_id, $schedule) {
    update_user_meta($doctor_id, 'weekly_schedule', $schedule);
}

function dbs_get_schedule($doctor_id) {
    return get_user_meta($doctor_id, 'weekly_schedule', true);
}


add_action('init', function () {

    if (
        isset($_POST['add_schedule']) &&
        isset($_POST['schedule_nonce']) &&
        wp_verify_nonce($_POST['schedule_nonce'], 'save_schedule') &&
        current_user_can('doctor')
    ) {
        $doctor_id = get_current_user_id();

        $weekday = sanitize_text_field($_POST['weekday']);
        $start   = sanitize_text_field($_POST['start_time']);
        $end     = sanitize_text_field($_POST['end_time']);
        $cap     = intval($_POST['capacity']);

        $schedule = dbs_get_schedule($doctor_id);
        if (!is_array($schedule)) $schedule = [];

        if (!isset($schedule[$weekday])) {
            $schedule[$weekday] = [];
        }

        // جلوگیری از تایم تکراری
        foreach ($schedule[$weekday] as $slot) {
            if ($slot['start'] === $start && $slot['end'] === $end) {
                return;
            }
        }

        $schedule[$weekday][] = [
            'start'    => $start,
            'end'      => $end,
            'capacity' => $cap,
        ];

        update_user_meta($doctor_id, 'weekly_schedule', $schedule);

        wp_redirect(add_query_arg('saved', 1, wp_get_referer()));
        exit;
    }
});
