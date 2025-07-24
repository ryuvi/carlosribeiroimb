<style>

    .bg-primary {
        background-color: <?php echo PRIMARY_COLOR; ?> !important;
    }

    .btn-primary {
        background-color: <?php echo PRIMARY_COLOR; ?> !important;
        border-color: <?php echo PRIMARY_COLOR; ?> !important;
        transition: filter 125ms ease-in-out;
        color: <?php echo FONT_SECONDARY; ?> !important;
    }

    .btn-primary:hover {
        filter: brightness(1.25);
    }

    .btn-outline-primary {
        color: <?php echo PRIMARY_COLOR; ?> !important;
        border-color: <?php echo PRIMARY_COLOR; ?> !important;
        transition: all .25s ease-in-out;
    }

    .btn-outline-primary:hover {
        background-color: <?php echo PRIMARY_COLOR; ?> !important;
        color: <?php echo FONT_SECONDARY; ?> !important;
        border-color: <?php echo PRIMARY_COLOR; ?> !important;
    }

    .bg-light {
        background-color: <?php echo FONT_SECONDARY; ?> !important;
    }

    .ver-mais {
        color: <?php echo FONT_PRIMARY; ?> !important;
        text-decoration: underline !important;
        transition: color 125ms ease-in-out;
    }

    .ver-mais:hover {
        color: <?php echo SECONDARY_COLOR; ?> !important;
    }

    .text-primary {
        color: <?php echo PRIMARY_COLOR; ?> !important;
    }

    .text-light {
        color: <?php echo FONT_SECONDARY; ?> !important;
    }

    .text-dark {
        color: <?php echo FONT_PRIMARY; ?> !important;
    }

    .logout {
        transition: color 125ms ease-in-out;
    }

    .logout:hover {
        color: <?php echo FONT_SECONDARY; ?> !important;
    }

    .scroll-wrapper {
        display: flex;
        overflow-x: auto;
        padding-bottom: 8px;
        scroll-behavior: smooth;
        gap: 1rem;
    }

    .scroll-wrapper::-webkit-scrollbar {
        height: 6px;
    }

    .scroll-wrapper::-webkit-scrollbar-track {
        background: transparent;
    }

    .scroll-wrapper::-webkit-scrollbar-thumb {
        background-color: rgba(0, 0, 0, 0.2);
        border-radius: 4px;
    }

    .scroll-wrapper:hover::-webkit-scrollbar-thumb {
        background-color: rgba(0, 0, 0, 0.4);
    }

    .scroll-container {
    display: flex;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding-bottom: 10px;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE 10+ */
}
.scroll-container::-webkit-scrollbar {
    display: none; /* Chrome, Safari */
}

.scroll-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    background-color: rgba(255, 255, 255, 0.8);
    border: none;
    font-size: 1.5rem;
    padding: 0.5rem 0.8rem;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    transition: background-color 0.2s;
}

.scroll-btn:hover {
    background-color: rgba(255, 255, 255, 1);
}

.scroll-btn.left {
    left: -10px;
}

.scroll-btn.right {
    right: -10px;
}

    .card[data-hover-shadow="true"]:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        transition: box-shadow 0.3s ease-in-out, transform 0.1s ease-in-out;
        transform: translateX(2.5px) translateY(2.5px);
    }

    a[data-hover-shadow="true"]:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        transition: box-shadow 0.3s ease-in-out, transform 0.1s ease-in-out;
        transform: translateX(2.5px) translateY(2.5px);
        cursor: pointer;
    }

    .hero-banner {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        display: none;
    }

</style>