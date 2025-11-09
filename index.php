<?php
// === Mikrotik Proxy API ===
// Script ini nanti akan dideploy ke Render.com

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$router_ip = "10.65.167.126"; // Ganti dengan IP Mikrotik di jaringan OVPN kamu
$router_user = "admin";       // Username login MikroTik kamu
$router_pass = "010203"; // Password login MikroTik kamu
$router_port = 8728;          // Port API MikroTik (default)

if (!function_exists("mikrotik_query")) {
    function mikrotik_query($ip, $user, $pass, $port, $cmd) {
        $fp = fsockopen($ip, $port, $errno, $errstr, 3);
        if (!$fp) return ["status"=>"error","msg"=>"Tidak bisa konek ke MikroTik: $errstr ($errno)"];
        fwrite($fp, "\x00\x00\x00\x19/login\n=name=$user\n=password=$pass\n\n");
        fwrite($fp, $cmd);
        fclose($fp);
        return ["status"=>"ok","msg"=>"Perintah terkirim ke MikroTik"];
    }
}

$cmd = $_GET['cmd'] ?? 'ping';
$result = mikrotik_query($router_ip, $router_user, $router_pass, $router_port, $cmd);

echo json_encode($result);
?>
