<?php
function write_audit_log($action, $details) {
    $log_file = "audit_log.txt"; // Log file name
    $timestamp = date("Y-m-d H:i:s"); // Current timestamp
    $log_entry = "[$timestamp] $action: $details" . PHP_EOL; // Log format

    file_put_contents($log_file, $log_entry, FILE_APPEND); // Append to log
}
?>