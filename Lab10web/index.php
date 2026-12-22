<?php
// Front controller + router (whitelist)
ob_start();          // supaya header("Location: ...") tetap bisa dipakai di modul
session_start();

define("BASE_URL", "/lab10_php_oop");   // sesuaikan dengan nama folder

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

$routes = [
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",
];

$routeKey = $module . "/" . $page;

// Token CSRF untuk semua form dan API
$_SESSION["csrf_token"] ??= bin2hex(random_bytes(32));

// Halaman yang wajib login
$protected = ["artikel/tambah", "artikel/ubah", "artikel/hapus", "artikel/api-demo"];
if (in_array($routeKey, $protected, true) && !isset($_SESSION["user"])) {
    header("Location: " . BASE_URL . "/auth/login");
    exit;
}

// Semua POST dari halaman wajib membawa token CSRF
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && !hash_equals($_SESSION["csrf_token"], (string)($_POST["csrf"] ?? ""))) {
    http_response_code(403);
    exit("Token CSRF tidak valid. Muat ulang halaman.");
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
