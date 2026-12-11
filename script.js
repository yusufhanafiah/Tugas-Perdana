// Membuka pop-up
function bukaPopup() {
    document.getElementById("popup").showModal();
}

// Menutup pop-up
function tutupPopup() {
    document.getElementById("popup").close();
}

// Mengatur animasi gambar berjalan
function toggleSlider() {
    const slider = document.getElementById("slider");

    if (slider.style.animationPlayState === "paused") {
        slider.style.animationPlayState = "running";
    } else {
        slider.style.animationPlayState = "paused";
    }
}