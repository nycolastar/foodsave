<?php
include 'header.php';

if(!isset($_SESSION['id'])) {
    header('Location: home.php');
    exit;
}

$pdo = mysql_pdo_conn();

$tabela = $_SESSION['tipo'] == 'ONG'
    ? 'ONG'
    : 'RESTAURANTE';

$campoExtraName = $_SESSION['tipo'] == 'ONG'
    ? 'area_atuacao'
    : 'tipo_culinaria';

$campoExtraLabel = $_SESSION['tipo'] == 'ONG'
    ? 'Area de atuacao'
    : 'Tipo de culinaria';

$query = $pdo->prepare("
    SELECT * FROM $tabela
    WHERE id = ?
");
$query->execute([$_SESSION['id']]);
$usuario = $query->fetch();
?>

<div class="form-container">
    <div class="form-card">
        <h1 class="form-title">Editar Perfil</h1>

        <form method="POST" action="functions.php">
            <input type="hidden" name="action" value="editarPerfil">

            <div class="form-section">
                <div class="divider-label">Dados</div>

                <div class="grid">
                    <div class="field col-4">
                        <label>CNPJ <span class="required">*</span></label>
                        <input type="text" name="cnpj" id="cnpj" maxlength="18" value="<?= $usuario['cnpj'] ?>" required>
                    </div>

                    <div class="field col-6">
                        <label>Razao Social <span class="required">*</span></label>
                        <input type="text" name="razao_social" value="<?= $usuario['razao_social'] ?>" required>
                    </div>

                    <div class="field col-2">
                        <label>Sigla</label>
                        <input type="text" name="sigla" maxlength="7" value="<?= $usuario['sigla'] ?>">
                    </div>

                    <div class="field col-6">
                        <label>Nome Fantasia <span class="required">*</span></label>
                        <input type="text" name="nome_fantasia" value="<?= $usuario['nome_fantasia'] ?>" required>
                    </div>

                    <div class="field col-6">
                        <label><?= $campoExtraLabel ?> <span class="required">*</span></label>
                        <input type="text" name="<?= $campoExtraName ?>" value="<?= $usuario[$campoExtraName] ?>" required>
                    </div>
                </div>

                <div class="divider-label" style="margin-top:20px">Endereco</div>

                <div class="grid">
                    <div class="field col-3">
                        <label>CEP <span class="required">*</span></label>
                        <input type="text" name="cep" id="cep" maxlength="9" value="<?= $usuario['cep'] ?>" required>
                    </div>

                    <div class="field col-5">
                        <label>Rua <span class="required">*</span></label>
                        <input type="text" name="rua" value="<?= $usuario['rua'] ?>" required>
                    </div>

                    <div class="field col-2">
                        <label>Numero <span class="required">*</span></label>
                        <input type="text" name="numero" value="<?= $usuario['numero'] ?>" required>
                    </div>

                    <div class="field col-2">
                        <label>Complemento</label>
                        <input type="text" name="complemento" value="<?= $usuario['complemento'] ?>">
                    </div>

                    <div class="field col-4">
                        <label>Bairro <span class="required">*</span></label>
                        <input type="text" name="bairro" value="<?= $usuario['bairro'] ?>" required>
                    </div>

                    <div class="field col-5">
                        <label>Cidade <span class="required">*</span></label>
                        <input type="text" name="cidade" value="<?= $usuario['cidade'] ?>" required>
                    </div>

                    <div class="field col-3">
                        <label>UF <span class="required">*</span></label>
                        <input type="text" name="uf" maxlength="2" value="<?= $usuario['uf'] ?>" required>
                    </div>
                </div>

                <div class="divider-label" style="margin-top:20px">Contato</div>

                <div class="grid">
                    <div class="field col-6">
                        <label>Telefone</label>
                        <input type="text" name="telefone" value="<?= $usuario['telefone'] ?>">
                    </div>

                    <div class="field col-6">
                        <label>Celular</label>
                        <input type="text" name="celular" value="<?= $usuario['celular'] ?>">
                    </div>

                    <div class="field col-6">
                        <label>E-mail <span class="required">*</span></label>
                        <input type="email" name="email" value="<?= $usuario['email'] ?>" required>
                    </div>
                </div>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn-cadastrar">Salvar alteracoes</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
