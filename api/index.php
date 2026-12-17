<?php
// Vercel entrypoint: forward to Laravel's front controller.
//
// Vercel's filesystem is read-only and there is no MySQL on Vercel, so
// the shop runs on SQLite. On first use per function instance, build
// /tmp/database.sqlite from the seeded SQL dump shipped in the
// deployment. Orders placed on Vercel therefore live only in that
// instance's /tmp copy and are lost when the instance recycles.
$target = '/tmp/database.sqlite';
if (! file_exists($target)) {
    $lock = '/tmp/bb-db.lock';
    if (@mkdir($lock)) {
        try {
            if (! file_exists($target)) {
                $pdo = new PDO('sqlite:' . $target);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $sql = file_get_contents(__DIR__ . '/../database/seed.sql');
                $pdo->exec($sql);
            }
        } catch (Throwable $e) {
            error_log('Baby Bloom DB bootstrap failed: ' . $e->getMessage());
        } finally {
            @rmdir($lock);
        }
    } else {
        // Another request in this instance is building the DB; wait briefly.
        for ($i = 0; $i < 10 && ! file_exists($target); $i++) {
            usleep(500000);
        }
    }
}
require __DIR__ . '/../public/index.php';
