<style>
    /* --- Pure Logo Navigation --- */
    .nav-header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        display: flex;
        justify-content: center; /* Logo di tengah, atau ganti 'flex-start' untuk di kiri */
        align-items: center;
        padding: 30px 0;
        z-index: 1000;
        pointer-events: none; /* Agar tidak menghalangi klik pada konten di bawahnya */
    }

    .nav-logo-wrapper {
        pointer-events: auto; /* Logo tetap bisa diklik */
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 12px 25px;
        border-radius: 100px;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .nav-logo-wrapper:hover {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid #c6ff00; /* Aksen Lime saat hover */
        transform: translateY(5px) scale(1.05);
    }

    .nav-brand-img {
        height: 45px; /* Sesuaikan ukuran logo */
        width: auto;
        filter: drop-shadow(0 2px 10px rgba(0,0,0,0.2));
        transition: transform 0.3s ease;
    }

    .nav-logo-wrapper:active {
        transform: scale(0.95);
    }

    @media (max-width: 768px) {
        .nav-header {
            padding: 20px 0;
        }
        .nav-brand-img {
            height: 35px;
        }
    }
</style>

<nav class="nav-header">
    <a href="/" class="nav-logo-wrapper" data-aos="fade-down" data-aos-duration="1200">
        <img src="{{ asset('images/eco.png') }}" alt="Eco Tourism Logo" class="nav-brand-img">
    </a>
</nav>
