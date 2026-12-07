if (typeof window.cmftAppUrl !== "function") {
  var cmftCustomScript = Array.from(document.scripts).find(function (script) {
    return /\/frontend\/assets\/js\/custom\.js(?:\?|$)/.test(script.src);
  });
  var cmftCustomScriptPath = cmftCustomScript
    ? new URL(cmftCustomScript.src, window.location.href).pathname
    : "";
  var cmftCustomScriptSuffix = "/frontend/assets/js/custom.js";
  window.cmftAppBasePath = cmftCustomScriptPath.endsWith(cmftCustomScriptSuffix)
    ? cmftCustomScriptPath.slice(0, -cmftCustomScriptSuffix.length)
    : "";
  window.cmftAppUrl = function (path) {
    return window.cmftAppBasePath + "/" + String(path).replace(/^\/+/, "");
  };
}

document.body.setAttribute("data-custom-js-loaded","yes");
$(document).ready(function () {
  "use strict";
  // $("body").on("contextmenu", function (e) {
  //     return false;
  // });
  $(document).keydown(function (e) {
    if (
      e.ctrlKey &&
      (e.keyCode === 67 ||
        e.keyCode === 86 ||
        e.keyCode === 85 ||
        e.keyCode === 117)
    ) {
      return false;
    }
    if (e.which === 123) {
      return false;
    }
    if (e.metaKey) {
      return false;
    }
    if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
      return false;
    }
    if (e.ctrlKey && e.shiftKey && e.keyCode == 74) {
      return false;
    }
    if (
      e.keyCode == 83 &&
      (navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey)
    ) {
      return false;
    }
    if (
      e.keyCode == 224 &&
      (navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey)
    ) {
      return false;
    }
    if (e.ctrlKey && e.keyCode == 85) {
      return false;
    }
    if (e.keyCode == 123) {
  return false;
}
  });

  // (function (i, s, o, g, r, a, m) {
  //     i["GoogleAnalyticsObject"] = r;
  //     (i[r] =
  //         i[r] ||
  //         function () {
  //             (i[r].q = i[r].q || []).push(arguments);
  //         }),
  //         (i[r].l = 1 * new Date());
  //     (a = s.createElement(o)), (m = s.getElementsByTagName(o)[0]);
  //     a.async = 1;
  //     a.src = g;
  //     m.parentNode.insertBefore(a, m);
  // })(window, document, "script", "google-analytics/analytics.js", "ga");
  // ga("create", "UA-120909275-1", "auto");
  // ga("send", "pageview");

  var objowlcarousel = $(".owl-carousel-category");
  if (objowlcarousel.length > 0) {
    objowlcarousel.owlCarousel({
      items: 4,
      lazyLoad: true,
      pagination: false,
      loop: true,
      autoPlay: 5000,
      navigation: true,
      stopOnHover: true,
      navigationText: [
        "<i class='icofont icofont-thin-left'></i>",
        "<i class='icofont icofont-thin-right'></i>",
      ],
    });
  }
  var objowlcarousel = $(".owl-carousel-testimonial");
  if (objowlcarousel.length > 0) {
    objowlcarousel.owlCarousel({
      items: 2,
      lazyLoad: true,
      pagination: true,
      loop: true,
      autoPlay: 2000,
      margin: 0,
      navigation: false,
      stopOnHover: true,
      mouseDrag: false,
      slideBy: 2,
      responsive: {
        0: {
          items: 1,
        },
        600: {
          items: 1,
        },
        768: {
          items: 2,
        },
        1000: {
          items: 2,
        },
        1170: {
          items: 2,
        },
      },
      navigationText: [
        "<i class='icofont icofont-thin-left'></i>",
        "<i class='icofont icofont-thin-right'></i>",
      ],
    });
  }

  $('[data-toggle="offcanvas"]').on("click", function () {
    $("body").toggleClass("toggled");
  });

  $(".navbar-nav li.dropdown").on("mouseenter", function () {
    $(this).find(".dropdown-menu").stop(true, true).delay(200).fadeIn(600);
  });

  $(".navbar-nav li.dropdown").on("mouseleave", function () {
    $(this).find(".dropdown-menu").stop(true, true).delay(200).fadeOut(400);
  });

  // $("select").select2();
  $('[data-toggle="tooltip"]').tooltip();

  var sync1 = $("#sync1");
  var sync2 = $("#sync2");

  sync1.owlCarousel({
    singleItem: true,
    items: 1,
    slideSpeed: 1000,
    pagination: false,
    navigation: true,
    autoPlay: 5000,
    dots: false,
    nav: true,
    navigationText: [
      "<i class='icofont icofont-thin-left'></i>",
      "<i class='icofont icofont-thin-right'></i>",
    ],
    afterAction: syncPosition,
    responsiveRefreshRate: 200,
  });

  sync2.owlCarousel({
    items: 5,
    navigation: true,
    dots: false,
    pagination: false,
    nav: true,
    navigationText: [
      "<i class='icofont icofont-thin-left'></i>",
      "<i class='icofont icofont-thin-right'></i>",
    ],
    responsiveRefreshRate: 100,
    afterInit: function (el) {
      el.find(".owl-item").eq(0).addClass("synced");
    },
  });

  function syncPosition(el) {
    var current = this.owl.currentItem;
    $("#sync2")
      .find(".owl-item")
      .removeClass("synced")
      .eq(current)
      .addClass("synced");
    if ($("#sync2").data("owlCarousel") !== undefined) {
      center(current);
    }
  }

  $("#sync2").on("click", ".owl-item", function (e) {
    e.preventDefault();
    var number = $(this).data("owlItem");
    sync1.trigger("owl.goTo", number);
  });

  function center(number) {
    // var sync2visible = sync2.data("owlCarousel").owl.visibleItems;
    var sync2visible = sync2
      .find(".owl-item.active")
      .map(function () {
        return $(this).index();
      })
      .get();

    var num = number;
    var found = false;
    for (var i in sync2visible) {
      if (num === sync2visible[i]) {
        var found = true;
      }
    }
    if (found === false) {
      if (num > sync2visible[sync2visible.length - 1]) {
        sync2.trigger("owl.goTo", num - sync2visible.length + 2);
      } else {
        if (num - 1 === -1) {
          num = 0;
        }
        sync2.trigger("owl.goTo", num);
      }
    } else if (num === sync2visible[sync2visible.length - 1]) {
      sync2.trigger("owl.goTo", sync2visible[1]);
    } else if (num === sync2visible[0]) {
      sync2.trigger("owl.goTo", num - 1);
    }
  }
  // $(".datatabel").DataTable();

  // Start Ajax products search lists ...

  // End Ajax products search lists ...
  // var silder = $(".owl-carousel");
  // silder.owlCarousel({
  //     autoplay: true,
  //     autoplayTimeout: 3000,
  //     autoplayHoverPause: false,
  //     items: 1,
  //     stagePadding: 20,
  //     center: true,
  //     nav: false,
  //     margin: 50,
  //     dots: true,
  //     loop: true,
  //     responsive: {
  //         0: { items: 1 },
  //         480: { items: 2 },
  //         575: { items: 2 },
  //         768: { items: 2 },
  //         991: { items: 3 },
  //         1200: { items: 4 }
  //     }
  // });
});

  void 0;

  // ============================================================
  // DATABASE DRIVEN NAVBAR MEGA MENU
  // ============================================================

  void 0;
  (function () {
    "use strict";

    function navbarAppUrl(path) {
      var normalizedPath = String(path).replace(/^\/+/, "");
      var appBasePath = String(window.cmftAppBasePath || "").replace(/\/+$/, "");

      if (
        appBasePath &&
        ("/" + normalizedPath === appBasePath ||
          ("/" + normalizedPath).indexOf(appBasePath + "/") === 0)
      ) {
        return "/" + normalizedPath;
      }

      if (typeof window.cmftAppUrl === "function") {
        return window.cmftAppUrl(normalizedPath);
      }

      return "/" + normalizedPath;
    }

    function navbarAssetUrl(path) {
      if (!path) {
        return "";
      }

      path = String(path).trim();

      if (/^(https?:)?\/\//i.test(path) || path.indexOf("data:") === 0) {
        return path;
      }

      return navbarAppUrl(path);
    }

    function navbarLinkUrl(path) {
      if (!path) {
        return "#";
      }

      path = String(path).trim();

      if (
        /^(https?:)?\/\//i.test(path) ||
        path.indexOf("#") === 0 ||
        path.indexOf("javascript:") === 0
      ) {
        return path;
      }

      return navbarAppUrl(path);
    }

    function escapeHtml(value) {
      return $("<div>").text(value == null ? "" : value).html();
    }

    function updateProductCardPrices(data) {
      var productsBySlug = Object.create(null);
      var productsByName = Object.create(null);
      var products = [];

      function addProduct(product) {
        if (!product || product.price == null) return;
        var slug = String(product.slug || product.product_slug || product.link || "")
          .split("/").pop().replace(/\.html?$/i, "").toLowerCase();
        var name = String(product.name || product.title || "").trim().toLowerCase().replace(/\s+/g, " ");
        if (slug) productsBySlug[slug] = product;
        if (name) productsByName[name] = product;
        products.push(product);
      }

      [data.all_products, data.popular_products, data.comfort_foam_products,
        data.mattress_products, data.aram_products, data.sleep_time_products]
        .forEach(function (list) { if (Array.isArray(list)) list.forEach(addProduct); });

      if (Array.isArray(data.categories)) {
        data.categories.forEach(function (category) {
          if (Array.isArray(category.products)) category.products.forEach(addProduct);
        });
      }

      var lists = data.lists || {};
      Object.keys(lists).forEach(function (key) {
        if (Array.isArray(lists[key])) lists[key].forEach(function (item) {
          if (item && item.product) addProduct(item.product);
        });
      });

      function formatPrice(value) {
        return "৳ " + new Intl.NumberFormat("en-BD", { maximumFractionDigits: 2 }).format(Number(value));
      }

      // Styles for the discount price + badge (only used inside product cards).
      if (!document.getElementById("cmft-dc-style")) {
        var dcStyle = document.createElement("style");
        dcStyle.id = "cmft-dc-style";
        dcStyle.textContent =
          ".cmft-product-price .cmft-dc-old,.cmft-product-price .cmft-dc-row,.cmft-product-price .cmft-dc-badge,.cmft-product-price .cmft-dc-final{position:static !important;inset:auto !important;transform:none !important;transition:none !important;width:auto !important;height:auto !important;margin:0;padding:0;background:transparent;}" +
          ".cmft-product-price .cmft-dc-old{display:block;color:#999;font-size:12px;font-weight:600;line-height:1.3;text-decoration:line-through;text-align:right;}" +
          ".cmft-product-price .cmft-dc-row{display:flex;align-items:center;justify-content:flex-end;gap:7px;margin-top:2px;}" +
          ".cmft-product-price .cmft-dc-badge{display:inline-block;background:#e53935 !important;color:#fff;font-size:10px;font-weight:700;line-height:1.2;padding:3px 6px !important;border-radius:3px;white-space:nowrap;}" +
          ".cmft-product-price .cmft-dc-final{display:inline-block;color:#d62828;font-size:14px;font-weight:800;white-space:nowrap;}";
        document.head.appendChild(dcStyle);
      }

      function hydrateCards() {
        document.querySelectorAll(".card.list-item, .cmft-pcard").forEach(function (card) {
          if (card.closest(".mega-drop, .common-mega-menu-template")) return;

          var product = null;
          var links = card.querySelectorAll(".img-hover-zoom-n-brightness[href], .cmft-pcard-img[href], .card-body-title a[href], .cmft-pcard-name[href]");
          for (var index = 0; index < links.length && !product; index += 1) {
            try {
              var path = new URL(links[index].getAttribute("href"), window.location.href).pathname;
              var slug = decodeURIComponent(path.split("/").pop() || "").replace(/\.html?$/i, "").toLowerCase();
              product = productsBySlug[slug] || null;
            } catch (error) {}
          }

          if (!product) {
            var title = card.querySelector(".card-body-title h6, .cmft-pcard-name, .card-title");
            var titleKey = title ? title.textContent.trim().toLowerCase().replace(/\s+/g, " ") : "";
            product = productsByName[titleKey] || null;
          }
          if (!product) return;

          var price = card.querySelector(".cmft-product-price");
          if (!price) {
            price = document.createElement("div");
            price.className = "cmft-product-price";
            var titleContainer = card.querySelector(".card-body-title, .cmft-pcard-name");
            if (titleContainer) titleContainer.insertAdjacentElement("afterend", price);
            else return;
          }
          var originalValue = Number(product.price);
          var discount = Math.min(100, Math.max(0, Number(product.discount_percentage) || 0));
          var finalValue = Math.round(originalValue * (1 - discount / 100) * 100) / 100;

          // Page already printed its own discount markup (homepage explore cards):
          // keep that markup and only keep the shown price equal to the sale price.
          if (price.closest(".cmft-product-price-wrapper")) {
            var wrappedPrice = formatPrice(discount > 0 ? finalValue : originalValue);
            if (price.textContent.trim() !== wrappedPrice) price.textContent = wrappedPrice;
            return;
          }

          if (discount > 0 && Number.isFinite(originalValue)) {
            var renderKey = originalValue + "|" + discount;
            if (price.getAttribute("data-cmft-dc-key") === renderKey && price.querySelector(".cmft-dc-final")) return;

            var discountLabel = Number.isInteger(discount)
              ? String(discount)
              : discount.toFixed(2).replace(/\.?0+$/, "");

            price.setAttribute("data-cmft-dc-key", renderKey);
            price.textContent = "";

            var oldEl = document.createElement("div");
            oldEl.className = "cmft-dc-old";
            oldEl.textContent = formatPrice(originalValue);

            var rowEl = document.createElement("div");
            rowEl.className = "cmft-dc-row";

            var badgeEl = document.createElement("div");
            badgeEl.className = "cmft-dc-badge";
            badgeEl.textContent = discountLabel + "% OFF";

            var finalEl = document.createElement("div");
            finalEl.className = "cmft-dc-final";
            finalEl.textContent = formatPrice(finalValue);

            rowEl.appendChild(badgeEl);
            rowEl.appendChild(finalEl);
            price.appendChild(oldEl);
            price.appendChild(rowEl);
            return;
          }

          price.removeAttribute("data-cmft-dc-key");
          var formattedPrice = formatPrice(product.price);
          if (price.textContent !== formattedPrice) price.textContent = formattedPrice;
        });
      }

      hydrateCards();
      if (!window.cmftProductPriceObserver) {
        window.cmftProductPriceObserver = new MutationObserver(hydrateCards);
        window.cmftProductPriceObserver.observe(document.body, { childList: true, subtree: true });
      }
    }

    // Every navbar category brings its own product cards (max 6) from /site-content.
    function getNavbarProducts(category) {
      return category && Array.isArray(category.products)
        ? category.products.slice(0, 6)
        : [];
    }

    function createMegaMenuCard(item) {
      var title = escapeHtml(item.title || "");
      var image = navbarAssetUrl(item.image || "");
      var link = navbarLinkUrl(item.link || "#");

      return (
        '<div class="col-lg-2 col-md-2 mb-3">' +
          '<div class="card bg-white rounded shadow-sm p-2" style="min-height: 287px;">' +
            '<img class="img-fluid bg-light" ' +
              'src="' + escapeHtml(image) + '" ' +
              'alt="' + title + '">' +
            '<div class="card-body p-0 card-body-content">' +
              '<h6 class="card-title text-center mt-3 mb-2" ' +
                'style="font-size: 12px; min-height: 30px;">' +
                '<strong>' + title + '</strong>' +
              '</h6>' +
              '<div class="d-flex justify-content-end align-items-center">' +
                '<p class="mb-0 text-dark mr-3 d-none">' +
(item.price ? '৳' + escapeHtml(String(item.price)) : '') +
                '</p>' +
                '<a class="btn btn-sm btn-outline-primary" ' +
                  'href="' + escapeHtml(link) + '">Explore</a>' +
              '</div>' +
            '</div>' +
          '</div>' +
        '</div>'
      );
    }
    function updateMegaMenu(category, menuIndex, data) {
      var megaMenus = $(".mega-drop");

      if (
        !megaMenus.length ||
        !megaMenus.eq(menuIndex).length ||
        !data ||
        !data.menus
      ) {
        return;
      }

      var megaMenu = megaMenus.eq(menuIndex);

      var navbarName = escapeHtml(
        category.navbar_name || category.name || ""
      );

      var navLink = megaMenu
        .closest(".mega-drop-main")
        .children(".nav-link");

      navLink.text(navbarName);

      var title = megaMenu.find(".mega-title").first();

      if (title.length) {
        title.text(navbarName);
      }

      var productRows = megaMenu.find(
        ".mega-list > .row.justify-content-center"
      );

      if (!productRows.length) {
        return;
      }

      var productRow = productRows.first();

      var items = getNavbarProducts(category);

      var html = "";

      items.forEach(function (item) {
        html += createMegaMenuCard(item);
      });

      productRow.html(html);
      productRow.find("img").on("error", function () {
        this.onerror = null;
        this.src = navbarAssetUrl("images/logo.jpg");
      });

      var viewAllLink = megaMenu.find(".mega-menu-button a").first();

      if (viewAllLink.length && category.slug) {
        viewAllLink.attr(
          "href",
          navbarAppUrl("product/all-products.html?category=") +
            encodeURIComponent(category.slug)
        );
      }
    }

    window.updateMegaMenus = function(data) {
      void 0;

      if (!data || !Array.isArray(data.categories)) {
        console.warn("MEGA DEBUG: categories missing");
        return;
      }

      var nav = document.querySelector(".main-nav-left");

      if (!nav) {
        console.warn("MEGA DEBUG: main nav missing");
        return;
      }

      var aboutItem = Array.from(
        nav.querySelectorAll(":scope > .nav-item")
      ).find(function (item) {
        return !!item.querySelector("a[href*='about-us']");
      });

      /*
       * Remove existing visible mega menus first.
       * Keep the hidden common template untouched.
       */
      nav.querySelectorAll(
        ":scope > .mega-drop-main"
      ).forEach(function (item) {
        item.remove();
      });

      data.categories.slice(0, 4).forEach(function (category, index) {

        void 0;

        var sourceMenu = document.querySelector(
          ".common-mega-menu-template .mega-drop-main[data-menu-index='" +
          index +
          "']"
        );

        if (!sourceMenu) {
          console.warn("SOURCE MENU NOT FOUND", index);
          return;
        }

        var menu = sourceMenu.cloneNode(true);

        menu.setAttribute("data-common-mega", "1");

        menu.querySelectorAll("a[href]").forEach(function (link) {
          link.href = navbarLinkUrl(link.getAttribute("href"));
        });

        var navbarName =
          category.navbar_name ||
          category.name ||
          "";

        var menuLink = menu.querySelector(".nav-link");

        if (menuLink) {
          menuLink.textContent = navbarName;
          menuLink.removeAttribute("id");
        }

        var megaDrop = menu.querySelector(".mega-drop");

        if (!megaDrop) {
          console.warn("MEGA DROP NOT FOUND", index);
          return;
        }

        var megaTitle = megaDrop.querySelector(".mega-title");

        if (megaTitle) {
          megaTitle.textContent = navbarName;
        }

        /*
         * Insert maximum 6 products.
         */
        var productRow = megaDrop.querySelector(
          ".mega-list > .row.justify-content-center"
        );

        var products = getNavbarProducts(category);

        if (productRow) {
          productRow.innerHTML = products.length
            ? products.map(createMegaMenuCard).join("")
            : '<div class="col-12 text-white py-3">No products available.</div>';

          productRow.querySelectorAll("img").forEach(function (image) {
            image.onerror = function () {
              this.onerror = null;
              this.src = navbarAssetUrl("images/logo.jpg");
            };
          });
        }

        menu.querySelectorAll("img[data-navbar-src], img[src]").forEach(function (image) {
          var imagePath = image.getAttribute("data-navbar-src") || image.getAttribute("src");
          image.removeAttribute("data-navbar-src");
          image.src = navbarAssetUrl(imagePath);
          image.onerror = function () {
            this.onerror = null;
            this.src = navbarAssetUrl("images/logo.jpg");
          };
        });

        /*
         * View All.
         */
        var viewAll = megaDrop.querySelector(
          ".mega-menu-button a"
        );

        if (viewAll && category.slug) {
          viewAll.href =
            navbarAppUrl("product/all-products.html?category=") +
            encodeURIComponent(category.slug);
        }

        /*
         * Hover.
         */
        menu.addEventListener("mouseenter", function () {
          megaDrop.style.display = "block";
        });

        menu.addEventListener("mouseleave", function () {
          megaDrop.style.display = "none";
        });

        /*
         * Insert before ABOUT.
         */
        if (aboutItem) {
          nav.insertBefore(menu, aboutItem);
        } else {
          nav.appendChild(menu);
        }

        void 0;
      });

      void 0;
    }
    function updateSimpleNavbarLinks(data) {
      if (!data || !Array.isArray(data.navbar_links)) {
        return;
      }

      var links = data.navbar_links;

      links.forEach(function (item) {
        if (!item || !item.menu || !item.link) {
          return;
        }

        var menuName = String(item.menu).trim().toLowerCase();
        // Keep Contact pointed at the storefront contact page even when an
        // older database navbar entry contains a stale or malformed URL.
        var linkUrl = menuName === "contact"
          ? navbarLinkUrl("pages/contact-us.html")
          : navbarLinkUrl(item.link);

        /*
         * Update every matching desktop/top/mobile navbar link.
         * Existing HTML/design remains unchanged.
         */
        var selectors = [];

        if (menuName === "contact") {
          selectors = [
            "a[href*='contact-us']",
            "a[href*='contact.html']"
          ];
        } else if (menuName === "about") {
          selectors = [
            "a[href*='about-us']",
            "a[href*='about.html']"
          ];
        }

        selectors.forEach(function (selector) {
          document.querySelectorAll(selector).forEach(function (link) {
            link.setAttribute("href", linkUrl);
          });
        });
      });

      void 0;
    }
    function updateMobileNavbar(data) {
      if (!data || !Array.isArray(data.categories)) {
        return;
      }

      var mainNav = $("#main-nav");
      var firstNav = mainNav.find(".first-nav").first();

      if (!firstNav.length) {
        return;
      }

      var aboutItem = firstNav.children("li.about_us").filter(function () {
        return $(this).find("a[href*='about-us']").length > 0;
      }).first();

      /*
       * Remove existing static category items.
       */
      firstNav.children("li").not(".search, .home, .about_us").remove();

      /*
       * Build mobile categories from database.
       */
      data.categories.forEach(function (category) {
        if (!category || !category.slug) {
          return;
        }

        var navbarName = category.navbar_name || category.name || "";

        var categoryItem = $("<li></li>");
        var categoryLink = $("<a></a>")
          .attr("href", "#")
          .text(navbarName);

        categoryItem.append(categoryLink);
        var products = getNavbarProducts(category);

        if (products.length) {
          var productList = $("<ul></ul>");

          products.forEach(function (product) {
            if (!product) {
              return;
            }

            var title = product.title || "Product";
            var link = product.link || "#";

            var productItem = $("<li></li>");
            var productLink = $("<a></a>")
              .attr("href", navbarLinkUrl(link))
              .text(title);

            productItem.append(productLink);
            productList.append(productItem);
          });

          categoryItem.append(productList);
        }

        if (aboutItem.length) {
          categoryItem.insertBefore(aboutItem);
        } else {
          firstNav.append(categoryItem);
        }
      });

      if (typeof window.refreshMobileNavbar === "function") {
        window.refreshMobileNavbar();
      }
    }

  /*
   * COMMON NAVBAR
   * Index #navbarTop is the single source of truth.
   * Every non-index page receives the same navbar structure.
   */
    void 0;
  window.loadCommonNavbar = function () {

    // Contact must navigate to the contact page; never treat it as a phone link.
    if (!window.cmftContactLinkHandlerBound) {
      document.addEventListener("click", function (event) {
        var contactLink = event.target.closest("a.cmft-contact-link");
        if (!contactLink) return;

        event.preventDefault();
        window.location.assign(navbarLinkUrl("pages/contact-us.html"));
      });
      window.cmftContactLinkHandlerBound = true;
    }

    /*
     * COMMON NAVBAR
     * Index #navbarTop + #main-nav are the single source of truth.
     * Every page receives the same desktop and mobile navbar structure.
     */
   return loadCommonVisualScript("frontend/assets/js/hc-offcanvas-nav0235.js").then(function () {

  if (typeof $.fn.hcOffcanvasNav !== "function") {
    throw new Error("HC Offcanvas plugin failed to load.");
  }

  return fetch(navbarAppUrl("common-navbar.html"), {
    method: "GET",
    cache: "no-cache"
  });

})
  .then(function (response) {
        if (!response.ok) {
          throw new Error("common-navbar.html could not be loaded");
        }

        return response.text();
      })
      .then(function (navbarHtml) {

        var parser = new DOMParser();

        var doc = parser.parseFromString(
          navbarHtml,
          "text/html"
        );

        doc.querySelectorAll("style").forEach(function (sourceStyle) {
          if (sourceStyle.id && document.getElementById(sourceStyle.id)) return;
          document.head.appendChild(sourceStyle.cloneNode(true));
        });

        var commonTopHeader = doc.querySelector("#commonTopHeader");
        var commonNavbar = doc.querySelector("#navbarTop");
        var commonMobileNav = doc.querySelector("#main-nav");

        if (!commonTopHeader) {
          throw new Error(
            "Common top header #commonTopHeader was not found"
          );
        }

        if (!commonNavbar) {
          throw new Error(
            "Common navbar #navbarTop was not found"
          );
        }

        if (!commonMobileNav) {
          throw new Error(
            "Common mobile navbar #main-nav was not found"
          );
        }

        [commonTopHeader, commonNavbar, commonMobileNav].forEach(function (section) {
          section.querySelectorAll("img[src]").forEach(function (image) {
            image.src = navbarAssetUrl(image.getAttribute("src"));
            image.onerror = function () {
              this.onerror = null;
              this.src = navbarAssetUrl("images/logo.jpg");
            };
          });

          section.querySelectorAll("a[href]").forEach(function (link) {
            link.href = navbarLinkUrl(link.getAttribute("href"));
          });
        });

        /*
         * Remove existing desktop navbar.
         */
        document.querySelectorAll("#commonTopHeader").forEach(function (item) {
          item.remove();
        });

        document.querySelectorAll(".top-header").forEach(function (item) {
          item.remove();
        });

        document.querySelectorAll("#navbarTop").forEach(function (item) {
          item.remove();
        });

        /*
         * Remove old desktop navbar wrappers.
         */
        document.querySelectorAll(
          ".main-nav:not(#navbarTop)"
        ).forEach(function (item) {
          item.remove();
        });

        /*
         * Remove existing original mobile navbar.
         */
        document.querySelectorAll("#main-nav").forEach(function (item) {
          item.remove();
        });

        /*
         * Remove generated HC offcanvas navigation.
         */
        document.querySelectorAll(
          "nav.hc-offcanvas-nav"
        ).forEach(function (item) {
          item.remove();
        });

        document.querySelectorAll(
          ".hc-offcanvas-overlay"
        ).forEach(function (item) {
          item.remove();
        });

        /*
         * Insert the exact Index desktop navbar.
         */
        document.body.insertBefore(
          commonTopHeader,
          document.body.firstChild
        );

        document.body.insertBefore(
          commonNavbar,
          commonTopHeader.nextSibling
        );

        /*
         * Insert the exact Index mobile source immediately
         * after the desktop navbar.
         */
        document.body.insertBefore(
          commonMobileNav,
          commonNavbar.nextSibling
        );
/*
 * Product Details navbar layout, typography
 * and top header position fix.
 * Only affects desktop Product Details pages.
 */
if (
    window.location.pathname.toLowerCase().startsWith("/product/") &&
    window.innerWidth >= 992
) {
    // =====================================
    // 1. Desktop Navbar spacing fix
    // =====================================

    const container = document.querySelector(
        "#navbarTop .navbar .container"
    );

    const profile = document.querySelector(
        "#navbarTop .profile-nav-right"
    );

    if (container && profile) {
        container.style.setProperty(
            "padding-right",
            "64px",
            "important"
        );

        profile.style.setProperty(
            "margin-left",
            "92.8px",
            "important"
        );

        profile.style.setProperty(
            "flex-shrink",
            "0",
            "important"
        );
    }

    // =====================================
    // 2. Navbar typography fix
    // =====================================

    const navbarLinks = document.querySelectorAll(
        "#navbarTop .main-nav-left .nav-link"
    );

    const profileLinks = document.querySelectorAll(
        "#navbarTop .profile-nav-right .nav-link"
    );

    navbarLinks.forEach(link => {
        link.style.setProperty(
            "font-family",
            "Roboto, sans-serif",
            "important"
        );

        link.style.setProperty(
            "text-transform",
            "none",
            "important"
        );
    });

    profileLinks.forEach(link => {
        link.style.setProperty(
            "font-family",
            "Roboto, sans-serif",
            "important"
        );

        link.style.setProperty(
            "text-transform",
            "none",
            "important"
        );
    });

    // =====================================
    // 3. Top Header position fix
    // =====================================

    const topHeaderContainer = document.querySelector(
        "#commonTopHeader .container"
    );

    if (topHeaderContainer) {
        topHeaderContainer.style.setProperty(
            "max-width",
            "1320px",
            "important"
        );

        topHeaderContainer.style.setProperty(
            "width",
            "100%",
            "important"
        );

        topHeaderContainer.style.setProperty(
            "margin-left",
            "auto",
            "important"
        );

        topHeaderContainer.style.setProperty(
            "margin-right",
            "auto",
            "important"
        );
        topHeaderContainer.style.setProperty(
    "position",
    "relative",
    "important"
);

topHeaderContainer.style.setProperty(
    "left",
    "-4px",
    "important"
);
    }
}
        function initCmftAccountMenu() {

          const navLink = document.getElementById('cmft-auth-nav-link');
          const menu = document.getElementById('cmft-account-menu');
          const navItem = document.querySelector('.cmft-account-nav-item');

          if (!navLink || !menu || !navItem) {
            console.warn('CMFT ACCOUNT MENU: ELEMENT NOT FOUND');
            return;
          }

          navItem.style.position = 'relative';

          menu.style.position = 'absolute';
          menu.style.top = '100%';
          menu.style.right = '0';
          menu.style.left = 'auto';
          menu.style.width = '220px';
          menu.style.minWidth = '220px';
          menu.style.height = 'auto';
          menu.style.background = '#fff';
          menu.style.border = '1px solid #e5e5e5';
          menu.style.boxShadow = '0 5px 18px rgba(0,0,0,0.12)';
          menu.style.zIndex = '9999999';
          menu.style.padding = '6px 0';
          menu.style.boxSizing = 'border-box';
          menu.style.visibility = 'visible';
          menu.style.opacity = '1';
          menu.style.display = 'none';

          menu.querySelectorAll(':scope > a').forEach(function(link) {

            link.style.setProperty('display', 'flex', 'important');
            link.style.setProperty('align-items', 'center', 'important');
            link.style.setProperty('gap', '10px', 'important');
            link.style.setProperty('width', '100%', 'important');
            link.style.setProperty('min-height', '42px', 'important');
            link.style.setProperty('box-sizing', 'border-box', 'important');
            link.style.setProperty('padding', '10px 16px', 'important');
            link.style.setProperty('margin', '0', 'important');
            link.style.setProperty('color', '#333', 'important');
            link.style.setProperty('background', '#fff', 'important');
            link.style.setProperty('text-decoration', 'none', 'important');
            link.style.setProperty('white-space', 'nowrap', 'important');
            link.style.setProperty('line-height', '1.4', 'important');
            link.style.setProperty('float', 'none', 'important');
            link.style.setProperty('clear', 'both', 'important');

          });

          const divider = menu.querySelector('.cmft-account-menu-divider');

          if (divider) {
            divider.style.display = 'block';
            divider.style.width = '100%';
            divider.style.height = '1px';
            divider.style.background = '#e5e5e5';
            divider.style.margin = '5px 0';
          }

          menu.addEventListener('click', function(event) {
            event.stopPropagation();
          });

          if (!window.__cmftAccountOutsideClickBound) {

            document.addEventListener('click', function(event) {

              const currentNav = document.getElementById('cmft-auth-nav-link');
              const currentMenu = document.getElementById('cmft-account-menu');

              if (!currentNav || !currentMenu) return;

              if (
                !currentNav.contains(event.target) &&
                !currentMenu.contains(event.target)
              ) {
                currentMenu.style.display = 'none';
                currentMenu.classList.remove('show');
              }

            });

            window.__cmftAccountOutsideClickBound = true;
          }

          const logout = document.getElementById('cmft-navbar-logout');

          if (logout && !logout.dataset.cmftBound) {

            logout.dataset.cmftBound = '1';

            logout.addEventListener('click', async function(event) {

              event.preventDefault();
              event.stopPropagation();

              try {

                await fetch(navbarAppUrl('auth/logout'), {
                  method: 'POST',
                  credentials: 'same-origin',
                  headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                  }
                });

              } catch (error) {

                console.error('CMFT LOGOUT ERROR:', error);

              }

              window.location.href = navbarAppUrl('index.html');

            });

          }

        }
        window.loadLoggedInUser = async function() {
          const navText = document.getElementById('cmft-auth-nav-text');
          const navLink = document.getElementById('cmft-auth-nav-link');
          const adminReturn = document.getElementById('cmft-admin-return-nav');

          if (!navText || !navLink) return;

          try {
            const res = await fetch(navbarAppUrl('auth/me'), {
              method: 'GET',
              headers: { 'Accept': 'application/json' },
              credentials: 'same-origin'
            });

            if (!res.ok) {
              if (adminReturn) adminReturn.style.display = 'none';
              navText.textContent = 'Sign Up';
              navText.style.visibility = 'visible';
              navLink.setAttribute('href', '#');
              navLink.removeAttribute('data-target');
              navLink.removeAttribute('data-toggle');
              return;
            }

            const user = await res.json();
            if (adminReturn) adminReturn.style.display = user && user.is_admin ? '' : 'none';

            if (user && user.name) {
              navText.textContent = user.name;
      navText.style.visibility = 'visible';
              navLink.removeAttribute('data-target');
              navLink.removeAttribute('data-toggle');
              navLink.setAttribute('href', '#');
            }
          } catch (error) {
            if (adminReturn) adminReturn.style.display = 'none';
            console.error('AUTH USER LOAD ERROR:', error);
          }
        };

      /*
 * Initialize HC Offcanvas AFTER the common navbar
 * has been dynamically inserted into the page.
 */
if (
    typeof $.fn.hcOffcanvasNav === "function" &&
    $("#main-nav").length &&
    $(".toggle").length &&
    !window.__cmftHcOffcanvasNav
) {
    var $main_nav = $("#main-nav");
    var $toggle = $(".toggle");

    var defaultOptions = {
        disableAt: false,
        customToggle: $toggle,
        levelSpacing: 40,
        navTitle: "All Categories",
        levelTitles: true,
        levelTitleAsBack: true,
        pushContent: "#container",
        insertClose: true
    };

    window.__cmftHcOffcanvasNav =
        $main_nav.hcOffcanvasNav(defaultOptions);
        // Global fix: HC Offcanvas mobile navigation links
if (!window.__cmftMobileNavLinkHandler) {

    window.__cmftMobileNavLinkHandler = function (event) {

       var target = event.target;

if (!(target instanceof Element)) return;

var link = target.closest(
    ".hc-offcanvas-nav a"
);

        if (!link) return;

        var href = link.getAttribute("href");

        // Ignore empty links and submenu links
        if (
            !href ||
            href === "#" ||
            href.trim() === "" ||
            href.toLowerCase().startsWith("javascript:")
        ) {
            return;
        }

        // Allow modified clicks and non-left clicks
        if (
            event.button !== 0 ||
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();

        var targetUrl = new URL(href, window.location.href);

        if (link.target === "_blank") {
            window.open(targetUrl.href, "_blank");
        } else {
            window.location.assign(targetUrl.href);
        }
    };

    document.addEventListener(
        "click",
        window.__cmftMobileNavLinkHandler,
        true
    );
}

   window.fixCmftMobileToggle = function () {
    var toggle = document.querySelector(".toggle");

    if (!toggle) return;

    if (window.innerWidth < 992) {

        // Mobile / Tablet
        toggle.style.setProperty("display", "block", "important");
        toggle.style.setProperty("visibility", "visible", "important");
        toggle.style.setProperty("pointer-events", "auto", "important");

    } else {

        // Desktop: Completely hide hamburger button
        toggle.style.setProperty("display", "none", "important");
        toggle.style.setProperty("visibility", "hidden", "important");
        toggle.style.setProperty("pointer-events", "none", "important");

    }
};

    window.fixCmftMobileToggle();

    window.refreshMobileNavbar = function () {
        if (
            window.__cmftHcOffcanvasNav &&
            typeof window.__cmftHcOffcanvasNav.update === "function"
        ) {
            window.__cmftHcOffcanvasNav.update(true);

            var $hcFirstNav =
                $(".hc-offcanvas-nav .first-nav").first();

            var $closeItem =
                $hcFirstNav.children("li.nav-close").first();

            if ($closeItem.length) {
                $hcFirstNav.append($closeItem);
            }
        }

        window.fixCmftMobileToggle();
    };

    window.addEventListener(
        "resize",
        window.fixCmftMobileToggle
    );
}

initCmftAccountMenu();

if (typeof window.loadLoggedInUser === "function") {
    window.loadLoggedInUser();
}

void 0;
});
}

  function loadCommonMobileView() {
    return fetch(navbarAppUrl("common-mobile-view.html"), {
      method: "GET",
      cache: "no-cache"
    })
      .then(function (response) {
        if (!response.ok) throw new Error("common-mobile-view.html could not be loaded");
        return response.text();
      })
      .then(function (html) {
        document.querySelectorAll("#common-mobile-view-root").forEach(function (node) {
          node.remove();
        });

        var root = document.createElement("div");
        root.id = "common-mobile-view-root";
        root.innerHTML = html;
        root.querySelectorAll("a[href]").forEach(function (link) {
          link.href = navbarLinkUrl(link.getAttribute("href"));
        });

        var scrollToTop = root.querySelector("#mobile-scrollup a");
        if (scrollToTop) {
          scrollToTop.addEventListener("click", function (event) {
            event.preventDefault();
            window.scrollTo({ top: 0, behavior: "smooth" });
          });
        }

        var mobileWhatsapp = root.querySelector(".mobile-blantershow-chat");
        if (mobileWhatsapp) {
          mobileWhatsapp.addEventListener("click", function (event) {
            event.preventDefault();
            var target = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
              ? "whatsapp://send"
              : "https://web.whatsapp.com/send";
            window.open(target + "?phone=" + (window.CMFT_WHATSAPP || "+8801613615646"), "_blank", "noopener");
          });
        }

        var mobileSearch = root.querySelector('#mobileResponsiveFooterMenu input[name="search_products"]');
        if (mobileSearch) {
          var params = new URLSearchParams(window.location.search);
          mobileSearch.value = params.get("search") || params.get("search_products") || "";
        }

        document.body.appendChild(root);
        document.dispatchEvent(new CustomEvent("cmft:mobile-view-ready"));
      })
      .catch(function (error) {
        console.error("COMMON MOBILE VIEW ERROR:", error);
      });
  }

  function loadCommonVisualScript(path) {
    var normalized = navbarAppUrl(path);
    if (Array.prototype.some.call(document.scripts, function (script) {
      return script.src && script.src.indexOf(normalized) !== -1;
    })) return Promise.resolve();

    return new Promise(function (resolve) {
      var script = document.createElement("script");
      script.src = normalized;
      script.onload = resolve;
      script.onerror = function () {
        console.error("COMMON VISUAL SCRIPT ERROR:", path);
        resolve();
      };
      document.body.appendChild(script);
    });
  }

  function loadCommonVisualModules() {
    var scripts = [];
    if (typeof window.Swiper === "function") {
      scripts.push(loadCommonVisualScript("frontend/assets/js/common-swiper.js?v=20261012-swiper-scroll-12"));
    }
    if (document.getElementById("common-hero-root")) {
      scripts.push(loadCommonVisualScript("frontend/assets/js/common-hero.js?v=20261012-hero-swiper-1"));
    }
    return Promise.all(scripts);
  }
  /*
  
  /*
   * CMFT FAST COMMON NAVBAR + MEGA MENU LOADER
   */

  var navbarReady;

  if (document.readyState === "loading") {
    navbarReady = new Promise(function (resolve) {
      document.addEventListener("DOMContentLoaded", resolve, {
        once: true
      });
    });
  } else {
    navbarReady = Promise.resolve();
  }

  function fetchNavbarResource(path, type) {
    return fetch(navbarAppUrl(path), {
      method: "GET",
      cache: "no-cache",
      headers: {
        "Accept": type === "json"
          ? "application/json"
          : "text/html"
      }
    }).then(function (response) {
      if (!response.ok) {
        throw new Error(
          path + " could not be loaded. HTTP " + response.status
        );
      }

      return type === "json"
        ? response.json()
        : response.text();
    });
  }

  navbarReady

    .then(function () {

      /*
       * Start independent requests together.
       */
      var navbarPromise = loadCommonNavbar();

      var megaMenuPromise = fetchNavbarResource(
        "mega-menu.html",
        "html"
      );

      var contentPromise = fetchNavbarResource(
        "site-content",
        "json"
      );

      /*
       * Mobile and visual modules load independently.
       */
      var mobilePromise = navbarPromise.then(function () {
        return loadCommonMobileView();
      });

      mobilePromise.catch(function (error) {
        console.warn("CMFT Mobile Navbar Error:", error);
      });

      var visualPromise = navbarPromise.then(function () {
        return loadCommonVisualModules();
      });

      visualPromise.catch(function (error) {
        console.warn("CMFT Visual Modules Error:", error);
      });

      /*
       * Desktop Mega Menu only waits for:
       * Navbar + Mega HTML + Database Content.
       */
      return Promise.all([
        navbarPromise,
        megaMenuPromise,
        contentPromise
      ]).then(function (results) {

        var megaHtml = results[1];
        var data = results[2];

        /*
         * Insert common Mega Menu template.
         */
        var oldTemplate = document.querySelector(
          ".common-mega-menu-template"
        );

        if (oldTemplate) {
          oldTemplate.remove();
        }

        var template = document.createElement("div");

        template.className = "common-mega-menu-template";

        template.style.display = "none";
        template.style.setProperty(
          "display",
          "none",
          "important"
        );
        template.style.setProperty(
          "visibility",
          "hidden",
          "important"
        );

        template.innerHTML = megaHtml;

        template.querySelectorAll("img[src]").forEach(function (image) {
          image.setAttribute(
            "data-navbar-src",
            image.getAttribute("src")
          );

          image.removeAttribute("src");
        });

        template.querySelectorAll("a[href]").forEach(function (link) {
          link.href = navbarLinkUrl(
            link.getAttribute("href")
          );
        });

        document.body.appendChild(template);

        /*
         * Database-driven desktop navbar.
         */
        updateMegaMenus(data);

        updateSimpleNavbarLinks(data);

        updateProductCardPrices(data);

        /*
         * Fix relative product URLs.
         */
        document.querySelectorAll("a[href]").forEach(function (link) {
          var href = (
            link.getAttribute("href") || ""
          ).trim();

          if (/^product\//i.test(href)) {
            link.setAttribute(
              "href",
              navbarLinkUrl(href)
            );
          }
        });

        /*
         * Update mobile menu after its HTML is ready.
         */
        mobilePromise.then(function () {

          updateMobileNavbar(data);

          if (typeof window.refreshMobileNavbar === "function") {
            window.refreshMobileNavbar();
          }

        }).catch(function (error) {
          console.warn("CMFT Mobile Menu Update Error:", error);
        });

      });

    })

    .catch(function (error) {

      console.warn(
        "Common Navbar could not be loaded:",
        error
      );

      alert(
        "COMMON NAVBAR ERROR:\n\n" +
        error.message +
        "\n\n" +
        (error.stack || "")
      );

    });

})();

  /* CMFT Global Database Product Search */
  (function () {
      var timers = new WeakMap();
      var requests = new WeakMap();
      var versions = new WeakMap();

      function isProductSearchInput(input) {
          return input instanceof HTMLInputElement && (
              input.id === "search-navbar-txt" ||
              input.id === "search-txt" ||
              input.name === "search_products"
          );
      }

      function getSuggestionList(input) {
          var form = input.closest("form");
          if (!form) return null;

          var container = form.querySelector(".navbar_lists, #auto_navbar_search_list, #auto_search_list, .cmft-search-suggestions");
          if (!container) {
              container = document.createElement("div");
              container.className = "cmft-search-suggestions";
              form.appendChild(container);
          }
          container.classList.add("cmft-search-suggestions");
          return container;
      }

      function closeSuggestions(input) {
          var container = getSuggestionList(input);
          if (container) {
              container.replaceChildren();
              container.hidden = true;
          }
      }

      function showSuggestions(input, term) {
          var container = getSuggestionList(input);
          if (!container) return;

          var version = (versions.get(input) || 0) + 1;
          versions.set(input, version);
          var previousRequest = requests.get(input);
          if (previousRequest) previousRequest.abort();

          if (!term) {
              closeSuggestions(input);
              return;
          }

          container.replaceChildren();
          container.hidden = false;

          var loading = document.createElement("div");
          loading.className = "cmft-search-suggestion-status";
          loading.textContent = "Searching products...";
          container.appendChild(loading);

          var controller = new AbortController();
          requests.set(input, controller);
          var endpoint = new URL(window.cmftAppUrl("api/products"), window.location.href);
          endpoint.searchParams.set("search", term);
          endpoint.searchParams.set("per_page", "8");
          endpoint.searchParams.set("hide_variants", "1");

          fetch(endpoint.toString(), {
              headers: { Accept: "application/json" },
              signal: controller.signal
          }).then(function (response) {
              if (!response.ok) throw new Error("Product search failed (" + response.status + ").");
              return response.json();
          }).then(function (result) {
              if (versions.get(input) !== version) return;
              container.replaceChildren();
              var products = Array.isArray(result.data) ? result.data : [];

              if (!products.length) {
                  var empty = document.createElement("div");
                  empty.className = "cmft-search-suggestion-status";
                  empty.textContent = "No products found matching your search.";
                  container.appendChild(empty);
                  return;
              }

              products.forEach(function (product) {
                  var link = document.createElement("a");
                  link.className = "cmft-search-suggestion";
                  link.href = window.cmftAppUrl("product/" + encodeURIComponent(product.slug || "") + ".html");
                  link.textContent = product.name || "Product";
                  container.appendChild(link);
              });
          }).catch(function (error) {
              if (error.name === "AbortError" || versions.get(input) !== version) return;
              console.error("Global product search failed:", error);
              container.replaceChildren();
              var failure = document.createElement("div");
              failure.className = "cmft-search-suggestion-status cmft-search-suggestion-error";
              failure.textContent = "Products could not be loaded. Please try again.";
              container.appendChild(failure);
          });
      }

      function navigateToResults(input) {
          var term = input ? input.value.trim() : "";
          if (!term) return;

          var target = new URL(window.cmftAppUrl("product/product-search.html"), window.location.href);
          target.searchParams.set("search", term);
          window.location.assign(target.toString());
      }

      document.addEventListener("input", function (event) {
          var input = event.target;
          if (!isProductSearchInput(input)) return;

          window.clearTimeout(timers.get(input));
          var term = input.value.trim();
          if (!term) {
              closeSuggestions(input);
              return;
          }

          timers.set(input, window.setTimeout(function () {
              showSuggestions(input, term);
          }, 180));
      }, true);

      document.addEventListener("keyup", function (event) {
          if (isProductSearchInput(event.target)) {
              event.stopImmediatePropagation();
          }
      }, true);

      document.addEventListener("keydown", function (event) {
          var input = event.target;
          if (!isProductSearchInput(input) || event.key !== "Enter") return;
          event.preventDefault();
          event.stopImmediatePropagation();
          navigateToResults(input);
      }, true);

      document.addEventListener("submit", function (event) {
          var form = event.target;
          if (!form.matches("form.top-search, #mobileResponsiveFooterMenu form") &&
              !form.querySelector("#search-txt")) return;
          event.preventDefault();
          event.stopImmediatePropagation();
          navigateToResults(form.querySelector("#search-navbar-txt, #search-txt, input[name='search_products']"));
      }, true);

      document.addEventListener("click", function (event) {
          var button = event.target.closest(".search-navbar-btn, #search_btns, #custom-search-input button");
          if (!button) return;

          var form = button.closest("form");
          var input = form && form.querySelector("#search-navbar-txt, #search-txt, input[name='search_products']");
          if (!input) {
              input = document.querySelector("#search-navbar-txt");
          }
          if (!input) return;

          event.preventDefault();
          event.stopImmediatePropagation();
          navigateToResults(input);
      }, true);

      document.addEventListener("pointerdown", function (event) {
          if (event.target.closest(".cmft-search-suggestions")) {
              event.preventDefault();
          }
      }, true);

      window.navbar_search_result_show = function () {
          var list = document.getElementById("auto_navbar_search_list");
          if (list && list.childElementCount) list.hidden = false;
      };

      window.navbar_search_result_hide = function () {
          window.setTimeout(function () {
              document.querySelectorAll("#auto_navbar_search_list, #auto_search_list").forEach(function (list) {
                  list.hidden = true;
              });
          }, 180);
      };

      var style = document.createElement("style");
      style.textContent = `
          .top-search, #custom-search-input, #mobileResponsiveFooterMenu form {
              position: relative;
          }
          .cmft-search-suggestions {
              position: absolute !important;
              top: 100%;
              left: 0;
              right: 0;
              max-height: 320px;
              overflow-y: auto;
              background: #fff;
              border: 1px solid #ddd;
              border-radius: 0 0 6px 6px;
              box-shadow: 0 6px 16px rgba(0,0,0,.15);
              z-index: 1000000;
          }
          .cmft-search-suggestions[hidden] {
              display: none !important;
          }
          .cmft-search-suggestion, .cmft-search-suggestion-status {
              display: block;
              padding: 10px 14px;
              color: #333;
              background: #fff;
              border-bottom: 1px solid #eee;
              text-decoration: none;
          }
          .cmft-search-suggestion:hover, .cmft-search-suggestion:focus {
              color: #4a1a6b;
              background: #f7f3fa;
              text-decoration: none;
          }
          .cmft-search-suggestion-error {
              color: #b42318;
          }
      `;
      document.head.appendChild(style);
  })();

