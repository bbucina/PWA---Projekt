<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' – Kuharica.hr' : 'Kuharica.hr – Recepti za svaki dan'; ?></title>
    <link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>css/style.css">
</head>
<body>

<header>
    <a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php">
        <div class="site-title"><span>K</span>uharica.hr</div>
    </a>
    <div class="site-tagline">Recepti za svaki dan</div>
</header>

<nav>
    <ul>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php" 
               class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Početna</a></li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>recepti.php" 
               class="<?php echo ($current_page == 'recepti.php') ? 'active' : ''; ?>">Recepti</a></li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>kategorija.php?kategorija=dorucak" 
               class="<?php echo (isset($_GET['kategorija']) && $_GET['kategorija'] == 'dorucak') ? 'active' : ''; ?>">Doručak</a></li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>kategorija.php?kategorija=rucak" 
               class="<?php echo (isset($_GET['kategorija']) && $_GET['kategorija'] == 'rucak') ? 'active' : ''; ?>">Ručak</a></li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>kategorija.php?kategorija=vecera" 
               class="<?php echo (isset($_GET['kategorija']) && $_GET['kategorija'] == 'vecera') ? 'active' : ''; ?>">Večera</a></li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>kategorija.php?kategorija=desert" 
               class="<?php echo (isset($_GET['kategorija']) && $_GET['kategorija'] == 'desert') ? 'active' : ''; ?>">Deserti</a></li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>o-nama.php" 
               class="<?php echo ($current_page == 'o-nama.php') ? 'active' : ''; ?>">O nama</a></li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>kontakt.php" 
               class="<?php echo ($current_page == 'kontakt.php') ? 'active' : ''; ?>">Kontakt</a></li>

        <?php if (isset($_SESSION['korisnik_id'])): ?>
            <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>unos.php" 
                   class="<?php echo ($current_page == 'unos.php') ? 'active' : ''; ?>">+ Dodaj recept</a></li>
            <?php if (isset($_SESSION['razina']) && $_SESSION['razina'] > 0): ?>
                <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>administrator.php" 
                       class="<?php echo ($current_page == 'administrator.php') ? 'active' : ''; ?>">Admin</a></li>
            <?php endif; ?>
            <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>odjava.php">Odjava (<?php echo htmlspecialchars($_SESSION['korisnik_ime']); ?>)</a></li>
        <?php else: ?>
            <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>prijava.php" 
                   class="<?php echo ($current_page == 'prijava.php') ? 'active' : ''; ?>">Prijava</a></li>
        <?php endif; ?>
    </ul>
</nav>
