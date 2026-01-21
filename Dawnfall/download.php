<?php
$file = __DIR__ . "/launcher/DawnfallLauncher.exe";

if (file_exists($file)) {
    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=DawnfallLauncher.exe");
    header("Content-Length: " . filesize($file));
    readfile($file);
    exit;
}

echo "Erreur : launcher introuvable.";
