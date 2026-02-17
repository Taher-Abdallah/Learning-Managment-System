<div>
    <a class="common_btn" wire:click.prevent="create" href="#">Add To Cart <i class="far fa-arrow-right"></i></a>
</div>

@push('scripts')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('showSweetAlert', event => {
            // لاحظ استخدام event.detail[0] أو التأكد من المسار
            const data = event.detail[0] ? event.detail[0] : event.detail;

            Swal.fire({
                title: data.title,
                text: data.text,
                icon: data.icon,
                toast: true,
                position: 'top-right',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        });
    </script>
@endpush
