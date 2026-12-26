<?php

/**
 * Entry point aplikasi Laravel untuk Vercel Serverless Functions.
 *
 * Runtime `vercel-php@0.9.0` menjalankan PHP built-in server dengan
 * document root `/var/task/user` dan router file ini. Semua request non-static
 * diarahkan ke sini oleh `vercel.json`, lalu Laravel membaca URI asli melalui
 * `Request::capture()` sehingga seluruh route (/admin/*, /up, dll.) tetap bekerja.
 *
 * Untuk uji lokal: php -S localhost:8000 api/index.php
 */

require __DIR__.'/../public/index.php';
