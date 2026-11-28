<?php
require __DIR__.'/config.php';
try {
    $count = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
    if ($count === 0) {
        $s=db()->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'admin')");
        $s->execute(['Administrator','admin@example.com',password_hash('GantiPassword123!',PASSWORD_DEFAULT)]);
        echo 'Admin berhasil dibuat. Login: admin@example.com / GantiPassword123! — HAPUS install.php sekarang.';
    } else echo 'Admin sudah tersedia. HAPUS install.php sekarang.';
} catch (Throwable $e) { http_response_code(500); echo 'Database belum siap. Periksa config.php dan import database.sql.'; }
