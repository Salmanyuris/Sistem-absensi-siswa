document.addEventListener("click", function (event) {
    const target = event.target instanceof Element ? event.target : null;
    const button = target ? target.closest("[data-password-toggle]") : null;
    if (!button) {
        return;
    }

    const inputId = button.getAttribute("aria-controls");
    const input = inputId ? document.getElementById(inputId) : null;
    if (!input) {
        return;
    }

    const isVisible = input.type === "password";
    input.type = isVisible ? "text" : "password";
    button.setAttribute("aria-pressed", String(isVisible));
    button.setAttribute("aria-label", isVisible ? "Sembunyikan kata sandi" : "Tampilkan kata sandi");

    const visibleIcon = button.querySelector("[data-password-visible]");
    const hiddenIcon = button.querySelector("[data-password-hidden]");
    if (visibleIcon && hiddenIcon) {
        visibleIcon.classList.toggle("hidden", isVisible);
        hiddenIcon.classList.toggle("hidden", !isVisible);
    }
});
