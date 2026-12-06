document.addEventListener("click", function (event) {
    var button = event.target.closest("[data-password-toggle]");
    if (!button) {
        return;
    }

    var input = document.getElementById(button.getAttribute("aria-controls"));
    if (!input) {
        return;
    }

    var isVisible = input.type === "password";
    input.type = isVisible ? "text" : "password";
    button.setAttribute("aria-pressed", String(isVisible));
    button.setAttribute("aria-label", isVisible ? "Sembunyikan kata sandi" : "Tampilkan kata sandi");

    var visibleIcon = button.querySelector("[data-password-visible]");
    var hiddenIcon = button.querySelector("[data-password-hidden]");
    if (visibleIcon && hiddenIcon) {
        visibleIcon.classList.toggle("hidden", isVisible);
        hiddenIcon.classList.toggle("hidden", !isVisible);
    }
});
