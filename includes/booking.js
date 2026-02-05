jQuery(document).on('click', '.day-btn', function () {

    let date = jQuery(this).data('date');

    jQuery.post(DBS.ajax_url, {
        action: 'dbs_get_slots',
        doctor_id: DBS.doctor_id, 
        date: date,
        nonce: DBS.nonce
    }, function (res) {

        if (!res.success) return;

        let html = '';

        res.data.forEach(slot => {
            let cls = slot.available ? 'slot free' : 'slot full';

            html += `
                <label for="booking_time_${date}_${slot.start}" class="${cls} btn btn-dark  ${slot.available ? '' : 'disabled opacity-50'}">${slot.start}</label>
                <input type="radio" name="time" id="booking_time_${date}_${slot.start}" class="${cls}" ${slot.available ?'hidden' : 'disabled hidden'}
                    data-start="${slot.start}"
                    data-end="${slot.end}"/>
            `;
        });

        jQuery('#time-slots').html(html);
    });
});

let selectedSlot = null;


// انتخاب ساعت
jQuery(document).on('click', '.slot.free', function () {

    console.log(DBS.user_id)

    console.log('clicked slot');
    jQuery('.slot-btn').removeClass('active');
    jQuery(this).addClass('active');

    selectedSlot = {
        start: jQuery(this).data('start'),
        end: jQuery(this).data('end')
    };

    jQuery('#booking-form').prop('disabled', false);
});


jQuery('#booking-form').on('click', function (e) {
    e.preventDefault();
    console.log('here');
    console.log(selectedSlot);
    let date = jQuery('input[name="booking_date"]:checked').val();

    console.log(date);
    if (!selectedSlot || !date) return;

    jQuery.post(DBS.ajax_url, {
        action: 'dbs_add_booking',
        doctor_id: DBS.doctor_id,
        user_id: DBS.user_id,
        date: date,
        start: selectedSlot.start,
        end: selectedSlot.end,
        nonce: DBS.nonce
    }, function (res) {

        if (res.success) {
            alert('نوبت با موفقیت ثبت شد');
            location.reload();
        } else {
            alert('خطا در ثبت نوبت');
        }
    });
});
