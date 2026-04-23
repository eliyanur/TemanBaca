$(document).ready(function () {

    /* =========================
       PASSWORD TOGGLE
    ========================= */
    window.togglePassword = function (inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (!input || !icon) return;

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    };

    /* =========================
       DELETE CONFIRM
    ========================= */
    function bindDelete() {
        $('.delete-btn').off('click').on('click', function () {

            const form = $(this).closest('.delete-form');

            Swal.fire({
                title: 'Yakin ingin menghapus data ini?',
                text: "Data akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    }

    /* =========================
       INIT DATATABLE (GLOBAL)
    ========================= */
    function initDataTable(selector) {
        return $(selector).DataTable({
            responsive: false,   // ❌ MATIKAN RESPONSIVE
            scrollX: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            autoWidth: false,

            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                paginate: {
                    previous: "‹",
                    next: "›"
                }
            },

            dom: `
                <"flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4"lf>
                rt
                <"flex flex-col md:flex-row md:items-center md:justify-between mt-4 gap-3"ip>
            `,

            drawCallback: function () {
                bindDelete(); // penting
            }
        });
    }

    // 🔥 INIT SEMUA TABLE
    if ($('.datatable').length) {
        initDataTable('.datatable');
    }

    // 🔥 INIT DELETE PERTAMA
    bindDelete();

});