$(document).ready(function() {
    // Toggle Sidebar
    $('#sidebarToggle').on('click', function() {
        $('#sidebar').addClass('active');
        $('#sidebarOverlay').addClass('active');
    });

    // Close Sidebar on Overlay Click
    $('#sidebarOverlay').on('click', function() {
        $('#sidebar').removeClass('active');
        $(this).removeClass('active');
    });

    // Automatically wrap all table-custom to make them scrollable horizontally on mobile
    $('.table-custom').wrap('<div class="table-responsive"></div>');

    // Submenu Toggle
    $('.submenu-toggle').on('click', function(e) {
        e.preventDefault();
        var target = $(this).data('target');
        $(target).slideToggle(300);
        $(this).find('.bi-chevron-down').toggleClass('rotate-180');
    });
});

// SweetAlert2 Delete Confirmation
function confirmDelete(event, message = 'Yakin ingin menghapus data ini?') {
    event.preventDefault();
    const form = event.target;
    
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'swal2-custom-popup',
            title: 'swal2-custom-title',
            htmlContainer: 'swal2-custom-text',
            confirmButton: 'btn btn-danger px-4 py-2 mx-1 rounded-3',
            cancelButton: 'btn btn-light px-4 py-2 mx-1 rounded-3 border'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