/* NATIVE MEGA MENU HOVER */
(function () {
  function bindMegaMenuHover() {
    document.querySelectorAll(".mega-drop-main").forEach(function (menu) {
      if (menu.__nativeMegaHoverBound) {
        return;
      }

      var drop = menu.querySelector(".mega-drop");

      if (!drop) {
        return;
      }

      menu.addEventListener("mouseenter", function () {
        drop.style.display = "block";
      });

      menu.addEventListener("mouseleave", function () {
        drop.style.display = "none";
      });

      menu.__nativeMegaHoverBound = true;
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bindMegaMenuHover);
  } else {
    bindMegaMenuHover();
  }

  var observer = new MutationObserver(function () {
    bindMegaMenuHover();
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true
  });    
})();


























/* CMFT GLOBAL LOGIN MODAL CSS */
(function () {

    if (document.getElementById("cmft-global-login-modal-css")) {
        return;
    }

    const style = document.createElement("style");

    style.id = "cmft-global-login-modal-css";

    style.textContent = `
#login.login-modal-main {
    display: none !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    z-index: 999999 !important;
    overflow-x: hidden;
    overflow-y: auto;
}

#login.login-modal-main.cmft-auth-open {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-sizing: border-box;
    padding: 16px 0 !important;
    opacity: 1 !important;
    visibility: visible !important;
}

#login.login-modal-main.cmft-auth-open .modal-dialog {
    display: flex !important;
    transform: none !important;
    transition: none !important;
    width: min(520px, calc(100vw - 32px)) !important;
    max-width: 520px !important;
    min-height: 0 !important;
    max-height: calc(100dvh - 24px) !important;
    align-items: stretch !important;
    margin: 0 auto !important;
}

#login.login-modal-main.cmft-auth-open .modal-dialog::before {
    display: none !important;
    height: 0 !important;
    content: none !important;
}

#login.login-modal-main.cmft-auth-open .modal-content {
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    flex: 0 1 auto !important;
}

#login.login-modal-main.cmft-auth-open .login-content {
    max-height: calc(100dvh - 24px) !important;
    height: auto !important;
    min-height: 0 !important;
    overflow-y: auto !important;
    overscroll-behavior: contain;
    border-radius: 28px !important;
}

#login.login-modal-main.cmft-auth-open .login-modal-right {
    width: 100%;
    max-width: 580px;
    margin: 0 auto;
    padding: 0 18px 8px !important;
}

#login.login-modal-main.cmft-auth-open .cmft-auth-brand {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 118px;
    height: 118px;
    padding: 10px;
    margin: 12px auto 0;
    border: 2px solid #f58220;
    border-radius: 50%;
    background: #fff;
    box-sizing: border-box;
}

#login.login-modal-main.cmft-auth-open .cmft-auth-brand img {
    display: block;
    width: min(100%, 96px);
    height: auto;
    margin: 0 auto;
}

#login.login-modal-main.cmft-auth-open .login-modal-right {
    padding-top: 8px !important;
}

#login.login-modal-main.cmft-auth-open .nav-tabs-login {
    position: static !important;
    float: none !important;
    display: flex !important;
    margin: 12px 28px 0 !important;
}

#cmft-register-form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px 18px;
}

#cmft-register-form > h5,
#cmft-register-form > .cmft-auth-error,
#cmft-register-form > .cmft-register-submit,
#cmft-register-form > .cmft-register-terms {
    grid-column: 1 / -1;
}

#cmft-register-form > fieldset {
    min-width: 0;
    margin: 0 !important;
}

#cmft-register-form > h5 {
    margin: 0 0 4px;
}

#cmft-register-form > .cmft-auth-error {
    margin: 0;
}

#cmft-register-form > .cmft-register-submit {
    display: flex;
    justify-content: center;
    grid-column: 1 / -1 !important;
    width: 100%;
}

#cmft-register-form > .cmft-register-submit > button {
    width: min(100%, 320px) !important;
}

#cmft-register-form > .cmft-register-terms {
    grid-column: 1 / -1 !important;
}

#login.login-modal-main.cmft-auth-open .nav-tabs-login {
    right: 48px !important;
}

#login.login-modal-main.cmft-auth-open .close-top-right {
    top: 8px !important;
    right: 8px !important;
    z-index: 120 !important;
}

@media (max-width: 600px) {
    #login.login-modal-main.cmft-auth-open {
        align-items: flex-start !important;
        padding: max(12px, env(safe-area-inset-top)) 0 max(12px, env(safe-area-inset-bottom)) !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    #login.login-modal-main.cmft-auth-open .modal-dialog {
        flex: 0 0 auto !important;
        max-height: calc(100vh - 24px) !important;
        max-height: calc(100dvh - 24px) !important;
    }

    #login.login-modal-main.cmft-auth-open .login-content {
        max-height: calc(100vh - 24px) !important;
        max-height: calc(100dvh - 24px) !important;
        border-radius: 22px !important;
    }

    #login.login-modal-main.cmft-auth-open .cmft-auth-brand {
        width: 104px;
        height: 104px;
        padding: 9px;
        margin-top: 10px;
    }

    #login.login-modal-main.cmft-auth-open .cmft-auth-brand img {
        width: min(100%, 84px);
    }

    #login.login-modal-main.cmft-auth-open .login-modal-right {
        padding: 4px 12px 6px !important;
    }

    #login.login-modal-main.cmft-auth-open .nav-tabs-login {
        margin: 10px 22px 0 !important;
    }

    #cmft-register-form {
        grid-template-columns: minmax(0, 1fr);
    }

    #cmft-register-form > h5,
    #cmft-register-form > .cmft-auth-error,
    #cmft-register-form > .cmft-register-submit,
    #cmft-register-form > .cmft-register-terms {
        grid-column: 1 !important;
    }
}
`;

    document.head.appendChild(style);

    void 0;

})();
 /* CMFT GLOBAL LOGIN MODAL LOADER */
(function () {

    if (window.__cmftLoginModalLoaderBound) {
        return;
    }

    window.__cmftLoginModalLoaderBound = true;

    function ensureCmftLoginModal() {

        if (document.getElementById("login")) {
            void 0;
            return Promise.resolve();
        }

        if (window.__cmftLoginModalPromise) {
            return window.__cmftLoginModalPromise;
        }

        var modalUrl = typeof window.cmftAppUrl === "function"
            ? window.cmftAppUrl("common-auth-modal.html")
            : "/common-auth-modal.html";

        window.__cmftLoginModalPromise = fetch(modalUrl, {
            method: "GET",
            cache: "no-cache"
        })
        .then(function (response) {

            if (!response.ok) {
                throw new Error(
                    "common-auth-modal.html HTTP " + response.status
                );
            }

            return response.text();
        })
        .then(function (html) {

            if (!html.trim()) {
                throw new Error(
                    "common-auth-modal.html is empty"
                );
            }

            const parser = new DOMParser();
            const doc = parser.parseFromString(
                html,
                "text/html"
            );

            const modal = doc.getElementById("login");

            if (!modal) {
                throw new Error(
                    "#login not found inside common-auth-modal.html"
                );
            }

            modal.querySelectorAll("img[src]").forEach(function (image) {
                var imagePath = image.getAttribute("src");
                image.src = /^(https?:)?\/\//i.test(imagePath)
                    ? imagePath
                    : window.cmftAppUrl(imagePath);
                image.onerror = function () {
                    this.onerror = null;
                    this.src = window.cmftAppUrl("images/logo.jpg");
                };
            });

            document.body.appendChild(modal);

            void 0;

        })
        .catch(function (error) {

            window.__cmftLoginModalPromise = null;

            console.error(
                "CMFT GLOBAL LOGIN MODAL LOAD ERROR:",
                error
            );

        });

        return window.__cmftLoginModalPromise;
    }

    window.ensureCmftLoginModal = ensureCmftLoginModal;

    if (
        document.readyState === "loading"
    ) {

        document.addEventListener(
            "DOMContentLoaded",
            ensureCmftLoginModal,
            { once: true }
        );

    } else {

        ensureCmftLoginModal();

    }

})();
 /* CMFT GLOBAL ACCOUNT / LOGIN HANDLER */
(function () {

    if (window.__cmftGlobalAuthHandlerBound) {
        return;
    }

    window.__cmftGlobalAuthHandlerBound = true;

    function openLoginModal() {
        const modal = document.getElementById("login");
        if (!modal) {
            if (typeof window.ensureCmftLoginModal === "function") {
                window.ensureCmftLoginModal().then(function () {
                    if (document.getElementById("login")) openLoginModal();
                });
            }
            return false;
        }
        modal.classList.add("cmft-auth-open");
        modal.classList.remove("show");
        modal.style.display = "flex";
        modal.setAttribute("aria-hidden", "false");
        modal.scrollTop = 0;
        const content = modal.querySelector(".login-content");
        if (content) content.scrollTop = 0;
        document.body.style.overflow = "hidden";
        return true;
    }

    document.addEventListener("click", function (event) {

        const mobileAuthLink = event.target.closest("#cmft-mobile-auth-link");
        if (mobileAuthLink) {
            event.preventDefault();
            const desktopAuthLink = document.getElementById("cmft-auth-nav-link");
            if (desktopAuthLink) desktopAuthLink.click();
            return;
        }

        const navLink = event.target.closest("#cmft-auth-nav-link");

        if (!navLink) {
            const authTrigger = event.target.closest(
                '[data-target="#login"], [data-toggle="modal"][data-target="#login"], a[href="#login"], a[href$="#login"]'
            );
            if (authTrigger) {
                event.preventDefault();
                openLoginModal();
            }
            return;
        }

        const navText = document.getElementById("cmft-auth-nav-text");
        const menu = document.getElementById("cmft-account-menu");
        const isLoggedOut =
            navText &&
            navText.textContent.trim() === "Sign Up";

        if (isLoggedOut) {

            event.preventDefault();
            event.stopImmediatePropagation();

            if (menu) {
                menu.classList.remove("cmft-direct-open");
                menu.classList.remove("show");
                menu.style.display = "none";
            }

            if (openLoginModal()) {

                void 0;

            } else {

                console.warn(
                    "CMFT LOGIN MODAL NOT FOUND ON THIS PAGE"
                );

            }

            return;
        }

        /*
         * Logged-in user:
         * Keep account dropdown behavior.
         */
        if (!menu) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        const isOpen =
            menu.classList.contains("cmft-direct-open");

        if (isOpen) {

            menu.classList.remove("cmft-direct-open");
            menu.classList.remove("show");
            menu.style.display = "none";

        } else {

            menu.classList.add("cmft-direct-open");
            menu.classList.add("show");
            menu.style.display = "block";

        }

    }, true);

    /*
     * Close login modal.
     */
    document.addEventListener("click", function (event) {

        const loginModal = document.getElementById("login");

        if (!loginModal) {
            return;
        }

        if (event.target.closest("#login .nav-link-login")) {
            event.preventDefault();
            loginModal.scrollTop = 0;
            const content = loginModal.querySelector(".login-content");
            if (content) {
                content.scrollTop = 0;
                requestAnimationFrame(function () {
                    loginModal.scrollTop = 0;
                    content.scrollTop = 0;
                });
            }
        }

        if (
            event.target.closest(
                "#login .close, #login [data-dismiss='modal']"
            )
        ) {

            event.preventDefault();

            loginModal.classList.remove("cmft-auth-open");
            loginModal.classList.remove("show");
            loginModal.style.display = "none";
            loginModal.setAttribute("aria-hidden", "true");

            document.body.style.overflow = "";

            return;
        }

        if (event.target === loginModal) {

            loginModal.classList.remove("cmft-auth-open");
            loginModal.classList.remove("show");
            loginModal.style.display = "none";
            loginModal.setAttribute("aria-hidden", "true");

            document.body.style.overflow = "";

        }

    }, true);

    document.addEventListener("keydown", function (event) {

        if (event.key !== "Escape") {
            return;
        }

        const loginModal = document.getElementById("login");

        if (!loginModal) {
            return;
        }

        loginModal.classList.remove("cmft-auth-open");
        loginModal.classList.remove("show");
        loginModal.style.display = "none";
        loginModal.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";

    });

    document.addEventListener("submit", async function (event) {
        const form = event.target.closest("#cmft-login-form, #cmft-register-form");
        if (!form) return;

        event.preventDefault();
        const isRegister = form.id === "cmft-register-form";
        const errorBox = form.querySelector(".cmft-auth-error");
        const button = event.submitter || form.querySelector('button[type="submit"]');
        const read = function (name) {
            const input = form.querySelector('[name="' + name + '"]');
            return input ? input.value.trim() : "";
        };
        const password = form.querySelector('[name="password"]');
        const confirmPassword = form.querySelector('[name="password_confirmation"]');

        if (errorBox) {
            errorBox.textContent = "";
            errorBox.style.display = "none";
        }

        if (isRegister && password && confirmPassword && password.value !== confirmPassword.value) {
            if (errorBox) {
                errorBox.textContent = "Passwords do not match.";
                errorBox.style.display = "block";
            }
            return;
        }

        const originalButtonText = button ? button.textContent : "";
        if (button) {
            button.disabled = true;
            button.textContent = isRegister ? "Creating account..." : "Signing in...";
        }
        const payload = isRegister
            ? { name: read("name"), email: read("email"), password: password ? password.value : "", password_confirmation: confirmPassword ? confirmPassword.value : "" }
            : { email: read("email"), password: password ? password.value : "", remember: !!form.querySelector('[name="remember"]:checked') };

        try {
            const endpoint = typeof window.cmftAppUrl === "function"
                ? window.cmftAppUrl(isRegister ? "auth/register" : "auth/login")
                : (isRegister ? "/auth/register" : "/auth/login");
            const response = await fetch(endpoint, {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": (document.querySelector('meta[name="csrf-token"]') || {}).content || ""
                },
                body: JSON.stringify(payload)
            });
            const data = await response.json();
            if (!response.ok) {
                const validation = Object.values(data.errors || {}).flat().join(" ");
                throw new Error(data.message || validation || "Authentication failed.");
            }

            const modal = document.getElementById("login");
            if (modal) {
                modal.classList.remove("cmft-auth-open", "show");
                modal.style.display = "none";
                modal.setAttribute("aria-hidden", "true");
            }
            document.body.style.overflow = "";
            window.location.reload();
        } catch (error) {
            if (errorBox) {
                errorBox.textContent = error.message;
                errorBox.style.display = "block";
            } else {
                console.error("CMFT AUTH ERROR:", error);
            }
        } finally {
            if (button) {
                button.disabled = false;
                button.textContent = originalButtonText;
            }
        }
    }, true);

    void 0;

})();

