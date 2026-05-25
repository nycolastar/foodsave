<?php
require_once 'functions.php';

redirectIfNotUserType('ONG');

$alimentos = buscarAlimentosAgendadosOng($_SESSION['id']);

include 'header.php';
?>

<main class="dashboard-wrap">
  <section class="dashboard-header">
    <div>
      <p class="eyebrow">Painel da ONG</p>
      <h1><?php echo htmlspecialchars($_SESSION['nome']); ?></h1>
      <p class="dashboard-subtitle">Acompanhe os alimentos que voce ja agendou.</p>
    </div>

    <a href="mapa.php" class="btn-add">
      <span class="material-symbols-outlined">map</span>
      Abrir mapa
    </a>
  </section>

  <section class="food-list-panel">
    <div class="panel-title-row">
      <div>
        <h2>Coletas agendadas</h2>
        <p><?php echo count($alimentos); ?> item(ns) agendado(s)</p>
      </div>
    </div>

    <?php if (count($alimentos) == 0) { ?>
      <div class="empty-state">
        <span class="material-symbols-outlined">search_off</span>
        <h3>Nenhuma coleta agendada</h3>
        <p>Abra o mapa para encontrar alimentos disponiveis e agendar uma coleta.</p>
      </div>
    <?php } else { ?>
        <div class="food-grid ong-food-grid">
          <?php foreach ($alimentos as $alimento) { ?>
          <?php
            $status = statusAgendamentoOng($alimento);
            $vencido = alimentoVencido($alimento);
          ?>
          <article class="food-card">
            <div class="food-card-top">
              <span class="food-icon material-symbols-outlined">volunteer_activism</span>
              <span class="status-pill <?php echo $status['classe']; ?>"><?php echo $status['texto']; ?></span>
            </div>

            <h3><?php echo htmlspecialchars($alimento['nome_alimento']); ?></h3>

            <p class="food-ong">
              Restaurante:
              <strong><?php echo htmlspecialchars($alimento['restaurante_nome']); ?></strong>
            </p>

            <dl class="food-meta">
              <div>
                <dt>Quantidade</dt>
                <dd><?php echo htmlspecialchars($alimento['quantidade']); ?></dd>
              </div>
              <div>
                <dt>Retirar ate</dt>
                <dd><?php echo formatarDataBr($alimento['retirar_ate']); ?></dd>
              </div>
            </dl>

            <?php if (!empty($alimento['codigo_coleta']) && !$vencido) { ?>
              <div class="pickup-code-box">
                <span>Codigo da coleta</span>
                <strong><?php echo htmlspecialchars($alimento['codigo_coleta']); ?></strong>
              </div>
            <?php } ?>

            <p class="food-address">
              <span class="material-symbols-outlined">location_on</span>
              <?php echo htmlspecialchars(formatarEnderecoAlimento($alimento)); ?>
            </p>

            <?php if (!$vencido) { ?>
              <form method="POST" action="functions.php" class="card-actions">
                <input type="hidden" name="action" value="cancelarAgendamento">
                <input type="hidden" name="alimento_id" value="<?php echo $alimento['id']; ?>">

                <button type="submit" class="btn-card-action btn-cancel">
                  <span class="material-symbols-outlined">event_busy</span>
                  Cancelar agendamento
                </button>
              </form>
            <?php } ?>
          </article>
        <?php } ?>
      </div>
    <?php } ?>
  </section>
</main>

<?php include 'footer.php'; ?>
