<?php
require_once 'functions.php';

redirectIfNotUserType('RES');

$restaurante = buscarRestaurantePorId($_SESSION['id']);
$alimentos = buscarAlimentosRestaurante($_SESSION['id']);

include 'header.php';
?>

<main class="dashboard-wrap">
  <section class="dashboard-header">
    <div>
      <p class="eyebrow">Painel do restaurante</p>
      <h1><?php echo htmlspecialchars($_SESSION['nome']); ?></h1>
      <p class="dashboard-subtitle">Gerencie os alimentos disponiveis para doacao.</p>
    </div>

    <a href="#novo-alimento" class="btn-add">
      <span class="material-symbols-outlined">add_circle</span>
      Adicionar alimento
    </a>
  </section>

  <section class="dashboard-grid">
    <div class="food-list-panel">
      <div class="panel-title-row">
        <div>
          <h2>Alimentos cadastrados</h2>
          <p><?php echo count($alimentos); ?> item(ns) no painel</p>
        </div>
      </div>

      <?php if (count($alimentos) == 0) { ?>
        <div class="empty-state">
          <span class="material-symbols-outlined">inventory_2</span>
          <h3>Nenhum alimento cadastrado</h3>
          <p>Use o formulario ao lado para disponibilizar a primeira doacao.</p>
        </div>
      <?php } else { ?>
        <div class="food-grid">
          <?php foreach ($alimentos as $alimento) { ?>
            <?php
              $status = statusAlimento($alimento);
            ?>
            <article class="food-card">
              <div class="food-card-top">
                <span class="food-icon material-symbols-outlined">restaurant</span>
                <span class="status-pill <?php echo $status['classe']; ?>">
                  <?php echo $status['texto']; ?>
                </span>
              </div>

              <h3><?php echo htmlspecialchars($alimento['nome_alimento']); ?></h3>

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

              <p class="food-address">
                <span class="material-symbols-outlined">location_on</span>
                <?php echo htmlspecialchars(formatarEnderecoAlimento($alimento)); ?>
              </p>

              <p class="food-ong">
                ONG responsavel:
                <strong><?php echo $alimento['ong_nome'] ? htmlspecialchars($alimento['ong_nome']) : 'Aguardando reserva'; ?></strong>
              </p>

              <div class="card-actions">
                <?php if ($alimento['ong_id'] && !coletaConcluida($alimento) && !alimentoVencido($alimento)) { ?>
                  <form method="POST" action="functions.php" class="code-validation-form">
                    <input type="hidden" name="action" value="concluirColeta">
                    <input type="hidden" name="alimento_id" value="<?php echo $alimento['id']; ?>">

                    <input
                      type="text"
                      name="codigo_coleta"
                      maxlength="6"
                      placeholder="Codigo"
                      required>

                    <button type="submit" class="btn-card-action btn-complete">
                      <span class="material-symbols-outlined">task_alt</span>
                      Concluir
                    </button>
                  </form>

                  <form method="POST" action="functions.php">
                    <input type="hidden" name="action" value="cancelarAgendamento">
                    <input type="hidden" name="alimento_id" value="<?php echo $alimento['id']; ?>">

                    <button type="submit" class="btn-card-action btn-cancel">
                      <span class="material-symbols-outlined">event_busy</span>
                      Cancelar
                    </button>
                  </form>
                <?php } ?>

                <form method="POST" action="functions.php">
                  <input type="hidden" name="action" value="excluirAlimento">
                  <input type="hidden" name="alimento_id" value="<?php echo $alimento['id']; ?>">

                  <button type="submit" class="btn-card-action btn-delete">
                    <span class="material-symbols-outlined">delete</span>
                    Excluir
                  </button>
                </form>
              </div>
            </article>
          <?php } ?>
        </div>
      <?php } ?>
    </div>

    <aside class="new-food-panel" id="novo-alimento">
      <h2>Novo alimento</h2>
      <p>Os dados de retirada vem preenchidos com o endereco do restaurante.</p>

      <form method="POST" action="functions.php" class="new-food-form">
        <input type="hidden" name="action" value="cadastrarAlimento">

        <div class="field">
          <label>Nome do alimento <span class="required">*</span></label>
          <input type="text" name="nome_alimento" maxlength="150" placeholder="Ex: Arroz pronto" required>
        </div>

        <div class="form-row">
          <div class="field">
            <label>Quantidade <span class="required">*</span></label>
            <input type="number" name="quantidade" min="1" placeholder="Ex: 10" required>
          </div>

          <div class="field">
            <label>Retirar ate <span class="required">*</span></label>
            <input type="date" name="retirar_ate" required>
          </div>
        </div>

        <div class="divider-label">Endereco de retirada</div>

        <div class="form-row">
          <div class="field">
            <label>CEP <span class="required">*</span></label>
            <input type="text" name="cep" id="cep" maxlength="9" value="<?php echo htmlspecialchars($restaurante['cep'] ?? ''); ?>" required>
          </div>

          <div class="field">
            <label>Numero <span class="required">*</span></label>
            <input type="text" name="numero" id="numero" maxlength="10" value="<?php echo htmlspecialchars($restaurante['numero'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="field">
          <label>Rua <span class="required">*</span></label>
          <input type="text" name="rua" id="rua" maxlength="150" value="<?php echo htmlspecialchars($restaurante['rua'] ?? ''); ?>" required>
        </div>

        <div class="field">
          <label>Complemento</label>
          <input type="text" name="complemento" maxlength="100" value="<?php echo htmlspecialchars($restaurante['complemento'] ?? ''); ?>">
        </div>

        <div class="form-row">
          <div class="field">
            <label>Bairro <span class="required">*</span></label>
            <input type="text" name="bairro" id="bairro" maxlength="100" value="<?php echo htmlspecialchars($restaurante['bairro'] ?? ''); ?>" required>
          </div>

          <div class="field">
            <label>Cidade <span class="required">*</span></label>
            <input type="text" name="cidade" id="cidade" maxlength="100" value="<?php echo htmlspecialchars($restaurante['cidade'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="field uf-field">
          <label>UF <span class="required">*</span></label>
          <input type="text" name="uf" id="uf" maxlength="2" value="<?php echo htmlspecialchars($restaurante['uf'] ?? ''); ?>" required>
        </div>

        <button type="submit" class="btn-submit-food">
          <span class="material-symbols-outlined">save</span>
          Salvar alimento
        </button>
      </form>
    </aside>
  </section>
</main>

<?php include 'footer.php'; ?>
