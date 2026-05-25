<?php
// Não mostra modais nas páginas de recuperação de senha (elas têm alertas próprios)
$paginaAtual = basename($_SERVER['SCRIPT_NAME']);
$paginasSemModal = ['esqueci-senha.php', 'redefinir-senha.php'];
$mostrarModal = !in_array($paginaAtual, $paginasSemModal);
?>

<?php if (isset($_SESSION['sucesso']) && $mostrarModal): ?>

<div class="modal-sucesso">
    <div class="modal-box sucesso">
        <div class="icon">
            <span class="material-symbols-outlined">check</span>
        </div>

        <h2>
            <?php
            if($_SESSION['sucesso'] == 'login') {
                echo 'Login realizado!';
            } else if($_SESSION['sucesso'] == 'perfil') {
                echo 'Perfil atualizado!';
            } else if($_SESSION['sucesso'] == 'alimento') {
                echo 'Alimento cadastrado!';
            } else if($_SESSION['sucesso'] == 'agendamento') {
                echo 'Coleta agendada!';
            } else if($_SESSION['sucesso'] == 'cancelamento') {
                echo 'Agendamento cancelado!';
            } else if($_SESSION['sucesso'] == 'coleta') {
                echo 'Coleta concluida!';
            } else if($_SESSION['sucesso'] == 'exclusao') {
                echo 'Alimento excluido!';
            } else {
                echo 'Cadastro realizado!';
            }
            ?>
        </h2>

        <p>
            <?php
            if($_SESSION['sucesso'] == 'login') {
                echo 'Seus dados foram validados com sucesso.';
            } else if($_SESSION['sucesso'] == 'perfil') {
                echo 'Seu perfil foi atualizado com sucesso.';
            } else if($_SESSION['sucesso'] == 'alimento') {
                echo 'O alimento foi disponibilizado para as ONGs.';
            } else if($_SESSION['sucesso'] == 'agendamento') {
                echo 'O alimento foi adicionado ao seu painel.';
            } else if($_SESSION['sucesso'] == 'cancelamento') {
                echo 'O alimento voltou a ficar disponivel.';
            } else if($_SESSION['sucesso'] == 'coleta') {
                echo 'O codigo foi validado e a coleta foi concluida.';
            } else if($_SESSION['sucesso'] == 'exclusao') {
                echo 'O alimento foi removido do painel.';
            } else {
                echo 'Seus dados foram cadastrados com sucesso.';
            }
            ?>
        </p>
    </div>
</div>

<?php endif; ?>

<?php if (isset($_SESSION['erro']) && $mostrarModal): ?>

<div class="modal-erro">
    <div class="modal-box erro">
        <button class="modal-close" type="button" aria-label="Fechar modal">
            <span class="material-symbols-outlined">close</span>
        </button>

        <div class="icon">
            <span class="material-symbols-outlined">error</span>
        </div>

        <h2>Erro</h2>

        <p>
            <?php
            $erro = $_SESSION['erro'];

            if ($erro == 'duplicado') {
                echo 'Esse CNPJ e/ou EMAIL ja esta cadastrado.';
            } else if($erro == 'loginemail') {
                echo 'Esse email nao esta cadastrado.';
            } else if($erro == 'loginsenha') {
                echo 'A senha esta incorreta.';
            } else if($erro == 'erroperfil') {
                echo 'Erro ao atualizar perfil.';
            } else if($erro == 'erroalimento') {
                echo 'Erro ao cadastrar alimento. Confira os campos e tente novamente.';
            } else if($erro == 'acesso') {
                echo 'Voce precisa estar logado para acessar essa area.';
            } else if($erro == 'erroagendamento') {
                echo 'Erro ao agendar coleta. Tente novamente.';
            } else if($erro == 'indisponivel') {
                echo 'Esse alimento ja foi agendado por outra ONG.';
            } else if($erro == 'errocancelamento') {
                echo 'Erro ao cancelar agendamento. Tente novamente.';
            } else if($erro == 'codigocoleta') {
                echo 'Codigo da coleta invalido ou coleta indisponivel.';
            } else if($erro == 'erroexclusao') {
                echo 'Erro ao excluir alimento. Tente novamente.';
            } else {
                echo 'Ocorreu um erro.';
            }
            ?>
        </p>
    </div>
</div>

<?php endif; ?>

<?php
unset($_SESSION['erro']);
unset($_SESSION['sucesso']);
?>
