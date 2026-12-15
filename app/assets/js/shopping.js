// Product gallery: thumbnails and arrows change the main photo.
const mainImage = document.getElementById('pd-main');
const thumbs = Array.from(document.querySelectorAll('.pd-thumb'));

if (mainImage && thumbs.length > 1) {
    const counter = document.querySelector('.pd-counter');
    let current = 0;

    function show(index) {
        // Wrap around at both ends.
        current = (index + thumbs.length) % thumbs.length;
        mainImage.src = thumbs[current].dataset.src;
        counter.textContent = (current + 1) + ' / ' + thumbs.length;

        thumbs.forEach(function (thumb, i) {
            thumb.setAttribute('aria-pressed', i === current ? 'true' : 'false');
        });
    }

    thumbs.forEach(function (thumb, i) {
        thumb.addEventListener('click', function () { show(i); });
    });

    document.querySelector('.pd-prev').addEventListener('click', function () { show(current - 1); });
    document.querySelector('.pd-next').addEventListener('click', function () { show(current + 1); });
}
