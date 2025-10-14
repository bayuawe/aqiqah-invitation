<style>
    html {
        scroll-behavior: smooth;
    }

    .snap-y {
        scroll-snap-type: y mandatory;
    }

    .snap-start {
        scroll-snap-align: start;
    }

    .nav-link {
        color: white;
        transition: all 0.3s ease;
    }

    .nav-link.active {
        background-color: white;
        color: #3B82F6;
    }

    .nav-link.active svg {
        color: #3B82F6;
    }

    .nav-link:not(.active) {
        color: rgba(255, 255, 255, 0.8);
    }

    .nav-link:hover:not(.active) {
        background-color: rgba(255, 255, 255, 0.1);
    }
</style>
