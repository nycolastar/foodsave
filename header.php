<?php
require_once 'config.php';

$page = basename($_SERVER['SCRIPT_NAME']);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/svg+xml" href="images/favicon.svg" />
    <?php if ($page == 'index.php' || $page == 'esqueci-senha.php' || $page == 'redefinir-senha.php') { ?>
    <link rel="stylesheet" href="assets/css/stylelogin.css" />
    <?php } else if ($page == 'mapa.php') { ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/mapa.css">
    <?php } else if ($page == 'painel-restaurante.php' || $page == 'painel-ong.php') { ?>
    <link rel="stylesheet" href="assets/css/painel.css">
    <link rel="stylesheet" href="assets/css/style.css"/>
    <?php } else { ?>
    <link rel="stylesheet" href="assets/css/style.css">
    <?php } ?>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
      <title>FoodSave</title>
</head>
<body>
  <?php if ($page != 'index.php' && $page != 'esqueci-senha.php' && $page != 'redefinir-senha.php') { ?>
   <header class="navbar">
    <a href="<?php echo isset($_SESSION['id']) ? ($_SESSION['tipo'] == 'ONG' ? 'painel-ong.php' : 'painel-restaurante.php') : 'home.php'; ?>" class="logo">
        <span class="food">Food</span><span class="save">Save</span>
    </a>
    <nav style="display: flex; align-items: center; gap: 20px; position: relative;">
    <?php if (isset($_SESSION['id'])) { ?>
        <div class="user-menu">
            <button class="user-btn" type="button">
                <span class="material-symbols-outlined">
                    account_circle
                </span>
            </button>
            <div class="user-dropdown" id="userDropdown">
                <div class="user-info">
                    <strong><?php echo $_SESSION['nome']; ?></strong>
                    <small>
                        <?php echo $_SESSION['tipo'] == 'ONG' ? 'ONG' : 'Restaurante'; ?>
                    </small>
                </div>
                <a href="perfil.php">
                    <span class="material-symbols-outlined">person</span>
                    Perfil
                </a>
                <a href="functions.php?action=logout" class="logout-btn">
                    <span class="material-symbols-outlined">logout</span>
                    Sair
                </a>
            </div>
        </div>
    <?php } else { ?>
        <a href="index.php" style="color: white; text-decoration: none; font-weight: 700;">
            Login
        </a>
        <a href="cadastro-restaurante.php" class="btn-nav-cadastrar">
            Cadastrar
        </a>
    <?php } ?>
    </nav>
<!--<ul class="nav-links">
      <li><a href="home.php">Dashboard</a></li>
      <li><a href="mapa.php">Mapa</a></li>
      <li><a href="#">Sobre nós</a></li>
    </ul>
-->
</header>
  <?php } ?>
<?php include 'modals.php'; ?>

  
