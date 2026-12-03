// Filter daftar kartu berdasarkan status
document.querySelectorAll('.filter-chips').forEach(function (box) {
    box.addEventListener('click', function (e) {
        var b = e.target.closest('button');
        if (!b) return;
        box.querySelectorAll('button').forEach(function (x) { x.classList.remove('active'); });
        b.classList.add('active');
        var f = b.dataset.f, any = false;
        document.querySelectorAll('.list-card').forEach(function (c) {
            var show = f === 'all' || c.dataset.status === f;
            c.style.display = show ? '' : 'none';
            if (show) any = true;
        });
        var em = document.getElementById('filter-empty');
        if (em) em.style.display = any ? 'none' : '';
    });
});

// Klik gambar bertanda data-zoom untuk melihatnya dalam ukuran besar
document.addEventListener('click', function (e) {
    var img = e.target.closest('img[data-zoom]');
    if (!img || typeof Swal === 'undefined') return;
    e.preventDefault();
    Swal.fire({
        imageUrl: img.currentSrc || img.src,
        imageAlt: img.alt,
        title: img.dataset.zoom || '',
        width: 'min(900px, 95vw)',
        showConfirmButton: false,
        showCloseButton: true,
        customClass: { image: 'zoom-img' }
    });
});
