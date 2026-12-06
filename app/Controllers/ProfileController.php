<?php
require_once __DIR__ . "/../../app-helpers.php";
require_once __DIR__ . "/../../koneksi.php";

class ProfileController
{
    const MAX_PROFILE_PHOTO_BYTES = 2097152;

    private $connection;

    public function __construct()
    {
        auth_require_authenticated();
        $this->connection = $GLOBALS["koneksi"];
    }

    public function handlePost()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            return;
        }

        require_csrf_token($_POST);
        $displayName = request_string($_POST, "display_name");
        $jobTitle = request_string($_POST, "job_title");

        $validationError = "";
        if (!preg_match('/^[\p{L}\p{M}][\p{L}\p{M} .\'-]{1,79}$/u', $displayName)) {
            $validationError = "Nama lengkap harus terdiri dari 2–80 huruf.";
        } elseif ($jobTitle !== ""
            && !preg_match('/^[\p{L}\p{M}\p{N}][\p{L}\p{M}\p{N} .,&()\/-]{0,79}$/u', $jobTitle)
        ) {
            $validationError = "Jabatan hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.";
        }
        if ($validationError !== "") {
            $this->flash("error", $validationError);
            redirect_to("index.php?page=profile");
        }

        $currentUser = auth_current_user();
        $oldPhoto = isset($currentUser["profile_photo"]) && is_string($currentUser["profile_photo"])
            ? $currentUser["profile_photo"]
            : "";
        $upload = $this->storeProfilePhoto(isset($_FILES["profile_photo"]) ? $_FILES["profile_photo"] : null);
        if ($upload["error"] !== "") {
            $this->flash("error", $upload["error"]);
            redirect_to("index.php?page=profile");
        }

        $profilePhoto = $upload["uploaded"] ? $upload["filename"] : ($oldPhoto !== "" ? $oldPhoto : null);
        if (!$upload["uploaded"] && request_string($_POST, "remove_photo") === "1") {
            $profilePhoto = null;
        }

        $statement = mysqli_prepare(
            $this->connection,
            "UPDATE admin_users
             SET display_name = ?, job_title = ?, profile_photo = ?
             WHERE id = ? AND status = 'active'"
        );
        if (!$statement) {
            error_log("Profile update preparation failed: " . mysqli_error($this->connection));
            if ($upload["uploaded"]) {
                $this->deleteProfilePhoto($upload["filename"]);
            }
            $this->flash("error", "Profil tidak dapat disimpan saat ini. Coba lagi nanti.");
            redirect_to("index.php?page=profile");
        }

        $userId = (int) $currentUser["id"];
        mysqli_stmt_bind_param($statement, "sssi", $displayName, $jobTitle, $profilePhoto, $userId);
        $saved = mysqli_stmt_execute($statement);
        if (!$saved) {
            error_log("Profile update failed: " . mysqli_stmt_error($statement));
        }
        mysqli_stmt_close($statement);

        if (!$saved) {
            if ($upload["uploaded"]) {
                $this->deleteProfilePhoto($upload["filename"]);
            }
            $this->flash("error", "Profil tidak dapat disimpan saat ini. Coba lagi nanti.");
            redirect_to("index.php?page=profile");
        }

        $_SESSION["auth_user"]["display_name"] = $displayName;
        $_SESSION["auth_user"]["job_title"] = $jobTitle;
        $_SESSION["auth_user"]["profile_photo"] = $profilePhoto;

        if ($oldPhoto !== "" && $oldPhoto !== $profilePhoto) {
            $this->deleteProfilePhoto($oldPhoto);
        }

        $this->flash("success", "Profil berhasil diperbarui.");
        redirect_to("index.php?page=profile");
    }

    public function index()
    {
        $notice = isset($_SESSION["profile_notice"]) && is_array($_SESSION["profile_notice"])
            ? $_SESSION["profile_notice"]
            : null;
        unset($_SESSION["profile_notice"]);

        $currentUser = auth_current_user();
        $profilePhotoUrl = auth_profile_photo_url(
            isset($currentUser["profile_photo"]) ? $currentUser["profile_photo"] : ""
        );
        $roleLabel = $currentUser["role"] === "admin" ? "Administrator" : "Guru";
        $csrfToken = csrf_token();
        include __DIR__ . "/../Views/profile/index.php";
    }

    private function storeProfilePhoto($file)
    {
        if ($file === null || (isset($file["error"]) && $file["error"] === UPLOAD_ERR_NO_FILE)) {
            return array("uploaded" => false, "filename" => "", "error" => "");
        }
        if (
            !is_array($file)
            || !isset($file["error"], $file["tmp_name"], $file["size"])
            || !is_int($file["error"])
            || !is_string($file["tmp_name"])
            || !is_numeric($file["size"])
        ) {
            return array("uploaded" => false, "filename" => "", "error" => "Data foto tidak valid.");
        }
        if ($file["error"] !== UPLOAD_ERR_OK) {
            $message = $file["error"] === UPLOAD_ERR_INI_SIZE || $file["error"] === UPLOAD_ERR_FORM_SIZE
                ? "Ukuran foto melebihi batas 2 MB."
                : "Foto tidak berhasil diunggah. Pilih file lain dan coba lagi.";
            return array("uploaded" => false, "filename" => "", "error" => $message);
        }
        if ((int) $file["size"] < 1 || (int) $file["size"] > self::MAX_PROFILE_PHOTO_BYTES) {
            return array("uploaded" => false, "filename" => "", "error" => "Ukuran foto harus maksimal 2 MB.");
        }
        if (!is_uploaded_file($file["tmp_name"])) {
            return array("uploaded" => false, "filename" => "", "error" => "Unggahan foto tidak valid.");
        }

        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        if (!$fileInfo) {
            error_log("Profile photo upload requires the PHP fileinfo extension.");
            return array("uploaded" => false, "filename" => "", "error" => "Unggah foto belum tersedia. Hubungi administrator.");
        }
        $mimeType = finfo_file($fileInfo, $file["tmp_name"]);
        finfo_close($fileInfo);

        $extensions = array(
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp",
        );
        $imageInfo = @getimagesize($file["tmp_name"]);
        if (
            !is_string($mimeType)
            || !isset($extensions[$mimeType])
            || $imageInfo === false
            || !isset($imageInfo["mime"], $imageInfo[0], $imageInfo[1])
            || $imageInfo["mime"] !== $mimeType
            || $imageInfo[0] < 1
            || $imageInfo[1] < 1
            || $imageInfo[0] > 4000
            || $imageInfo[1] > 4000
        ) {
            return array("uploaded" => false, "filename" => "", "error" => "Gunakan foto JPG, PNG, atau WebP dengan ukuran gambar maksimal 4000 × 4000 piksel.");
        }

        $directory = __DIR__ . "/../../assets/uploads/profiles";
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            error_log("Profile photo upload directory could not be created.");
            return array("uploaded" => false, "filename" => "", "error" => "Penyimpanan foto profil tidak tersedia saat ini.");
        }

        $filename = bin2hex(random_bytes(16)) . "." . $extensions[$mimeType];
        if (!move_uploaded_file($file["tmp_name"], $directory . DIRECTORY_SEPARATOR . $filename)) {
            error_log("Profile photo could not be moved into the upload directory.");
            return array("uploaded" => false, "filename" => "", "error" => "Foto tidak dapat disimpan. Coba lagi nanti.");
        }

        return array("uploaded" => true, "filename" => $filename, "error" => "");
    }

    private function deleteProfilePhoto($filename)
    {
        $path = $this->profilePhotoPath($filename);
        if ($path !== null && is_file($path) && !unlink($path)) {
            error_log("Unable to remove an outdated profile photo.");
        }
    }

    private function profilePhotoPath($filename)
    {
        if (!is_string($filename) || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $filename)) {
            return null;
        }

        return __DIR__ . "/../../assets/uploads/profiles/" . $filename;
    }

    private function flash($type, $message)
    {
        $_SESSION["profile_notice"] = array("type" => $type, "message" => $message);
    }
}
