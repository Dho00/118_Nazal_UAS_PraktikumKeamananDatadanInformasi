<?php
// VERSI RENTAN - SIMULASI SSRF
if (isset($_GET['url'])) {
    $url = $_GET['url'];

    // KERENTANAN:
    // - Tidak ada validasi URL
    // - Tidak ada whitelist
    // - Tidak ada timeout
    $response = @file_get_contents($url);

    if ($response === false) {
        echo "Error: Connection timed out";
    } else {
        echo "<pre>$response</pre>";
    }
}
