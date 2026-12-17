
const menuToggle = document.getElementById("menuToggle");
const navigation = document.getElementById("navigation");

// MEMBUKA MENU MOBILE
menuToggle.addEventListener("click", function () {
    navigation.classList.toggle("show");

    if (navigation.classList.contains("show")) {
        menuToggle.innerHTML = "✕";
    } else {
        menuToggle.innerHTML = "☰";
    }
});

// MENUTUP MENU SETELAH MEMILIH NAVIGASI
document.querySelectorAll(".navigation a").forEach(link => {

    link.addEventListener("click", function () {

        navigation.classList.remove("show");
        menuToggle.innerHTML = "☰";

    });

});

// NAVIGASI AKTIF
document.querySelectorAll('.navigation a[href^="#"]').forEach(link => {

    link.addEventListener("click", function () {

        document.querySelectorAll(".navigation a").forEach(item => {
            item.classList.remove("active");
        });

        this.classList.add("active");

    });

});
