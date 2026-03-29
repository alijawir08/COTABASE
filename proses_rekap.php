<?php
session_start();
include 'koneksi.php';

if (isset($_POST['arsip_data'])) {
    $tgl = date('Y-m-d');
    $bln = date('m');
    $thn = date('Y');

    // 1. Pindahkan data utuh ke tabel rekap
    $query_move = "INSERT INTO rekap_amhs (tanggal, bulan, tahun, channel_no, address, cid, 
                    rx_0200, tx_0200, rx_0400, tx_0400, rx_0600, tx_0600, rx_0800, tx_0800, 
                    rx_1000, tx_1000, rx_1200, tx_1200, rx_1400, tx_1400, rx_1600, tx_1600, 
                    rx_1800, tx_1800, rx_2000, tx_2000, rx_2200, tx_2200, rx_2400, tx_2400)
                   SELECT '$tgl', '$bln', '$thn', channel_no, address, cid, 
                    rx_0200, tx_0200, rx_0400, tx_0400, rx_0600, tx_0600, rx_0800, tx_0800, 
                    rx_1000, tx_1000, rx_1200, tx_1200, rx_1400, tx_1400, rx_1600, tx_1600, 
                    rx_1800, tx_1800, rx_2000, tx_2000, rx_2200, tx_2200, rx_2400, tx_2400 
                   FROM monitoring_amhs";
    
    if(mysqli_query($conn, $query_move)) {
        // 2. Reset tabel harian
        mysqli_query($conn, "UPDATE monitoring_amhs SET 
            rx_0200=NULL, tx_0200=NULL, rx_0400=NULL, tx_0400=NULL, rx_0600=NULL, tx_0600=NULL,
            rx_0800=NULL, tx_0800=NULL, rx_1000=NULL, tx_1000=NULL, rx_1200=NULL, tx_1200=NULL,
            rx_1400=NULL, tx_1400=NULL, rx_1600=NULL, tx_1600=NULL, rx_1800=NULL, tx_1800=NULL,
            rx_2000=NULL, tx_2000=NULL, rx_2200=NULL, tx_2200=NULL, rx_2400=NULL, tx_2400=NULL");
            
        header("Location: monitoring_amhs.php?msg=success");
    }
}