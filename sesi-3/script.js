/* ========================================
   PERSONAL PORTFOLIO V2.0
   T. YUSUF HANAFIAH
   ======================================== */

"use strict";

document.addEventListener("DOMContentLoaded", () => {

    /* ========================================
       1. MENU RESPONSIVE
       ======================================== */

    const menuToggle = document.getElementById("menuToggle");
    const menu = document.getElementById("menu");

    function closeMenu() {
        menu.classList.remove("open");
        menuToggle.setAttribute("aria-expanded", "false");
        menuToggle.setAttribute("aria-label", "Buka menu");

        const icon = menuToggle.querySelector("i");

        icon.classList.remove("fa-xmark");
        icon.classList.add("fa-bars");
    }

    menuToggle.addEventListener("click", () => {

        const isOpen = menu.classList.toggle("open");

        menuToggle.setAttribute("aria-expanded", String(isOpen));
        menuToggle.setAttribute(
            "aria-label",
            isOpen ? "Tutup menu" : "Buka menu"
        );

        const icon = menuToggle.querySelector("i");

        icon.classList.toggle("fa-bars", !isOpen);
        icon.classList.toggle("fa-xmark", isOpen);

    });

    menu.querySelectorAll("a").forEach(link => {

        link.addEventListener("click", closeMenu);

    });

    document.addEventListener("click", event => {

        if (
            !menu.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {
            closeMenu();
        }

    });

    document.addEventListener("keydown", event => {

        if (event.key === "Escape") {
            closeMenu();
        }

    });

    const desktop = window.matchMedia("(min-width: 1025px)");

    desktop.addEventListener("change", event => {

        if (event.matches) {
            closeMenu();
        }

    });


    /* ========================================
       2. POPUP TENTANG SAYA
       ======================================== */

    const aboutButton = document.getElementById("aboutButton");
    const popup = document.getElementById("popup");

    aboutButton.addEventListener("click", () => {

        popup.showModal();

    });


    /* ========================================
       3. TAB SKILL DAN ALAT
       ======================================== */

    const tabButtons = document.querySelectorAll(".tab-btn");
    const skillPanels = document.querySelectorAll(".skill-grid");

    tabButtons.forEach(button => {

        button.addEventListener("click", () => {

            const selectedTab = button.dataset.tab;

            tabButtons.forEach(tab => {

                const active = tab === button;

                tab.classList.toggle("active", active);
                tab.setAttribute("aria-pressed", String(active));

            });

            skillPanels.forEach(panel => {

                panel.hidden = panel.id !== selectedTab;

            });

        });

    });


    /* ========================================
       4. FILTER PORTOFOLIO
       ======================================== */

    const filterButtons = document.querySelectorAll(".filter-btn");
    const projects = document.querySelectorAll(".project");

    filterButtons.forEach(button => {

        button.addEventListener("click", () => {

            const selectedFilter = button.dataset.filter;

            filterButtons.forEach(filter => {

                const active = filter === button;

                filter.classList.toggle("active", active);
                filter.setAttribute("aria-pressed", String(active));

            });

            projects.forEach(project => {

                const category = project.dataset.category;

                project.hidden = !(
                    selectedFilter === "semua" ||
                    selectedFilter === category
                );

            });

        });

    });


    /* ========================================
       5. GALERI DESAIN GRAFIS
       ======================================== */

    const designButton = document.getElementById("designButton");
    const designPopup = document.getElementById("designPopup");
    const designGallery = document.getElementById("designGallery");

    /*
       Daftar gambar desain akan diisi
       setelah gambar asli tersedia.
    */

    const designImages = [];

    let designsLoaded = false;

    designButton.addEventListener("click", () => {

        if (!designsLoaded && designImages.length > 0) {

            designGallery.replaceChildren();

            const fragment = document.createDocumentFragment();

            designImages.forEach(item => {

                const image = document.createElement("img");

                image.src = item.src;
                image.alt = item.alt;
                image.loading = "lazy";
                image.decoding = "async";

                fragment.appendChild(image);

            });

            designGallery.appendChild(fragment);

            designsLoaded = true;

        }

        designPopup.showModal();

    });


    /* ========================================
       6. TUTUP POPUP DARI LUAR
       ======================================== */

    [popup, designPopup].forEach(dialog => {

        dialog.addEventListener("click", event => {

            if (event.target !== dialog) {
                return;
            }

            const rect = dialog.getBoundingClientRect();

            const outside =
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom;

            if (outside) {
                dialog.close();
            }

        });

    });


    /* ========================================
       7. ANIMASI GALERI FOTO
       ======================================== */

    const slider = document.getElementById("slider");
    const sliderButton = document.getElementById("sliderButton");

    const motionPreference = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    let userPaused = false;
    let galleryVisible = false;
    let galleryInitialized = false;

    function initializeGallery() {

        if (galleryInitialized) {
            return;
        }

        const originalImages = Array.from(slider.children);
        const fragment = document.createDocumentFragment();

        originalImages.forEach(image => {

            const clone = image.cloneNode(true);

            clone.alt = "";
            clone.setAttribute("aria-hidden", "true");

            fragment.appendChild(clone);

        });

        slider.appendChild(fragment);

        galleryInitialized = true;

    }

    function updateGallery() {

        const reducedMotion = motionPreference.matches;

        const shouldRun =
            galleryVisible &&
            !document.hidden &&
            !userPaused &&
            !reducedMotion;

        slider.classList.toggle("is-ready", shouldRun);

        slider.classList.toggle("paused", !shouldRun);

        sliderButton.disabled = reducedMotion;

        sliderButton.textContent = reducedMotion
            ? "Animasi dinonaktifkan"
            : userPaused
                ? "Jalankan Animasi"
                : "Jeda Animasi";

        sliderButton.setAttribute(
            "aria-pressed",
            String(userPaused || reducedMotion)
        );

    }

    sliderButton.addEventListener("click", () => {

        userPaused = !userPaused;

        updateGallery();

    });

    if ("IntersectionObserver" in window) {

        const galleryObserver = new IntersectionObserver(entries => {

            entries.forEach(entry => {

                galleryVisible = entry.isIntersecting;

                if (galleryVisible && !motionPreference.matches) {
                    initializeGallery();
                }

                updateGallery();

            });

        }, {
            threshold: 0.1
        });

        galleryObserver.observe(
            slider.closest(".slider-container")
        );

    } else {

        galleryVisible = true;

        if (!motionPreference.matches) {
            initializeGallery();
        }

        updateGallery();

    }

    document.addEventListener("visibilitychange", updateGallery);

    motionPreference.addEventListener("change", () => {

        if (!motionPreference.matches && galleryVisible) {
            initializeGallery();
        }

        updateGallery();

    });

    updateGallery();


    /* ========================================
       8. FORMULIR WHATSAPP
       ======================================== */

    const contactForm = document.getElementById("contactForm");

    contactForm.addEventListener("submit", event => {

        event.preventDefault();

        const namaInput = document.getElementById("nama");
        const pesanInput = document.getElementById("pesan");

        const nama = namaInput.value.trim();
        const pesan = pesanInput.value.trim();

        if (!nama || !pesan) {

            alert("Silakan lengkapi nama dan pesan Anda.");

            return;

        }

        const nomorWhatsApp = "6281268649992";

        const isiPesan =
            "Halo, Bapak Yusuf.\n\n" +
            "Nama: " + nama + "\n\n" +
            "Pesan:\n" + pesan + "\n\n" +
            "Dikirim melalui website portofolio.";

        const url =
            "https://wa.me/" +
            nomorWhatsApp +
            "?text=" +
            encodeURIComponent(isiPesan);

        window.open(url, "_blank", "noopener,noreferrer");

    });

});