$(document).ready(function () {

    // Toggle menu mobile (hamburger)
    $('#navToggle').on('click', function () {
        $('#navLinks').toggleClass('active');
    });

    // Tutup menu mobile otomatis saat salah satu link diklik
    $('#navLinks a').on('click', function () {
        $('#navLinks').removeClass('active');
    });

    // Navbar berubah tampilan (lebih solid) saat halaman discroll
    $(window).on('scroll', function () {
        if ($(window).scrollTop() > 10) {
            $('.navbar').addClass('scrolled');
        } else {
            $('.navbar').removeClass('scrolled');
        }
    });

});
