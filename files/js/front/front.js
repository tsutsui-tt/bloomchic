// FAQ accordion toggle
$('.faq__trigger').on('click', function() {
    const $trigger = $(this);
    const $item = $trigger.closest('.faq__item');
    const $content = $trigger.next('.faq__content');

    $content.slideToggle();
    $trigger.toggleClass('is-open');
    $item.toggleClass('is-open');
});
