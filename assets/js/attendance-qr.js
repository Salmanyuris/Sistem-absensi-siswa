document.addEventListener("DOMContentLoaded", function () {
    const panel = document.querySelector(".qr-display-panel");
    const refreshButton = document.getElementById("attendance-qr-refresh");
    const image = document.getElementById("attendance-qr-image");
    const placeholder = document.getElementById("attendance-qr-placeholder");
    const status = document.getElementById("attendance-qr-status");
    const countdown = document.getElementById("attendance-qr-countdown");
    const scanLink = document.getElementById("attendance-qr-link");
    if (!panel || !refreshButton || !image || !status || !countdown) {
        return;
    }

    const endpoint = panel.dataset.qrSessionEndpoint;
    const imageEndpoint = panel.dataset.qrImageEndpoint;
    const csrfToken = panel.dataset.csrfToken;
    const tokenLifetime = Number(panel.dataset.tokenLifetime);
    let expiresAt = 0;
    let creatingSession = false;

    async function createSession() {
        if (creatingSession || refreshButton.disabled) {
            return;
        }

        creatingSession = true;
        refreshButton.disabled = true;
        status.textContent = "Menyiapkan QR baru…";
        try {
            const response = await fetch(endpoint, {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded;charset=UTF-8",
                    "Accept": "application/json"
                },
                body: new URLSearchParams({ csrf_token: csrfToken }),
                credentials: "same-origin",
                cache: "no-store"
            });
            let payload;
            try {
                payload = await response.json();
            } catch (error) {
                throw new Error("Sesi QR perlu dimuat ulang. Muat ulang halaman lalu coba kembali.");
            }
            if (!response.ok || !payload.token || !payload.scan_url) {
                throw new Error(payload.error || "QR baru tidak dapat dibuat saat ini.");
            }

            image.onload = function () {
                status.textContent = "QR aktif. Arahkan kamera HP siswa ke kode ini.";
            };
            image.onerror = function () {
                status.textContent = "Sesi aktif, tetapi gambar QR gagal dimuat. Coba buat QR baru.";
            };
            image.src = imageEndpoint + "?token=" + encodeURIComponent(payload.token) + "&v=" + Date.now();
            image.classList.remove("hidden");
            if (placeholder) {
                placeholder.classList.add("hidden");
            }
            if (scanLink) {
                scanLink.href = payload.scan_url;
                scanLink.classList.remove("hidden");
            }
            expiresAt = Date.now() + Math.min(tokenLifetime, Number(payload.expires_in) || tokenLifetime) * 1000;
            status.textContent = "Memuat gambar QR…";
        } catch (error) {
            expiresAt = 0;
            status.textContent = error instanceof Error ? error.message : "QR baru tidak dapat dibuat saat ini.";
            countdown.textContent = "—";
        } finally {
            creatingSession = false;
            refreshButton.disabled = false;
        }
    }

    refreshButton.addEventListener("click", createSession);
    window.setInterval(function () {
        if (!expiresAt) {
            return;
        }

        const remaining = Math.max(0, Math.ceil((expiresAt - Date.now()) / 1000));
        countdown.textContent = remaining > 0
            ? Math.floor(remaining / 60) + ":" + String(remaining % 60).padStart(2, "0")
            : "memperbarui…";
        if (remaining <= 30) {
            createSession();
        }
    }, 1000);

    if (!refreshButton.disabled) {
        createSession();
    }
});
