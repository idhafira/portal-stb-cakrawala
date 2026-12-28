<?php

/**
 * Entrypoint serverless function untuk Vercel.
 *
 * Semua request yang bukan aset statis diarahkan ke public/index.php
 * agar Laravel menangani routing, middleware, dan session seperti biasa.
 */
require __DIR__.'/../public/index.php';
