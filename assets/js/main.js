let currentSlide = 0;
const slides = document.querySelectorAll('.slide');

if (slides.length > 0) {
    setInterval(() => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 3000);
}

const categoryDropdown = document.getElementById("categoryDropdown");
const categoryToggle = document.getElementById("categoryToggle");
const categoryOverlay = document.getElementById("categoryOverlay");

if (categoryDropdown && categoryToggle) {
    categoryToggle.addEventListener("click", function (e) {
        e.stopPropagation();
        categoryDropdown.classList.toggle("active");
    });

    if (categoryOverlay) {
        categoryOverlay.addEventListener("click", function () {
            categoryDropdown.classList.remove("active");
        });
    }

    document.addEventListener("click", function (e) {
        if (!categoryDropdown.contains(e.target)) {
            categoryDropdown.classList.remove("active");
        }
    });
}