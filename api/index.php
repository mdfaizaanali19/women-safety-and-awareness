<?php
declare(strict_types=1);

/**
 * Vercel Serverless Entrypoint for SHEILD
 * Executes the main PHP application from the project root.
 */
chdir(dirname(__DIR__));
require __DIR__ . '/../index.php';
