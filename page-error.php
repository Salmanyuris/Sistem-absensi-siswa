<?php
$errorTitle = isset($errorTitle) ? $errorTitle : "Halaman tidak tersedia";
$errorMessage = isset($errorMessage) ? $errorMessage : "Terjadi kesalahan saat memuat halaman.";
$errorDetail = isset($errorDetail) ? $errorDetail : "";
$errorBackUrl = isset($errorBackUrl) ? $errorBackUrl : "index.php?page=home";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($errorTitle, ENT_QUOTES, "UTF-8") ?> | Absensi Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/tailwind.css">
</head>

<body class="min-h-screen bg-slate-50 px-4 py-8 font-sans text-slate-800">
    <main class="edit-page mx-auto flex min-h-[calc(100vh-4rem)] w-full max-w-xl items-center justify-center">
        <section class="edit-card w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-xl font-semibold tracking-tight"><?= htmlspecialchars($errorTitle, ENT_QUOTES, "UTF-8") ?></h1>
            <p class="edit-subtitle mt-2 text-sm text-slate-500"><?= htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8") ?></p>
            <?php if ($errorDetail !== "") { ?>
                <p class="database-notice-detail mt-3 rounded-lg bg-slate-50 p-3 text-xs text-slate-600"><?= htmlspecialchars($errorDetail, ENT_QUOTES, "UTF-8") ?></p>
            <?php } ?>
            <a href="<?= htmlspecialchars($errorBackUrl, ENT_QUOTES, "UTF-8") ?>" class="btn mt-6 inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white no-underline transition hover:bg-blue-800">Kembali</a>
        </section>
    </main>
</body>

</html>
