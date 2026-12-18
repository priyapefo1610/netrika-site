const menuButton = document.querySelector('.menu-btn');
const menu = document.querySelector('.menu');

menuButton.addEventListener('click', function () {
    menu.classList.toggle('open');
});

const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
let current = 0;

function showSlide(number) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');

    current = number;

    if (current >= slides.length) {
        current = 0;
    }

    if (current < 0) {
        current = slides.length - 1;
    }

    slides[current].classList.add('active');
    dots[current].classList.add('active');
}

function nextSlide() {
    showSlide(current + 1);
}

function previousSlide() {
    showSlide(current - 1);
}

if (slides.length > 0) {
    document.querySelector('.next').addEventListener('click', nextSlide);
    document.querySelector('.prev').addEventListener('click', previousSlide);

    for (let i = 0; i < dots.length; i++) {
        dots[i].addEventListener('click', function () {
            showSlide(i);
        });
    }

    setInterval(nextSlide, 5000);
}

const reviews = document.querySelectorAll('.review');
let currentReview = 0;

function showReview(number) {
    reviews[currentReview].classList.remove('active');
    currentReview = number;

    if (currentReview >= reviews.length) {
        currentReview = 0;
    }

    if (currentReview < 0) {
        currentReview = reviews.length - 1;
    }

    reviews[currentReview].classList.add('active');
}

if (reviews.length > 0) {
    document.querySelector('.review-next').addEventListener('click', function () {
        showReview(currentReview + 1);
    });

    document.querySelector('.review-prev').addEventListener('click', function () {
        showReview(currentReview - 1);
    });
}