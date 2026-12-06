(function () {
    document.documentElement.classList.add("auth-motion-ready");

    var navigationStarted = false;
    var authPathPattern = /\/(?:login|register|setup-admin|change-password)\.php$/;

    document.addEventListener("click", function (event) {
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
            navigationStarted ||
            window.matchMedia("(prefers-reduced-motion: reduce)").matches
        ) {
            return;
        }

        event.preventDefault();
        navigationStarted = true;
        document.body.classList.add("auth-page-leaving");
        window.setTimeout(function () {
            window.location.assign(destination.href);
        }, 170);
    });
})();
