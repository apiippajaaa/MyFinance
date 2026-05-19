// resources/js/layout/MainLayout.js

document.addEventListener("DOMContentLoaded", () => {
    console.log("MainLayout.js loaded ✅");

    // Contoh: Tutup sidebar otomatis kalau layar diperbesar ke desktop
    const resizeHandler = () => {
        const isDesktop = window.innerWidth >= 768;
        const sidebar = document.querySelector("[x-data]");
        if (sidebar && isDesktop) {
            sidebar.__x.$data.sidebarOpen = false;
        }
    };

    window.addEventListener("resize", resizeHandler);

    // Contoh: Inisialisasi fitur lain nanti di sini
    // setupCharts();
    // setupDarkModeToggle();
});
