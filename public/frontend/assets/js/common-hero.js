(function () {
  "use strict";

  var root = document.getElementById("common-hero-root");
  if (!root) {
    window.cmftHeroMarkupReady = Promise.resolve(false);
    return;
  }

  var appUrl = typeof window.cmftAppUrl === "function"
    ? window.cmftAppUrl
    : function (path) { return "/" + String(path).replace(/^\/+/, ""); };

  var heroCss = document.createElement("link");
  heroCss.rel = "stylesheet";
  heroCss.href = appUrl("frontend/assets/css/common-hero.css?v=20261012-hero-swiper-1");
  heroCss.setAttribute("data-cmft-common-hero", "1");
  document.head.appendChild(heroCss);

  window.cmftHeroMarkupReady = fetch(appUrl("common-hero.html"), {
    method: "GET",
    cache: "no-cache"
  }).then(function (response) {
    if (!response.ok) throw new Error("common-hero.html could not be loaded");
    return response.text();
  }).then(function (markup) {
    root.innerHTML = markup;
    if (Array.isArray(window.__cmftPendingHeroSlides)) {
      window.cmftSetHeroSlides(window.__cmftPendingHeroSlides);
      delete window.__cmftPendingHeroSlides;
    }
    return true;
  }).catch(function (error) {
    console.error("COMMON HERO ERROR:", error);
    return false;
  });

  window.cmftSetHeroSlides = function (slides) {
    window.cmftHeroMarkupReady.then(function (loaded) {
      if (!loaded) {
        window.__cmftPendingHeroSlides = slides;
        return;
      }

      var hero = document.getElementById("owl-carousel-one");
      if (!hero) return;

      hero.innerHTML = (Array.isArray(slides) ? slides : []).filter(function (slide) {
        return slide && slide.image;
      }).map(function (slide) {
        var image = String(slide.image);
        if (!/^(https?:)?\/\//i.test(image) && image.charAt(0) !== "/") image = appUrl(image);
        var title = String(slide.title || "").replace(/[&<>"']/g, function (character) {
          return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" }[character];
        });
        var content = '<img alt="' + title + '" class="img-fluid mx-auto shadow-sm" decoding="async" fetchpriority="high" height="500" loading="eager" src="' + image + '" width="1650"/>';
        if (slide.link) {
          var href = String(slide.link);
          if (!/^(https?:)?\/\//i.test(href) && href.charAt(0) !== "/" && href.charAt(0) !== "#") href = appUrl(href);
          content = '<a href="' + href + '" style="display:block">' + content + '</a>';
        }
        return '<div class="item">' + content + '<div class="slide-item-info wow slideInLeft"><div class="slide-item-info-inner slide-animation d-none"><h1 class="slide-title">' + title + '</h1></div></div></div>';
      }).join("");

      if (typeof window.cmftInitHeroCarousel === "function") window.cmftInitHeroCarousel();
    });
  };

  window.cmftInitHeroCarousel = function () {
    var carousel = window.jQuery && window.jQuery("#owl-carousel-one");
    if (!carousel || !carousel.length || !carousel.children(".item").length || carousel.data("owl-init")) return;
    if (!window.jQuery.fn || typeof window.jQuery.fn.owlCarousel !== "function") return;

    carousel.owlCarousel({
      singleItem: true,
      items: 1,
      slideSpeed: 1000,
      pagination: false,
      navigation: true,
      autoPlay: 4500,
      dots: false,
      nav: true,
      navigationText: [
        "<i class='icofont icofont-thin-left'></i>",
        "<i class='icofont icofont-thin-right'></i>"
      ],
      responsiveRefreshRate: 200
    });
    carousel.data("owl-init", true);
  };
})();
