<?php
header('Content-Type: application/json; charset=utf-8');
include "../../config/koneksi.php";

try {
    $idstore   = $_POST['idstore'] ?? '';
    $cashierid = $_POST['cashierid'] ?? '';
    $sku_list  = $_POST['sku_list'] ?? '';

    if ($idstore === '') {
        throw new Exception("idstore wajib diisi");
    }

    $sql = "
        INSERT INTO pos_promo_print_log
            (idstore, print_date, cashierid, sku_list)
        VALUES
            (:idstore, CURRENT_DATE, :cashierid, :sku_list)
        ON CONFLICT (idstore, print_date) DO NOTHING
    ";

    $stmt = $connec->prepare($sql);
    $stmt->execute([
        ':idstore'   => $idstore,
        ':cashierid' => $cashierid,
        ':sku_list'  => $sku_list
    ]);

    echo json_encode([
        "status" => "SUCCESS",
        "message" => "Log promo berhasil disimpan"
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "ERROR",
        "message" => $e->getMessage()
    ]);
}