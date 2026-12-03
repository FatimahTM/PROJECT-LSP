@push('scripts')
<script>
    // Pratinjau gambar sebelum diunggah
    document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var img = document.querySelector(input.dataset.preview);
            var file = input.files[0];
            if (!img) return;
            if (file) {
                img.src = URL.createObjectURL(file);
                img.classList.remove('d-none');
            } else {
                img.removeAttribute('src');
                img.classList.add('d-none');
            }
        });
    });
</script>
@endpush
