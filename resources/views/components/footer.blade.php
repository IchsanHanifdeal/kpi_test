<script>
    function confirmLogout() {
        Swal.fire({
            title: 'Apa anda Yakin?',
            text: "anda akan keluar dari sesi login?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: 'oklch(85% .138 181.071)',
            cancelButtonColor: 'oklch(64% .246 16.439)',
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        });
    }
</script>
<footer class="py-4 px-6 border-t border-base-200 bg-base-100">
    <div class="text-center">
        <span class="text-xs text-base-content/40">
            Copyright © {{ date('Y') }} <span class="font-semibold text-base-content/60">KPI Marketing</span>. All Rights Reserved.
        </span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>