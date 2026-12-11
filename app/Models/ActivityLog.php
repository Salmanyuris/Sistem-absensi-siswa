<?php
class ActivityLog
{
    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function record($actor, $action, $entityType, $entityId, $description)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "INSERT INTO activity_logs
                (actor_id, actor_name, action, entity_type, entity_id, description)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan pencatatan aktivitas: " . mysqli_error($this->connection));
        }

        $actorId = isset($actor["id"]) ? (int) $actor["id"] : null;
        $actorName = isset($actor["display_name"]) && is_string($actor["display_name"])
            ? $actor["display_name"]
            : $actor["username"];
        mysqli_stmt_bind_param(
            $statement,
            "isssss",
            $actorId,
            $actorName,
            $action,
            $entityType,
            $entityId,
            $description
        );
        $saved = mysqli_stmt_execute($statement);
        $message = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$saved) {
            throw new RuntimeException("Gagal mencatat aktivitas: " . $message);
        }
    }

    public function countAll()
    {
        $statement = mysqli_prepare($this->connection, "SELECT COUNT(*) FROM activity_logs");
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan jumlah aktivitas: " . mysqli_error($this->connection));
        }
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal menghitung aktivitas: " . $message);
        }

        $count = 0;
        mysqli_stmt_bind_result($statement, $count);
        $fetched = mysqli_stmt_fetch($statement);
        $errorNumber = mysqli_stmt_errno($statement);
        $errorMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if (!$fetched || $errorNumber !== 0) {
            throw new RuntimeException("Gagal membaca jumlah aktivitas: " . $errorMessage);
        }

        return (int) $count;
    }

    public function paginate($limit, $offset)
    {
        $statement = mysqli_prepare(
            $this->connection,
            "SELECT id, actor_name, action, entity_type, entity_id, description, created_at
             FROM activity_logs
             ORDER BY created_at DESC, id DESC
             LIMIT ? OFFSET ?"
        );
        if (!$statement) {
            throw new RuntimeException("Gagal menyiapkan daftar aktivitas: " . mysqli_error($this->connection));
        }

        mysqli_stmt_bind_param($statement, "ii", $limit, $offset);
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException("Gagal memuat daftar aktivitas: " . $message);
        }

        $id = $actorName = $action = $entityType = $entityId = $description = $createdAt = null;
        mysqli_stmt_bind_result(
            $statement,
            $id,
            $actorName,
            $action,
            $entityType,
            $entityId,
            $description,
            $createdAt
        );
        $activities = array();
        while (mysqli_stmt_fetch($statement)) {
            $activities[] = array(
                "id" => (int) $id,
                "actor_name" => $actorName,
                "action" => $action,
                "entity_type" => $entityType,
                "entity_id" => $entityId,
                "description" => $description,
                "created_at" => $createdAt,
            );
        }

        $errorNumber = mysqli_stmt_errno($statement);
        $errorMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($errorNumber !== 0) {
            throw new RuntimeException("Gagal membaca daftar aktivitas: " . $errorMessage);
        }

        return $activities;
    }
}
