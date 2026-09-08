<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized access");
}

$tables = [];
$result = mysqli_query($conn, "SHOW TABLES");
while ($row = mysqli_fetch_row($result)) {
    $tables[] = $row[0];
}

$selected_tables = isset($_POST['backup_tables']) ? $_POST['backup_tables'] : [];
if (empty($selected_tables)) {
    header("Location: ../admin/backup_restore.php?error=No tables selected for backup");
    exit();
}

$sqlScript = "SET FOREIGN_KEY_CHECKS = 0;\n\n";

foreach ($tables as $table) {
    if (!in_array($table, $selected_tables)) continue;
    $sqlScript .= "-- TABLE: $table\n";
    // Drop table if exists
    $sqlScript .= "DROP TABLE IF EXISTS `$table`;\n";
    
    // Get table structure
    $query = "SHOW CREATE TABLE `$table`";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_row($result);
    $sqlScript .= $row[1] . ";\n\n";
    
    // Get data
    $query = "SELECT * FROM `$table`";
    $result = mysqli_query($conn, $query);
    $columnCount = mysqli_num_fields($result);
    
    while ($row = mysqli_fetch_row($result)) {
        $sqlScript .= "INSERT INTO `$table` VALUES(";
        for ($j = 0; $j < $columnCount; $j++) {
            if (isset($row[$j])) {
                $row[$j] = addslashes($row[$j]);
                $row[$j] = str_replace("\n", "\\n", $row[$j]);
                $sqlScript .= '"' . $row[$j] . '"';
            } else {
                $sqlScript .= 'NULL';
            }
            if ($j < ($columnCount - 1)) {
                $sqlScript .= ',';
            }
        }
        $sqlScript .= ");\n";
    }
    $sqlScript .= "\n"; 
}

$sqlScript .= "SET FOREIGN_KEY_CHECKS = 1;\n";

$backup_file_name = 'evo_backup_' . date('Y-m-d_H-i-s') . '.sql';

header('Content-Type: application/x-sql');
header('Content-Disposition: attachment; filename=' . $backup_file_name);
echo $sqlScript;
exit();
?>
