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
