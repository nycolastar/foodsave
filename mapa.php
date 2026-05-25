<?php
require_once 'functions.php';

redirectIfNotLogged();

$foods = montarAlimentosMapa(buscarAlimentosDisponiveis());
$foodsJson = htmlspecialchars(json_encode($foods, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');

include 'header.php';
?>

<div id="map"></div>

<div class="map-legend">
  <div class="legend-dot"></div>
  Alimentos disponiveis
</div>

<div class="map-counter" id="counter">
  Carregando...
</div>

<div class="map-locations">
  <div class="map-locations-header">
    <strong>Locais disponiveis</strong>
    <span id="locationsCount">0</span>
  </div>

  <div class="map-locations-list" id="locationsList">
    <p class="map-empty">Carregando locais...</p>
  </div>
</div>

<?php if ($_SESSION['tipo'] == 'RES') { ?>
  <a href="painel-restaurante.php" class="btn-cadastrar-map">
    + Cadastrar alimento
  </a>
<?php } else { ?>
  <a href="painel-ong.php" class="btn-cadastrar-map">
    Voltar ao painel
  </a>
<?php } ?>

<div
  id="mapData"
  data-foods="<?php echo $foodsJson; ?>"
  data-is-ong="<?php echo $_SESSION['tipo'] == 'ONG' ? '1' : '0'; ?>"
  hidden>
</div>

<div class="side-panel" id="sidePanel">
  <div class="panel-header">
    <div>
      <div class="panel-title" id="panelName">-</div>
      <div class="panel-addr" id="panelAddr">-</div>
    </div>

    <button class="btn-close" type="button" id="closePanelBtn">
      x
    </button>
  </div>

  <div class="panel-body">
    <div class="panel-food-list" id="panelFoodList"></div>
  </div>
</div>

<div class="toast" id="toast">
  Coleta agendada com sucesso!
</div>

<?php include 'footer.php'; ?>
