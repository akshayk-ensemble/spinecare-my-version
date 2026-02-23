var swiperOptions = {
    loop: true,
    freeMode: true,
    autoplay: {
        delay:3000,
        // pauseOnMouseEnter:true,
        disableOnInteraction: false,
    },
    loopAddBlankSlides: true,
    cssMode: true,
    slidesPerView: 1,
    speed:1500,
    grabCursor: true,
    loopAdditionalSlides: 1,
};

var swiper = new Swiper(".swiper-container", swiperOptions);