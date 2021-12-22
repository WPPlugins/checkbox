jQuery(function($) {
    $('input[name=ppo_autocreate]').on('change', function (e) {
        if( $(this).is(":checked") ) {
            $('.skip-receipt-creation').show()
            $('tr.order-statuses').show()
            $('tr.order-statuses select.chosen').chosen({
                width: '300px',
            })
        } else {
            $('tr.order-statuses').hide()
            $('tr.order-statuses select.chosen').chosen('destroy')
            $('tr.order-statuses select.chosen').val('')

            $('.skip-receipt-creation').hide()
            $('td.skip-receipt-creation input[type=radio]').val('')
        }
    })
    if($('input[name=ppo_autocreate]').is(':checked')) {
        $('tr.order-statuses select.chosen').chosen({
            width: '300px',
        })
    }
})