/* CMFT ACCOUNT DROPDOWN INLINE STYLE FIX */
(function () {

    function applyCmftAccountMenuStyle() {

        const menu = document.getElementById("cmft-account-menu");
        const navItem = document.querySelector(".cmft-account-nav-item");

        if (!menu || !navItem) {
            return;
        }

        navItem.style.position = "relative";

        menu.style.position = "absolute";
        menu.style.top = "100%";
        menu.style.right = "0";
        menu.style.left = "auto";
        menu.style.minWidth = "210px";
        menu.style.width = "210px";
        menu.style.height = "auto";
        menu.style.background = "#fff";
        menu.style.border = "1px solid #e5e5e5";
        menu.style.boxShadow = "0 5px 18px rgba(0,0,0,0.12)";
        menu.style.zIndex = "999999";
        menu.style.padding = "6px 0";
        menu.style.display = "none";

        void 0;
    }

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            applyCmftAccountMenuStyle,
            { once: true }
        );

    } else {

        applyCmftAccountMenuStyle();

    }

    const observer = new MutationObserver(function () {

        const menu = document.getElementById("cmft-account-menu");

        if (menu && menu.style.position !== "absolute") {
            applyCmftAccountMenuStyle();
        }

    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

})();


/* CMFT Global Product Image Eye Preview */
(function () {

    function addProductImageEyes() {

        document.querySelectorAll(
            '.card.list-item .img-hover-zoom-n-brightness, .cmft-pcard-img'
        ).forEach(function (wrapper) {

            var img = wrapper.querySelector('img.card-img-top');

            if (!img || wrapper.querySelector('.cmft-image-eye')) {
                return;
            }

            wrapper.style.position = 'relative';

            var eye = document.createElement('button');

            eye.type = 'button';
            eye.className = 'cmft-image-eye';
            eye.setAttribute('aria-label', 'View larger image');

            eye.innerHTML = '<i class="fas fa-eye"></i>';

            wrapper.appendChild(eye);
        });
    }

    function openImagePreview(src, alt) {

        if (!src) {
            return;
        }

        var oldOverlay = document.querySelector(
            '.cmft-image-preview-overlay'
        );

        if (oldOverlay) {
            oldOverlay.remove();
        }

        var overlay = document.createElement('div');

        overlay.className = 'cmft-image-preview-overlay';

        overlay.innerHTML =
            '<div class="cmft-image-preview-box">' +

                '<button type="button" ' +
                    'class="cmft-image-preview-close" ' +
                    'aria-label="Close">' +
                    '&times;' +
                '</button>' +

                '<img src="' +
                    src.replace(/"/g, '&quot;') +
                    '" alt="' +
                    String(alt || 'Product Image')
                        .replace(/"/g, '&quot;') +
                '">' +

            '</div>';

        document.body.appendChild(overlay);

        var closeButton = overlay.querySelector(
            '.cmft-image-preview-close'
        );

        closeButton.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            overlay.remove();
        });

        overlay.addEventListener('click', function (event) {

            if (event.target === overlay) {
                overlay.remove();
            }

        });
    }

    /* Eye click - delegated so dynamically added products also work */
    document.addEventListener('click', function (event) {

        /* Product Details page eye */
        var detailEye = event.target.closest('.eye');

        if (detailEye) {

            event.preventDefault();
            event.stopPropagation();

            var detailImage = document.getElementById('mainProductImage');

            if (detailImage) {

                var src = detailImage.currentSrc || detailImage.src;

                openImagePreview(
                    src,
                    detailImage.alt || 'Product Image'
                );

            }

            return;
        }

        /* Product card eye */
        var eye = event.target.closest('.cmft-image-eye');

        if (!eye) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();

        var wrapper = eye.closest('.img-hover-zoom-n-brightness, .cmft-pcard-img');

        if (!wrapper) {
            return;
        }

        var img = wrapper.querySelector('img');

        if (!img) {
            return;
        }

        var src = img.currentSrc || img.src;

        openImagePreview(src, img.alt);
    });

    /* Close with ESC */
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            var overlay = document.querySelector(
                '.cmft-image-preview-overlay'
            );

            if (overlay) {
                overlay.remove();
            }
        }

    });

    var style = document.createElement('style');

    style.textContent = `

        .cmft-image-eye {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            background: rgba(255,255,255,.95);
            box-shadow: 0 2px 8px rgba(0,0,0,.18);
            z-index: 50;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .cmft-image-eye i {
            font-size: 16px;
        }

        .cmft-image-eye:hover {
            transform: scale(1.08);
        }

        .cmft-image-preview-overlay {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,.78);
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            box-sizing: border-box;
        }

        .cmft-image-preview-box {
            position: relative;
            max-width: 92vw;
            max-height: 92vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cmft-image-preview-box img {
            display: block;
            max-width: 90vw;
            max-height: 88vh;
            width: auto;
            height: auto;
            object-fit: contain;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0,0,0,.4);
        }

        .cmft-image-preview-close {
            position: absolute;
            top: -18px;
            right: -18px;
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 50%;
            background: #fff;
            color: #333;
            font-size: 28px;
            line-height: 38px;
            padding: 0;
            cursor: pointer;
            z-index: 10;
        }

        .cmft-image-preview-close:hover {
            transform: scale(1.08);
        }

    `;

    document.head.appendChild(style);

    /* Initial products */
    addProductImageEyes();

    /* Future products added by admin/API */
    var observer = new MutationObserver(function () {
        addProductImageEyes();
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

})();

