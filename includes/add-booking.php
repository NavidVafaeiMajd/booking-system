<?php

function dbs_get_next_7_days() {
    $days = [];

    for ($i = 0; $i < 7; $i++) {
        $timestamp = strtotime("+$i days");

        $days[] = [
            'date'           => date('Y-m-d', $timestamp),      // میلادی (سیستمی)
            'weekday_key'    => strtolower(date('l', $timestamp)), // sunday
            'weekday_label'  => jdate('l', $timestamp),         // شنبه
            'label'          => jdate('j F', $timestamp),       // ۱۴ بهمن
        ];
    }

    return $days;
}



function dbs_day_has_slots($doctor_id, $weekday) {
    $schedule = dbs_get_schedule($doctor_id);
    return !empty($schedule[$weekday]);
}

add_shortcode('booking_panel', function () {

    $doctor_id = get_queried_object()->ID;
    $doctor    = get_user($doctor_id);


    if (!$doctor || !in_array('doctor', $doctor->roles)) {
        return 'دکتر پیدا نشد';
    }

    ob_start();
    ?>

    <h2>دکتر <?php echo esc_html($doctor->display_name); ?></h2>

    <form class="d-flex flex-column align-items-end gap-2" >
    <div class="days">
        <?php foreach (dbs_get_next_7_days() as $day): ?>
            <?php if (!dbs_day_has_slots($doctor_id, $day['weekday_key'])) continue; ?>
            <label for="booking_date_<?php echo esc_attr($day['date']);?>" class="btn btn-primary "><?php echo esc_html($day['weekday_label']); ?><br><?php echo esc_html($day['label']); ?></label>
            <input type="radio" name="booking_date" id="booking_date_<?php echo esc_attr($day['date']); ?>" class="day-btn d-none" value="<?php echo esc_attr($day['date']); ?>"
                data-date="<?php echo esc_attr($day['date']); ?>">
        <?php endforeach; ?>
    </div>

    <div id="time-slots"></div>
                <button type="button" disabled class="btn btn-dark" id="booking-form">رزرو نوبت</button>

    </form>

    <?php
    return ob_get_clean();
});
