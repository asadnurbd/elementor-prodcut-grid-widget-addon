jQuery(document).ready(function($) {
    $('.custom-product-grid').on('click', '.color-swatch', function() {
        const newImg = $(this).data('img');
        const container = $(this).closest('.product-item');
        container.find('.product-main-img').attr('src', newImg);
    });
});