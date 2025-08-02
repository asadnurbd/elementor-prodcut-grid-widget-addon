document.addEventListener('DOMContentLoaded', function () {
    const swatches = document.querySelectorAll('.color-swatch');
    const mainImage = document.getElementById('main-product-image');
//    console.log(mainImage);
    swatches.forEach(swatch => {
        swatch.addEventListener('click', function () {
            const imageUrl = swatch.getAttribute('data-image');
            if (imageUrl) {
                mainImage.setAttribute('src', imageUrl);

                // Highlight selected swatch
                swatches.forEach(s => s.classList.remove('active'));
                swatch.classList.add('active');
            }
        });
    });
});