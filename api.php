<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

$db_file = 'esudnica.db';
$backup_dir = 'backups/';

if (!file_exists($backup_dir)) { mkdir($backup_dir, 0777, true); }

$today_backup = $backup_dir . 'backup_' . date('Y-m-d') . '.db';
if (file_exists($db_file) && !file_exists($today_backup)) {
    copy($db_file, $today_backup);
    foreach (glob($backup_dir . "*.db") as $file) {
        if (time() - filemtime($file) > 30 * 24 * 60 * 60) unlink($file);
    }
}

try {
    $db = new PDO("sqlite:$db_file");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("CREATE TABLE IF NOT EXISTS system_data (id INTEGER PRIMARY KEY, json_content TEXT)");

    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'GET') {
        $stmt = $db->query("SELECT json_content FROM system_data WHERE id = 1");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo $row ? $row['json_content'] : json_encode([]);
    } 
    elseif ($method === 'POST') {
        $data = file_get_contents('php://input');
        if (!empty($data)) {
            $stmt = $db->prepare("INSERT OR REPLACE INTO system_data (id, json_content) VALUES (1, ?)");
            $stmt->execute([$data]);
            echo json_encode(["status" => "success"]);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>