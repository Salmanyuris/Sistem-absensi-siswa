document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("primary-sidebar");
    const appShell = document.querySelector(".app-shell");
    const menuToggle = document.querySelector(".menu-toggle");
    const collapseToggle = document.querySelector(".sidebar-collapse-toggle");
    const backdrop = document.querySelector(".sidebar-backdrop");
    const profileMenu = document.querySelector(".profile-menu");
    const profileTrigger = document.querySelector(".profile-trigger");
    const profilePanel = document.querySelector(".profile-menu-panel");
    const profilePhotoInput = document.getElementById("profile_photo");
    const profilePhotoFilename = document.getElementById("profile-photo-filename");
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let backdropTimeout;
    let profileAnimationVersion = 0;

    function setProfileMenuOpen(isOpen, restoreFocus) {
        if (!profileMenu || !profileTrigger || !profilePanel) {
            return;
        }

        const animationVersion = ++profileAnimationVersion;
        profileMenu.classList.toggle("is-open", isOpen);
        profileTrigger.setAttribute("aria-expanded", String(isOpen));

        if (isOpen) {
            profilePanel.hidden = false;
            if (window.anime && !prefersReducedMotion) {
                window.anime.remove(profilePanel);
                window.anime({
                    targets: profilePanel,
                    opacity: [0, 1],
                    translateY: [-8, 0],
                    scale: [0.98, 1],
                    duration: 220,
                    easing: "easeOutCubic"
                });
            }
        } else if (profilePanel.hidden || !window.anime || prefersReducedMotion) {
            profilePanel.hidden = true;
        } else {
            window.anime.remove(profilePanel);
            window.anime({
                targets: profilePanel,
                opacity: [1, 0],
                translateY: [0, -6],
                scale: [1, 0.985],
                duration: 140,
                easing: "easeInQuad",
                complete: function () {
                    if (animationVersion === profileAnimationVersion) {
                        profilePanel.hidden = true;
                    }
                }
            });
        }

        if (restoreFocus) {
            profileTrigger.focus();
        }
    }

    if (profileMenu && profileTrigger && profilePanel) {
        profileTrigger.addEventListener("click", function () {
            setProfileMenuOpen(!profileMenu.classList.contains("is-open"), false);
        });

        document.addEventListener("click", function (event) {
            if (!profileMenu.contains(event.target) && profileMenu.classList.contains("is-open")) {
                setProfileMenuOpen(false, false);
            }
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && profileMenu.classList.contains("is-open")) {
                setProfileMenuOpen(false, true);
            }
        });
    }

    if (profilePhotoInput && profilePhotoFilename) {
        profilePhotoInput.addEventListener("change", function () {
            const selectedFile = profilePhotoInput.files && profilePhotoInput.files.length > 0
                ? profilePhotoInput.files[0]
                : null;
            profilePhotoFilename.textContent = selectedFile ? selectedFile.name : "Belum ada foto baru dipilih.";
        });
    }

    if (!sidebar || !menuToggle || !backdrop) {
        return;
    }

    const collapseStorageKey = "absensi-sidebar-collapsed";

    function setCollapsedState(isCollapsed) {
        if (!appShell || !collapseToggle) {
            return;
        }

        appShell.classList.toggle("sidebar-collapsed", isCollapsed);
        collapseToggle.setAttribute("aria-expanded", String(!isCollapsed));
        collapseToggle.setAttribute("aria-label", isCollapsed ? "Perluas sidebar" : "Ciutkan sidebar");
        collapseToggle.title = isCollapsed ? "Perluas sidebar" : "Ciutkan sidebar";
    }

    if (appShell && collapseToggle) {
        setCollapsedState(window.innerWidth > 820 && window.localStorage.getItem(collapseStorageKey) === "true");

        collapseToggle.addEventListener("click", function () {
            const isCollapsed = !appShell.classList.contains("sidebar-collapsed");
            setCollapsedState(isCollapsed);
            window.localStorage.setItem(collapseStorageKey, String(isCollapsed));
        });
    }

    function closeSidebar(restoreFocus) {
        sidebar.classList.remove("is-open");
        backdrop.classList.remove("is-visible");
        menuToggle.setAttribute("aria-expanded", "false");
        menuToggle.setAttribute("aria-label", "Buka menu navigasi");
        document.body.classList.remove("sidebar-open");
        window.clearTimeout(backdropTimeout);
        backdropTimeout = window.setTimeout(function () {
            if (!sidebar.classList.contains("is-open")) {
                backdrop.hidden = true;
            }
        }, 240);

        if (restoreFocus) {
            menuToggle.focus();
        }
    }

    function openSidebar() {
        window.clearTimeout(backdropTimeout);
        backdrop.hidden = false;
        window.requestAnimationFrame(function () {
            backdrop.classList.add("is-visible");
        });
        sidebar.classList.add("is-open");
        menuToggle.setAttribute("aria-expanded", "true");
        menuToggle.setAttribute("aria-label", "Tutup menu navigasi");
        document.body.classList.add("sidebar-open");

        const firstLink = sidebar.querySelector(".side-nav a");
        if (firstLink) {
            firstLink.focus();
        }
    }

    menuToggle.addEventListener("click", function () {
        if (sidebar.classList.contains("is-open")) {
            closeSidebar(true);
        } else {
            openSidebar();
        }
    });

    backdrop.addEventListener("click", function () {
        closeSidebar(true);
    });

    sidebar.addEventListener("click", function (event) {
        if (event.target.closest("a[href]")) {
            closeSidebar(false);
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && sidebar.classList.contains("is-open")) {
            closeSidebar(true);
        }
    });

    window.addEventListener("resize", function () {
        if (window.innerWidth <= 820 && appShell && collapseToggle) {
            setCollapsedState(false);
        } else if (appShell && collapseToggle) {
            setCollapsedState(window.localStorage.getItem(collapseStorageKey) === "true");
        }

        if (window.innerWidth > 820 && sidebar.classList.contains("is-open")) {
            closeSidebar(false);
        }
    });
});
