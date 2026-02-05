<?php
add_shortcode('doctor_panel', function () {

    if (!is_user_logged_in() || !current_user_can('doctor')) {
        return 'دسترسی غیرمجاز';
    }

    $doctor_id = get_current_user_id();
    $schedule  = dbs_get_schedule($doctor_id);
    if (!is_array($schedule)) $schedule = [];

    ob_start();
    ?>

    <h2>پنل دکتر</h2>

    <h3>افزودن تایم جدید</h3>

    <form method="post">
        <?php wp_nonce_field('save_schedule', 'schedule_nonce'); ?>

        <label>روز هفته:</label>
        <select name="weekday" required>
            <option value="saturday">شنبه</option>
            <option value="sunday">یکشنبه</option>
            <option value="monday">دوشنبه</option>
            <option value="tuesday">سه‌شنبه</option>
            <option value="wednesday">چهارشنبه</option>
            <option value="thursday">پنجشنبه</option>
            <option value="friday">جمعه</option>
        </select>

        <br><br>

        <label>از ساعت:</label>
        <input type="time" name="start_time" required>

        <label>تا ساعت:</label>
        <input type="time" name="end_time" required>

        <br><br>

        <label>ظرفیت:</label>
        <input type="number" name="capacity" min="1" value="1" required>

        <br><br>

        <button type="submit" name="add_schedule">ذخیره تایم</button>
    </form>

    <hr>

    <h3>تایم‌بندی فعلی</h3>

    <?php if ($schedule): ?>
        <?php foreach ($schedule as $day => $slots): ?>
            <strong><?php echo esc_html($day); ?></strong>
            <ul>
                <?php foreach ($slots as $slot): ?>
                    <li>
                        <?php echo esc_html($slot['start']); ?>
                        -
                        <?php echo esc_html($slot['end']); ?>
                        (ظرفیت: <?php echo esc_html($slot['capacity']); ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    <?php else: ?>
        <p>تایمی ثبت نشده</p>
    <?php endif; ?>

    <?php
    return ob_get_clean();
});