/* CMFT NAVBAR CART BADGE
 * Shows the cart item count on the navbar cart icon (every page).
 * Guests: count comes from localStorage "cart". Logged-in users: from /api/cart.
 */
(function () {
    if (window.__cmftCartBadgeBound) return;
    window.__cmftCartBadgeBound = true;

    var BASE = window.location.pathname.indexOf('/cmftcomplete') === 0 ? '/cmftcomplete' : '';
    var lastCount = null;

    function paint() {
        var el = document.getElementById('cmft-cart-count');
        if (!el || lastCount === null) return;
        var text = lastCount > 99 ? '99+' : String(lastCount);
        var empty = lastCount > 0 ? '0' : '1';
        if (el.textContent !== text) el.textContent = text;
        if (el.getAttribute('data-empty') !== empty) el.setAttribute('data-empty', empty);
    }

    function setCount(n) {
        lastCount = n;
        paint();
    }

    function guestCount() {
        try {
            var list = JSON.parse(localStorage.getItem('cart') || '[]');
            if (!Array.isArray(list)) return 0;
            return list.reduce(function (sum, i) { return sum + (Number(i && i.quantity) || 1); }, 0);
        } catch (e) { return 0; }
    }

    async function refresh() {
        var n = guestCount();
        try {
            var res = await fetch(BASE + '/api/cart', {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (res.ok) {
                var items = await res.json();
                if (Array.isArray(items)) {
                    n = items.reduce(function (sum, i) { return sum + (Number(i.quantity) || 0); }, 0);
                }
            }
        } catch (e) { /* guest */ }
        setCount(n);
    }

    function refreshSoon() {
        setTimeout(refresh, 500);
        setTimeout(refresh, 1500);
    }

    // Detect cart changes made by ANY script on this page (no other file needed):
    // 1) guest cart saved to localStorage "cart"
    try {
        var origSetItem = Storage.prototype.setItem;
        Storage.prototype.setItem = function (key) {
            var result = origSetItem.apply(this, arguments);
            if (key === 'cart') setTimeout(refresh, 0);
            return result;
        };
    } catch (e) {}

    // 2) logged-in cart changed through the API (add / update / remove)
    try {
        var origFetch = window.fetch;
        if (typeof origFetch === 'function') {
            window.fetch = function (input, init) {
                var promise = origFetch.apply(this, arguments);
                try {
                    var url = typeof input === 'string' ? input : ((input && input.url) || '');
                    var method = String((init && init.method) || (input && input.method) || 'GET').toUpperCase();
                    if (method !== 'GET' && /\/api\/cart(\/|\?|$)/.test(url)) {
                        promise.then(function () { setTimeout(refresh, 0); }, function () {});
                    }
                } catch (e) {}
                return promise;
            };
        }
    } catch (e) {}

    window.cmftRefreshCartBadge = refresh;

    // Initial count (works even if the navbar is injected later).
    refresh();

    // The navbar is injected after page load (and could be re-injected):
    // whenever a fresh badge element appears, paint the current count on it.
    if (window.MutationObserver) {
        new MutationObserver(function () {
            var el = document.getElementById('cmft-cart-count');
            if (el && lastCount !== null && el.getAttribute('data-painted') !== '1') {
                el.setAttribute('data-painted', '1');
                paint();
            }
        }).observe(document.documentElement, { childList: true, subtree: true });
    }

    // Any add / remove / quantity click anywhere on the page -> re-count shortly after.
    document.addEventListener('click', function (e) {
        if (e.target.closest && e.target.closest('.cmft-add-to-cart, .cmft-buy-now, [data-add-to-cart], .remove-cart, .cart-list-product .inc, .cart-list-product .dec')) {
            refreshSoon();
        }
    }, true);

    window.addEventListener('pageshow', refresh);
    window.addEventListener('focus', refresh);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) refresh();
    });
    window.addEventListener('storage', function (e) {
        if (!e.key || e.key === 'cart') refresh();
    });
    window.addEventListener('cmft:cart-changed', refresh);
    window.addEventListener('cmft:cart-count', function (e) {
        if (e && e.detail && typeof e.detail.count === 'number') setCount(e.detail.count);
    });
})();
/* ==========================================
   CMFT ADMIN WEBSITE SETTINGS
   Dynamic Navbar + Footer
========================================== */

