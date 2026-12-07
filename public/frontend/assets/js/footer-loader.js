(function () {
    "use strict";

    function getRootPath() {
        var path = window.location.pathname
            .replace(/\\/g, "/")
            .replace(/\/+$/, "");

        var publicIndex = path.indexOf("/public/");

        if (publicIndex !== -1) {
            path = path.substring(publicIndex + 7);
        }

        var depth = path.split("/").length - 1;

        var prefix = "";

        for (var i = 0; i < depth; i++) {
            prefix += "../";
        }

        return prefix;
    }

    function loadFooter() {
        var container = document.getElementById("common-footer");

        if (!container) {
            return;
        }

        var prefix = getRootPath();

        fetch(prefix + "footer.html", {
            cache: "no-cache"
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error("Footer HTTP error: " + response.status);
            }

            return response.text();
        })
        .then(function (html) {
            container.innerHTML = html;

            container.querySelectorAll("a[href]").forEach(function (link) {
                var href = link.getAttribute("href");

                if (!href || href === "#" || /^(https?:|mailto:|tel:|javascript:)/i.test(href)) {
                    return;
                }

                if (href === "index.html") {
                    link.setAttribute("href", prefix + "index.html");
                } else if (href === "pages/") {
                    link.setAttribute("href", prefix + "pages/");
                } else if (href.indexOf("pages/") === 0) {
                    link.setAttribute("href", prefix + href);
                } else if (href.indexOf("product/") === 0) {
                    link.setAttribute("href", prefix + href);
                }
            });
        })
        .catch(function (error) {
            console.error("COMMON FOOTER ERROR:", error);
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", loadFooter);
    } else {
        loadFooter();
    }
})();
