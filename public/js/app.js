document.addEventListener("DOMContentLoaded", function () {

    console.log("JS aktif");

    const toggleButton = document.getElementById("menu-toggle");
    const wrapper = document.getElementById("wrapper");

    if (!toggleButton || !wrapper) {
        console.error("Elemen tidak ditemukan");
        return;
    }

    toggleButton.addEventListener("click", function () {
        console.log("Tombol diklik");
        wrapper.classList.toggle("toggled");
    });

});
