(function () {
    var authPage = document.querySelector(".auth-page");
    var authCard = document.querySelector(".auth-card");
    var anime = window.anime;
    var prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var navigationStarted = false;
    var authPathPattern = /\/(?:login|register|setup-admin|change-password)\.php$/;

    function canUseNativeDesktopTransition() {
        return window.innerWidth >= 1024
            && typeof document.startViewTransition === "function"
            && typeof window.CSS !== "undefined"
            && typeof window.CSS.supports === "function"
            && window.CSS.supports("view-transition-name: auth-form-panel")
            && !prefersReducedMotion;
    }

    if ("scrollRestoration" in window.history) {
        window.history.scrollRestoration = "manual";
    }
    window.scrollTo(0, 0);

    if (authPage && authCard && anime && !prefersReducedMotion && !canUseNativeDesktopTransition()) {
        var isRegisterPage = /\/register\.php$/.test(window.location.pathname);
        var enteringFrom = isRegisterPage ? 22 : -22;
        var formElements = authCard.querySelectorAll(".auth-form > div, .auth-form > button");
        var intro = anime.timeline({ easing: "easeOutExpo" });

        anime.set(authPage, { opacity: 0, translateX: enteringFrom, scale: 0.99 });
        anime.set(authCard, { opacity: 0, translateY: 14, scale: 0.985 });
        intro
            .add({
                targets: authPage,
                opacity: [0, 1],
                translateX: [enteringFrom, 0],
                scale: [0.99, 1],
                duration: 540
            })
            .add({
                targets: authCard,
                opacity: [0, 1],
                translateY: [14, 0],
                scale: [0.985, 1],
                duration: 440
            }, "-=390");

        if (formElements.length > 0) {
            intro.add({
                targets: formElements,
                opacity: [0, 1],
                translateY: [8, 0],
                delay: anime.stagger(36),
                duration: 300,
                easing: "easeOutCubic"
            }, "-=330");
        }
    }

    document.addEventListener("click", function (event) {
        if (canUseNativeDesktopTransition()) {
            return;
        }

        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        var target = event.target instanceof Element ? event.target : event.target.parentElement;
        var link = target && target.closest("a[href]");
        if (!link || link.hasAttribute("download") || (link.target && link.target !== "_self")) {
            return;
        }

        var destination = new URL(link.href, window.location.href);
        if (
            destination.origin !== window.location.origin ||
            !authPathPattern.test(destination.pathname) ||
            (destination.pathname === window.location.pathname && destination.search === window.location.search) ||
            navigationStarted
        ) {
            return;
        }

        event.preventDefault();
        navigationStarted = true;
        window.scrollTo(0, 0);

        if (!authPage || !anime || prefersReducedMotion) {
            window.location.assign(destination.href);
            return;
        }

        var exitDirection = /\/register\.php$/.test(destination.pathname) ? -1 : 1;
        anime.remove(authPage);
        anime({
            targets: authPage,
            opacity: [1, 0],
            translateX: [0, exitDirection * 30],
            scale: [1, 0.985],
            duration: 260,
            easing: "easeInCubic",
            complete: function () {
                window.location.assign(destination.href);
            }
        });
    });
})();
