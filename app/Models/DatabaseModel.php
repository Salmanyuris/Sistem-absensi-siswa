<?php

abstract class DatabaseModel
{
    protected $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    protected function beginTransaction($failureMessage)
    {
        if (!mysqli_begin_transaction($this->connection)) {
            throw new RuntimeException($failureMessage . ": " . mysqli_error($this->connection));
        }
    }

    protected function commitTransaction($failureMessage)
    {
        if (!mysqli_commit($this->connection)) {
            $message = mysqli_error($this->connection);
            mysqli_rollback($this->connection);
            throw new RuntimeException($failureMessage . ": " . $message);
        }
    }

    protected function prepareStatement($sql, $failureMessage)
    {
        $statement = mysqli_prepare($this->connection, $sql);
        if (!$statement) {
            throw new RuntimeException($failureMessage . ": " . mysqli_error($this->connection));
        }

        return $statement;
    }

    protected function executeStatement($statement, $failureMessage)
    {
        if (!mysqli_stmt_execute($statement)) {
            $message = mysqli_stmt_error($statement);
            mysqli_stmt_close($statement);
            throw new RuntimeException($failureMessage . ": " . $message);
        }
    }

    protected function closeAfterFetch($statement, $failureMessage)
    {
        $errorNumber = mysqli_stmt_errno($statement);
        $errorMessage = mysqli_stmt_error($statement);
        mysqli_stmt_close($statement);
        if ($errorNumber !== 0) {
            throw new RuntimeException($failureMessage . ": " . $errorMessage);
        }
    }
}
