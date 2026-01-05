// public/assets/js/pdp.js

document.addEventListener("DOMContentLoaded", function () {

    const mainImage = document.querySelector(".pdp-main-image img");
    const thumbnails = document.querySelectorAll(".pdp-thumbnails img");

    thumbnails.forEach(function (thumb) {
        thumb.addEventListener("click", function () {

            // Change main image src
            mainImage.src = this.src;

            // Remove active class from all thumbnails
            thumbnails.forEach(function (img) {
                img.classList.remove("active");
            });

            // Add active class to clicked thumbnail
            this.classList.add("active");
        });
    });

});


// PDP Tabs Interaction
const tabButtons = document.querySelectorAll(".tab-btn");
const tabPanels = document.querySelectorAll(".tab-panel");

tabButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {

        // Remove active from all buttons
        tabButtons.forEach(b => b.classList.remove("active"));
        tabPanels.forEach(p => p.classList.remove("active"));

        // Activate clicked tab
        this.classList.add("active");
        const target = this.getAttribute("data-tab");
        document.getElementById(target).classList.add("active");
    });
});
