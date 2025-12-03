<?php
// Generates a bcrypt hash for a given password and updates all allotments rows with it.
// Usage (Windows PowerShell):
//   php scripts/seed_passwords.php Pass@123

error_reporting(E_ALL);
ini_set('display_errors', 1);

$pwd = $argv[1] ?? null;
if (!$pwd) {
    fwrite(STDERR, "Usage: php scripts/seed_passwords.php <password>\n");
    exit(1);
}

require_once __DIR__ . '/../config.php'; // uses $con from mysqli_connect

$hash = password_hash($pwd, PASSWORD_DEFAULT);
if ($hash === false) {
    fwrite(STDERR, "Failed to generate bcrypt hash.\n");
    exit(1);
}

// Ensure Password column exists
$colCheck = mysqli_query($con, "SHOW COLUMNS FROM allotments LIKE 'Password'");
if (!$colCheck || mysqli_num_rows($colCheck) === 0) {
    $alter = mysqli_query($con, "ALTER TABLE allotments ADD COLUMN Password varchar(255) NULL AFTER RenteeMemberCount");
    if (!$alter) {
        fwrite(STDERR, "Failed to add Password column: " . mysqli_error($con) . "\n");
        exit(1);
    }
}

$sql = "UPDATE allotments SET Password = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 's', $hash);
if (!mysqli_stmt_execute($stmt)) {
    fwrite(STDERR, "Failed to update rows: " . mysqli_error($con) . "\n");
    exit(1);
}

$affected = mysqli_stmt_affected_rows($stmt);
echo "Updated allotments rows: $affected\n";
echo "Bcrypt hash used: $hash\n";

mysqli_stmt_close($stmt);
mysqli_close($con);
?>