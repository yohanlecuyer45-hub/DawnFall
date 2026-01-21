<?php
$title = "DAWNFALL";
$subtitle = "Bienvenue sur le launcher officiel";
$launcherPath = "launcher/DawnfallLauncher.exe";
$lastUpdate = file_exists($launcherPath) ? date("d/m/Y", filemtime($launcherPath)) : "Indisponible";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?> | Launcher Minecraft</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-container">

    <header class="header">
        <?php echo $title; ?>
    </header>

    <main class="main-content">
        <p class="subtitle"><?php echo $subtitle; ?></p>

        <a href="download.php" class="download-btn" download>
            Dawnfall Launcher
        </a>

        <p class="update-text">
            Dernière mise à jour : <strong><?php echo $lastUpdate; ?></strong>
        </p>
    </main>

    <div class="footer">
        @DawnfallStudio
    </div>

</div>

<script src="main.js"></script>
</body>
</html>
