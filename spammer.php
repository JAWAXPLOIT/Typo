<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

$target = $data['target'] ?? '';
$payload = $data['payload'] ?? [];

// Kirim langsung ke server NGL
$ch = curl_init($target);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$result = curl_exec($ch);
curl_close($ch);

echo json_encode(['status' => 'sent', 'target' => $target]);
?>