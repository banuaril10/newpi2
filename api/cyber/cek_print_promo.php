<?php
header('Content-Type: application/json; charset=utf-8');
include "../../config/koneksi.php";

try {
    $idstore = $_GET['idstore'] ?? '';

    if ($idstore === '') {
        throw new Exception("idstore wajib diisi");
    }

    $sql = "
        SELECT pos_promo_print_log_key, print_date, created_at
        FROM pos_promo_print_log
        WHERE idstore = :idstore
          AND print_date = CURRENT_DATE
        LIMIT 1
    ";

    $stmt = $connec->prepare($sql);
    $stmt->execute([':idstore' => $idstore]);

    $log = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "SUCCESS",
        "printed" => $log ? true : false,
        "data" => $log ?: null
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "ERROR",
        "message" => $e->getMessage()
    ]);
}