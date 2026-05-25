<?php
include 'header.php';
?>
  <!-- FORM -->
  <div class="form-container">

    <div class="form-card">

      <h1 class="form-title">Cadastro</h1>

      <!-- SWITCH -->
      <div class="switch">

      <button
        type="button"
        data-href="cadastro-restaurante.php">

          Sou Restaurante

        </button>

        <button
          type="button"
          class="active-ong">

          Sou ONG

        </button>

      </div>

      <form method="POST" action="functions.php">
        <input type="hidden" name="action" value="cadastroONG">

        <div class="form-section">

          <!-- DADOS ONG -->
          <div class="divider-label">
            Dados da ONG
          </div>

          <div class="grid">

            <div class="field col-4">
              <label>CNPJ <span class="required">*</span></label>

              <input
                type="text"
                name="cnpj"
                id="cnpj"
                maxlength="18"
                placeholder="xx.xxx.xxx/xxxx-xx"
                required>
            </div>

            <div class="field col-6">
              <label>Razão Social <span class="required">*</span></label>

              <input
                type="text"
                name="razao_social"
                id="razao_social"
                required>
            </div>

            <div class="field col-2">
              <label>Sigla</label>

              <input
                type="text"
                name="sigla"
                maxlength="7">
            </div>

            <div class="field col-6">
              <label>Nome Fantasia <span class="required">*</span></label>

              <input
                type="text"
                name="nome_fantasia"
                id="nome_fantasia"
                required>
            </div>

            <div class="field col-6">
              <label>Área de atuação <span class="required">*</span></label>

              <input
                type="text"
                name="area_atuacao"
                placeholder="Ex: Assistência social"
                required>
            </div>

          </div>

          <!-- ENDEREÇO -->
          <div class="divider-label" style="margin-top:20px">
            Endereço
          </div>

          <div class="grid">

            <div class="field col-3">
              <label>CEP <span class="required">*</span></label>

              <input
                type="text"
                name="cep"
                id="cep"
                maxlength="9"
                placeholder="00000-000"
                required>
            </div>

            <div class="field col-5">
              <label>Rua <span class="required">*</span></label>

              <input
                type="text"
                name="rua"
                id="rua"
                required>
            </div>

            <div class="field col-2">
              <label>Número <span class="required">*</span></label>

              <input
                type="text"
                name="numero"
                id="numero"
                required>
            </div>

            <div class="field col-2">
              <label>Complemento</label>

              <input
                type="text"
                name="complemento">
            </div>

            <div class="field col-4">
              <label>Bairro <span class="required">*</span></label>

              <input
                type="text"
                name="bairro"
                id="bairro"
                required>
            </div>

            <div class="field col-5">
              <label>Cidade <span class="required">*</span></label>

              <input
                type="text"
                name="cidade"
                id="cidade"
                required>
            </div>

            <div class="field col-3">
              <label>UF <span class="required">*</span></label>

              <input
                type="text"
                name="uf"
                id="uf"
                maxlength="2"
                required>
            </div>

          </div>

          <!-- CONTATO -->
          <div class="divider-label" style="margin-top:20px">
            Contato
          </div>

          <div class="grid">

            <div class="field col-6">
              <label>Telefone</label>

              <input
                type="text"
                name="telefone"
                id="telefone"
                maxlength="14"
                placeholder="(xx) xxxx-xxxx">
            </div>

            <div class="field col-6">
              <label>Celular (WhatsApp)</label>

              <input
                type="text"
                name="celular"
                id="celular"
                maxlength="15"
                placeholder="(xx) xxxxx-xxxx">
            </div>

            <div class="field col-6">
              <label>E-mail <span class="required">*</span></label>

              <input
                type="email"
                name="email"
                required>
            </div>

            <div class="field col-6">
              <label>Senha <span class="required">*</span></label>

              <input
                type="password"
                name="senha"
                required>
            </div>

          </div>

        </div>

        <!-- BOTÃO -->
        <div class="btn-container">

          <button
            type="submit"
            class="btn-cadastrar">

            Cadastrar ONG

          </button>

        </div>

      </form>

    </div>

  </div>

</div>

<?php include 'footer.php' ?>
