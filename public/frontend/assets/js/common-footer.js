
(function () {
    function getAppBasePath() {
        var script = Array.prototype.find.call(document.scripts, function (item) {
            return /\/frontend\/assets\/js\/common-footer\.js(?:\?|$)/.test(item.src);
        });

        var scriptPath = script
            ? new URL(script.src, window.location.href).pathname
            : "";

        var suffix = "/frontend/assets/js/common-footer.js";

        return scriptPath.endsWith(suffix)
            ? scriptPath.slice(0, -suffix.length)
            : "";
    }

    function makeUrl(url, basePath) {
        url = String(url || "").trim();

        if (!url) return "#";

        if (/^(https?:|mailto:|tel:|javascript:|#)/i.test(url)) {
            return url;
        }

        return basePath + "/" + url.replace(/^\/+/, "");
    }

    function renderFooterList(holder, listName, items, basePath) {
        var ul = holder.querySelector(
            '[data-footer-list="' + listName + '"]'
        );

        if (!ul || !Array.isArray(items) || items.length === 0) {
            return;
        }

        ul.replaceChildren();

        items.forEach(function (item) {
            if (item.is_active === false || item.is_active === 0) {
                return;
            }

            var li = document.createElement("li");
            var link = document.createElement("a");

            link.textContent = item.title || "";
            link.href = makeUrl(item.link, basePath);

            li.appendChild(link);
            ul.appendChild(li);
        });
    }

    function applyFooterContent(holder, content, basePath) {
        var settings = content.settings || {};
        var lists = content.lists || {};

        // Footer heading and text settings
        holder.querySelectorAll("[data-footer-setting]").forEach(function (element) {
            var key = element.getAttribute("data-footer-setting");

            if (
                Object.prototype.hasOwnProperty.call(settings, key) &&
                settings[key] !== null &&
                settings[key] !== ""
            ) {
                element.textContent = settings[key];
            }
        });

        // Footer phone
        var phone =
            settings.footer_phone ||
            settings.phone_display ||
            settings.phone ||
            "";

        var phoneLink = holder.querySelector(".footer-support-phone");

        if (phoneLink) {
            if (phone) {
                phoneLink.hidden = false;
                phoneLink.href = "tel:" + phone.replace(/[^\d+]/g, "");
                phoneLink.textContent = phone;
            } else {
                phoneLink.hidden = true;
            }
        }

        // Dynamic footer menu lists
        renderFooterList(holder, "footer_about", lists.footer_about, basePath);
        renderFooterList(holder, "footer_service", lists.footer_service, basePath);
        renderFooterList(holder, "footer_help", lists.footer_help, basePath);

        // Comfort Facebook URL
        var facebookUrl = settings.float_facebook;

        if (facebookUrl) {
            holder.querySelectorAll(".cmft-footer-facebook").forEach(function (link) {
                link.href = facebookUrl;
            });
        }

        // Copyright
        var copyright = holder.querySelector("#cmft-footer-copyright");

        if (copyright) {
            var year = new Date().getFullYear();
            var name = settings.copyright_name || "Comfort BD";
            var suffix = settings.copyright_suffix || ". All Rights Reserved";

            copyright.textContent =
                "© Copyright " + year + " " + name + suffix;
        }
    }

    function loadCommonFooter() {
        var basePath = getAppBasePath();

        fetch(basePath + "/footer.html", {
            method: "GET",
            cache: "no-cache"
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error("footer.html could not be loaded");
                }

                return response.text();
            })
            .then(function (footerHtml) {
                var oldFooter = document.querySelector(
                    ".common-footer-container"
                );

                if (oldFooter) {
                    oldFooter.remove();
                }

                var footerHolder = document.createElement("div");

                footerHolder.className = "common-footer-container";
                footerHolder.innerHTML = footerHtml;

                // Normalize relative links
                footerHolder.querySelectorAll("a[href]").forEach(function (link) {
                    var href = link.getAttribute("href");

                    if (
                        !href ||
                        /^(https?:|mailto:|tel:|javascript:|#)/i.test(href)
                    ) {
                        return;
                    }

                    link.setAttribute("href", makeUrl(href, basePath));
                });

                document.body.appendChild(footerHolder);

                // Load database content
                return fetch(basePath + "/site-content", {
                    method: "GET",
                    cache: "no-store",
                    headers: {
                        Accept: "application/json"
                    }
                })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error(
                                "Site content request failed: " + response.status
                            );
                        }

                        return response.json();
                    })
                    .then(function (content) {
                        applyFooterContent(footerHolder, content, basePath);
                    });
            })
            .catch(function (error) {
                console.error("Common Footer could not be loaded:", error);
            });

        document.querySelectorAll(
            ".copyright:not(.site-copyright)"
        ).forEach(function (copyright) {
            copyright.classList.add("legacy-page-copyright");
            copyright.style.setProperty("display", "none", "important");
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", loadCommonFooter);
    } else {
        loadCommonFooter();
    }
})();
