<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(
        getenv('VBS_DB_HOST') ?: '127.0.0.1',
        getenv('VBS_DB_USER') ?: 'root',
        getenv('VBS_DB_PASSWORD') !== false ? getenv('VBS_DB_PASSWORD') : '',
        getenv('VBS_DB_NAME') ?: 'testdb',
        (int) (getenv('VBS_DB_PORT') ?: '3306')
    );
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Vaccination Booking System database connection failed.');
    http_response_code(503);
    exit('Database unavailable. Check the local setup in README.md.');
}