(function () {
    "use strict";

    if (window.__cmftAdminSettingsV2) return;
    window.__cmftAdminSettingsV2 = true;

    var settingsData = null;

    function getAssetUrl(path) {
        path = String(path || "").trim();

        if (!path) return "";

        if (/^https?:\/\//i.test(path)) {
            return path;
        }

        return window.cmftAppUrl(path.replace(/^\/+/, ""));
    }

    function applySettings() {
        if (!settingsData) return;

        var settings = settingsData.settings || {};

        // 1. Website logo
        var logo = getAssetUrl(settings.logo);

        if (logo) {
            document.querySelectorAll("#cmft-site-logo").forEach(function (img) {
                if (img.getAttribute("src") !== logo) {
                    img.src = logo;
                }
            });
        }

        // 2. Phone number for calling
        var phone = String(settings.phone || "").trim();
        var phoneNumber = phone.replace(/[^\d+]/g, "");

        if (phoneNumber) {
            document.querySelectorAll(
                ".cmft-phone-call-link, #cmft-footer-phone, .footer-support-phone"
            ).forEach(function (el) {
                el.href = "tel:" + phoneNumber;
            });
        }

        // 3. Phone display
        // phone display
var displayPhone = String(settings.phone_display || "").trim();

if (displayPhone) {
    document.querySelectorAll(
        "#cmft-phone-display-text, #cmft-footer-phone"
    ).forEach(function (el) {
        if (el.textContent.trim() !== displayPhone) {
            el.textContent = displayPhone;
        }
    });
}

        // 4. WhatsApp
        var whatsapp = String(
            settings.whatsapp || settings.phone || ""
        ).replace(/\D/g, "");

        if (whatsapp) {
            document.querySelectorAll(".whatsapp-chat").forEach(function (el) {
                el.href = "https://wa.me/" + whatsapp;
                el.target = "_blank";
                el.rel = "noopener noreferrer";
            });
        }

        // 5. Floating Facebook
        var facebook = String(settings.float_facebook || "").trim();

        if (facebook && facebook !== "#") {
            document.querySelectorAll(
                ".facebook-web, #social-icon .fb-facebook a"
            ).forEach(function (el) {
                el.href = facebook;
                el.target = "_blank";
                el.rel = "noopener noreferrer";
            });
        }
    }

    // Load settings from database
    fetch(window.cmftAppUrl("site-content"), {
        method: "GET",
        cache: "no-store",
        headers: {
            "Accept": "application/json"
        }
    })
    .then(function (response) {
        if (!response.ok) {
            throw new Error("Website settings API failed: " + response.status);
        }

        return response.json();
    })
    .then(function (data) {
        settingsData = data;
        applySettings();
        console.log("CMFT Admin Website Settings loaded:", data.settings);
    })
    .catch(function (error) {
        console.error("CMFT Website Settings Error:", error);
    });

    // Navbar and footer can be injected after custom.js loads.
    // Re-apply settings when those elements appear.
    if (window.MutationObserver) {
        var observer = new MutationObserver(function () {
            if (settingsData) {
                applySettings();
            }
        });

        observer.observe(document.documentElement, {
            childList: true,
            subtree: true
        });
    }

})();