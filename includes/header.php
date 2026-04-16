<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'MARCH7 | Arquitetura'; ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container navbar-pill-container shadow-sm">
        <a class="navbar-brand" href="index.php">
            <img src="assets/img/logo.png" alt="MARCH7 Logo" class="navbar-logo">
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <!-- Center Menu -->
            <ul class="navbar-nav mx-auto flex-lg-row align-items-center navbar-links-center mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'sobre.php' ? 'active' : ''; ?>" href="sobre.php">Sobre</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'projetos.php' ? 'active' : ''; ?>" href="projetos.php">Projetos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'contato.php' ? 'active' : ''; ?>" href="contato.php">Contato</a>
                </li>
            </ul>
            <!-- Right Button -->
            <div class="d-flex w-sm-100 mt-4 mt-lg-0 justify-content-center">
                <a href="https://wa.me/5598981236885" target="_blank" class="btn btn-outline-quote">ORÇAMENTOS</a>
            </div>
        </div>
    </div>
</nav>

<main>
