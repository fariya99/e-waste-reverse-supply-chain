<?php
$host = "localhost"; $user = "root"; $password = ""; $database = "ewaste_rscm";
$conn = mysqli_connect($host, $user, $password, $database);
if (!$conn) {
    die("<div style='font-family:Outfit,sans-serif;padding:40px;color:#b91c1c;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;margin:20px;'>
        <strong>Database Connection Failed</strong><br><small>" . mysqli_connect_error() . "</small></div>");
}
?>
