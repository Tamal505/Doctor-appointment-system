<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');

$reportId = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT r.*, p.user_id FROM reports r JOIN patients p ON p.id = r.patient_id WHERE r.id = ?");
$stmt->bind_param('i', $reportId);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();

// Make sure this report actually belongs to the logged-in patient
if (!$report || $report['user_id'] != $_SESSION['user_id'] || !$report['file_path']) {
    header('HTTP/1.0 403 Forbidden');
    echo 'You are not allowed to access this file.';
    exit;
}

$filePath = '../uploads/reports/' . basename($report['file_path']);

if (!file_exists($filePath)) {
    header('HTTP/1.0 404 Not Found');
    echo 'File not found.';
    exit;
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;
