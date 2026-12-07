(function () {
  "use strict";

  var cssUrl = typeof window.cmftAppUrl === "function"
    ? window.cmftAppUrl("frontend/assets/css/common-swiper.css?v=20261012-hero-swiper-1")
    : "/frontend/assets/css/common-swiper.css?v=20261012-hero-swiper-1";
  if (!document.querySelector('link[data-cmft-common-swiper]')) {
    var css = document.createElement("link");
    css.rel = "stylesheet";
    css.href = cssUrl;
    css.setAttribute("data-cmft-common-swiper", "1");
    document.head.appendChild(css);
  }

  function init() {
    if (typeof window.Swiper !== "function") return;

    document.querySelectorAll(".mySwiper").forEach(function (container) {
      var wrapper = container.querySelector(".swiper-wrapper");
      if (!wrapper) return;

      var sourceSlides = Array.prototype.slice.call(wrapper.children).filter(function (slide) {
        return slide.classList.contains("swiper-slide") && !slide.hasAttribute("data-cmft-loop-copy");
      });
      if (!sourceSlides.length || (container.swiper && !container.swiper.destroyed)) return;

      // Swiper 9 needs enough originals to create a stable loop at 3.5+ slides per view.
      if (container.closest(".popular-products-section") && sourceSlides.length < 8) {
        for (var i = sourceSlides.length; wrapper.children.length < 8; i++) {
          var copy = sourceSlides[i % sourceSlides.length].cloneNode(true);
          copy.setAttribute("data-cmft-loop-copy", "1");
          copy.setAttribute("aria-hidden", "true");
          copy.querySelectorAll("a, button").forEach(function (control) {
            control.setAttribute("tabindex", "-1");
          });
          wrapper.appendChild(copy);
        }
      }

      new window.Swiper(container, {
        effect: "coverflow",
        centeredSlides: true,
        autoplay: { delay: 2500, disableOnInteraction: false, pauseOnMouseEnter: true },
        grabCursor: true,
        allowTouchMove: true,
        loop: true,
        slidesPerView: 4,
        mousewheel: { forceToAxis: true, sensitivity: 0.8 },
        coverflowEffect: {
          rotate: 10,
          stretch: 0,
          depth: 350,
          modifier: 1,
          slideShadows: true
        },
        breakpoints: {
          320: { slidesPerView: 2.5, spaceBetween: 10 },
          640: { slidesPerView: 3.5, spaceBetween: 10 },
          1024: { slidesPerView: 3.5, spaceBetween: 10 },
          1200: { slidesPerView: 3.9, spaceBetween: 20 }
        }
      });
    });

    document.querySelectorAll(".testimonals-carousel .swiper-container").forEach(function (container) {
      if (!container.querySelectorAll(".swiper-slide").length || (container.swiper && !container.swiper.destroyed)) return;
      new window.Swiper(container, {
        preloadImages: true,
        slidesPerView: 2,
        loop: true,
        autoplay: true,
        grabCursor: true,
        mousewheel: false,
        pagination: {
          el: container.closest(".testimonals-carousel").querySelector(".testimonial-pagination"),
          clickable: true,
          dynamicBullets: true
        },
        navigation: {
          nextEl: container.closest(".testimonals-carousel").querySelector(".listing-carousel-button-next"),
          prevEl: container.closest(".testimonals-carousel").querySelector(".listing-carousel-button-prev")
        },
        breakpoints: {
          360: { slidesPerView: 1 },
          575: { slidesPerView: 1 },
          640: { slidesPerView: 2 },
          768: { slidesPerView: 2 },
          1024: { slidesPerView: 2 }
        }
      });
    });
  }

  window.cmftInitCommonSwipers = init;
  init();
  var timer;
  new MutationObserver(function () {
    clearTimeout(timer);
    timer = setTimeout(init, 60);
  }).observe(document.body, { childList: true, subtree: true });
})();
