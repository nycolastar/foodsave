<?php
require_once 'config.php';

$pdo = mysql_pdo_conn();

function redirectIfNotLogged() {
    if (!isset($_SESSION['id'])) {
        header('Location: home.php');
        exit;
    }
}

function redirectIfNotUserType($tipo) {
    if (!isset($_SESSION['id']) || $_SESSION['tipo'] != $tipo) {
        header('Location: home.php');
        exit;
    }
}

function buscarRestaurantePorId($id) {
    $pdo = mysql_pdo_conn();
    $stmt = $pdo->prepare("SELECT * FROM RESTAURANTE WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function buscarAlimentosRestaurante($restauranteId) {
    $pdo = mysql_pdo_conn();
    $stmt = $pdo->prepare("
        SELECT
            a.*,
            o.nome_fantasia AS ong_nome
        FROM cadastrar_alimento a
        LEFT JOIN ONG o ON o.id = a.ong_id
        WHERE a.restaurante_id = ?
        ORDER BY a.criado_em DESC
    ");
    $stmt->execute([$restauranteId]);
    return $stmt->fetchAll();
}

function buscarAlimentosDisponiveis() {
    $pdo = mysql_pdo_conn();
    $stmt = $pdo->prepare("
        SELECT
            a.*,
            r.nome_fantasia AS restaurante_nome
        FROM cadastrar_alimento a
        INNER JOIN RESTAURANTE r ON r.id = a.restaurante_id
        WHERE a.ong_id IS NULL
        AND a.retirar_ate >= CURDATE()
        ORDER BY a.retirar_ate ASC, a.criado_em DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

function buscarAlimentosAgendadosOng($ongId) {
    $pdo = mysql_pdo_conn();
    $stmt = $pdo->prepare("
        SELECT
            a.*,
            r.nome_fantasia AS restaurante_nome
        FROM cadastrar_alimento a
        INNER JOIN RESTAURANTE r ON r.id = a.restaurante_id
        WHERE a.ong_id = ?
        ORDER BY a.retirar_ate ASC, a.criado_em DESC
    ");
    $stmt->execute([$ongId]);
    return $stmt->fetchAll();
}

function formatarEnderecoAlimento($alimento) {
    return $alimento['rua'] . ', ' . $alimento['numero'] . ' - ' . $alimento['bairro'] . ', ' . $alimento['cidade'] . '/' . $alimento['uf'];
}

function formatarEnderecoBuscaAlimento($alimento) {
    return $alimento['rua'] . ', ' . $alimento['numero'] . ', ' . $alimento['bairro'] . ', ' . $alimento['cidade'] . ', ' . $alimento['uf'] . ', Brasil';
}

function formatarDataBr($data) {
    return date('d/m/Y', strtotime($data));
}

function alimentoVencido($alimento) {
    return strtotime($alimento['retirar_ate']) < strtotime(date('Y-m-d'));
}

function coletaConcluida($alimento) {
    return !empty($alimento['coleta_concluida_em']);
}

function gerarCodigoColeta() {
    return strtoupper(bin2hex(random_bytes(3)));
}

function statusAlimento($alimento) {
    if (coletaConcluida($alimento)) {
        return [
            'texto' => 'Concluida',
            'classe' => 'completed'
        ];
    }

    if (alimentoVencido($alimento)) {
        return [
            'texto' => $alimento['ong_id'] ? 'Nao realizado' : 'Vencido',
            'classe' => 'expired'
        ];
    }

    return [
        'texto' => $alimento['ong_id'] ? 'Reservado' : 'Disponivel',
        'classe' => $alimento['ong_id'] ? 'reserved' : 'available'
    ];
}

function statusAgendamentoOng($alimento) {
    if (coletaConcluida($alimento)) {
        return [
            'texto' => 'Concluida',
            'classe' => 'completed'
        ];
    }

    if (alimentoVencido($alimento)) {
        return [
            'texto' => 'Nao realizado',
            'classe' => 'expired'
        ];
    }

    return [
        'texto' => 'Agendado',
        'classe' => 'reserved'
    ];
}

function montarAlimentosMapa($alimentos) {
    return array_map(function($alimento) {
        return [
            'id' => $alimento['id'],
            'restaurant' => $alimento['restaurante_nome'],
            'name' => $alimento['nome_alimento'],
            'qty' => $alimento['quantidade'],
            'deadline' => formatarDataBr($alimento['retirar_ate']),
            'address' => formatarEnderecoAlimento($alimento),
            'searchAddress' => formatarEnderecoBuscaAlimento($alimento),
            'cep' => $alimento['cep'],
            'cidade' => $alimento['cidade'],
            'uf' => $alimento['uf']
        ];
    }, $alimentos);
}

//
// CADASTRO ONG
//

if(isset($_POST['action']) && $_POST['action'] == 'cadastroONG') {
    try {
        $id = NULL;
        $date = NULL;
        $cnpj = $_POST['cnpj'] ?? '';
        $razao_social = $_POST['razao_social'] ?? '';
        $sigla = $_POST['sigla'] ?? '';
        $nome_fantasia = $_POST['nome_fantasia'] ?? '';
        $area_atuacao = $_POST['area_atuacao'] ?? NULL;
        $cep = $_POST['cep'] ?? '';
        $rua = $_POST['rua'] ?? '';
        $numero = $_POST['numero'] ?? '';
        $complemento = $_POST['complemento'] ?? '';
        $bairro = $_POST['bairro'] ?? '';
        $cidade = $_POST['cidade'] ?? '';
        $uf = $_POST['uf'] ?? '';
        $telefone = $_POST['telefone'] ?? '';
        $celular = $_POST['celular'] ?? '';
        $email = $_POST['email'] ?? '';
        $senha = isset($_POST['senha'])
            ? password_hash($_POST['senha'], PASSWORD_DEFAULT)
            : '';
        //
        // VERIFICA DUPLICADO
        //

        $stmt = $pdo->prepare("
            SELECT email, cnpj 
            FROM ONG 
            WHERE email = :email OR cnpj = :cnpj
        ");
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':cnpj', $cnpj);
        $stmt->execute();
        $res = $stmt->fetchColumn();
        $stmt = $pdo->prepare("
            SELECT email, cnpj 
            FROM RESTAURANTE 
            WHERE email = :email OR cnpj = :cnpj
        ");
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':cnpj', $cnpj);
        $stmt->execute();
        $res2 = $stmt->fetchColumn();
        if($res || $res2) {
            $_SESSION['erro'] = 'duplicado';
            unset($_SESSION['sucesso']);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        //
        // CADASTRA
        //

        $query = $pdo->prepare("
            INSERT INTO ONG 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $query->execute([
            $id,
            $cnpj,
            $razao_social,
            $sigla,
            $nome_fantasia,
            $area_atuacao,
            $cep,
            $rua,
            $numero,
            $complemento,
            $bairro,
            $cidade,
            $uf,
            $telefone,
            $celular,
            $email,
            $senha,
            $date
        ]);
        $_SESSION['sucesso'] = 'cadastro';
        unset($_SESSION['erro']);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    } catch(PDOException $e) {
        $_SESSION['erro'] = 'errocad';
        unset($_SESSION['sucesso']);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

}

//
// CADASTRO RESTAURANTE
//

if(isset($_POST['action']) && $_POST['action'] == 'cadastroRES') {
    try {
        $id = NULL;
        $date = NULL;
        $cnpj = $_POST['cnpj'] ?? '';
        $razao_social = $_POST['razao_social'] ?? '';
        $sigla = $_POST['sigla'] ?? '';
        $nome_fantasia = $_POST['nome_fantasia'] ?? '';
        $tipo_culinaria = $_POST['tipo_culinaria'] ?? NULL;
        $cep = $_POST['cep'] ?? '';
        $rua = $_POST['rua'] ?? '';
        $numero = $_POST['numero'] ?? '';
        $complemento = $_POST['complemento'] ?? '';
        $bairro = $_POST['bairro'] ?? '';
        $cidade = $_POST['cidade'] ?? '';
        $uf = $_POST['uf'] ?? '';
        $telefone = $_POST['telefone'] ?? '';
        $celular = $_POST['celular'] ?? '';
        $email = $_POST['email'] ?? '';
        $senha = isset($_POST['senha'])
            ? password_hash($_POST['senha'], PASSWORD_DEFAULT)
            : '';
        //
        // VERIFICA DUPLICADO
        //

        $stmt = $pdo->prepare("
            SELECT email, cnpj 
            FROM RESTAURANTE 
            WHERE email = :email OR cnpj = :cnpj
        ");
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':cnpj', $cnpj);
        $stmt->execute();
        $res = $stmt->fetchColumn();
        $stmt = $pdo->prepare("
            SELECT email, cnpj 
            FROM ONG 
            WHERE email = :email OR cnpj = :cnpj
        ");
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':cnpj', $cnpj);
        $stmt->execute();
        $res2 = $stmt->fetchColumn();
        if($res || $res2) {
            $_SESSION['erro'] = 'duplicado';
            unset($_SESSION['sucesso']);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        //
        // CADASTRA
        //

        $query = $pdo->prepare("
            INSERT INTO RESTAURANTE 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $query->execute([
            $id,
            $cnpj,
            $razao_social,
            $sigla,
            $nome_fantasia,
            $tipo_culinaria,
            $cep,
            $rua,
            $numero,
            $complemento,
            $bairro,
            $cidade,
            $uf,
            $telefone,
            $celular,
            $email,
            $senha,
            $date
        ]);
        $_SESSION['sucesso'] = 'cadastro';
        unset($_SESSION['erro']);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    } catch(PDOException $e) {
        $_SESSION['erro'] = 'errocad';
        unset($_SESSION['sucesso']);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

}

//
// LOGIN
//

if(isset($_POST['action']) && $_POST['action'] == 'login') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    //
    // ONG
    //

    $query = $pdo->prepare("
        SELECT * FROM ONG
        WHERE email = ?
    ");
    $query->execute([$email]);
    $usuario = $query->fetch();
    if($usuario) {
        if(password_verify($senha, $usuario['senha'])) {
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome_fantasia'];
            $_SESSION['tipo'] = 'ONG';
            $_SESSION['sucesso'] = 'login';
            unset($_SESSION['erro']);
            header('Location: painel-ong.php');
            exit;
        } else {
            $_SESSION['erro'] = 'loginsenha';
            unset($_SESSION['sucesso']);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }

    //
    // RESTAURANTE
    //

    $query = $pdo->prepare("
        SELECT * FROM RESTAURANTE
        WHERE email = ?
    ");
    $query->execute([$email]);
    $usuario = $query->fetch();
    if($usuario) {
        if(password_verify($senha, $usuario['senha'])) {
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome_fantasia'];
            $_SESSION['tipo'] = 'RES';
            $_SESSION['sucesso'] = 'login';
            unset($_SESSION['erro']);
            header('Location: painel-restaurante.php');
            exit;
        } else {
            $_SESSION['erro'] = 'loginsenha';
            unset($_SESSION['sucesso']);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }

    //
    // EMAIL NÃO EXISTE
    //

    $_SESSION['erro'] = 'loginemail';
    unset($_SESSION['sucesso']);
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;

}

//
// CADASTRAR ALIMENTO
//

if(isset($_POST['action']) && $_POST['action'] == 'cadastrarAlimento') {
    if(!isset($_SESSION['id']) || $_SESSION['tipo'] != 'RES') {
        $_SESSION['erro'] = 'acesso';
        unset($_SESSION['sucesso']);
        header('Location: home.php');
        exit;
    }

    try {
        $restauranteId = $_SESSION['id'];
        $ongId = NULL;
        $nomeAlimento = trim($_POST['nome_alimento'] ?? '');
        $quantidade = (int) ($_POST['quantidade'] ?? 0);
        $retirarAte = $_POST['retirar_ate'] ?? '';
        $cep = trim($_POST['cep'] ?? '');
        $rua = trim($_POST['rua'] ?? '');
        $numero = trim($_POST['numero'] ?? '');
        $complemento = trim($_POST['complemento'] ?? '');
        $bairro = trim($_POST['bairro'] ?? '');
        $cidade = trim($_POST['cidade'] ?? '');
        $uf = strtoupper(trim($_POST['uf'] ?? ''));
        if(
            !$nomeAlimento ||
            $quantidade <= 0 ||
            !$retirarAte ||
            strtotime($retirarAte) < strtotime(date('Y-m-d')) ||
            !$cep ||
            !$rua ||
            !$numero ||
            !$bairro ||
            !$cidade ||
            !$uf
        ) {
            $_SESSION['erro'] = 'erroalimento';
            unset($_SESSION['sucesso']);
            header('Location: painel-restaurante.php');
            exit;
        }

        $query = $pdo->prepare("
            INSERT INTO cadastrar_alimento (
                restaurante_id,
                ong_id,
                nome_alimento,
                quantidade,
                retirar_ate,
                cep,
                rua,
                numero,
                complemento,
                bairro,
                cidade,
                uf
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $query->execute([
            $restauranteId,
            $ongId,
            $nomeAlimento,
            $quantidade,
            $retirarAte,
            $cep,
            $rua,
            $numero,
            $complemento,
            $bairro,
            $cidade,
            $uf
        ]);
        $_SESSION['sucesso'] = 'alimento';
        unset($_SESSION['erro']);
        header('Location: painel-restaurante.php');
        exit;
    } catch(PDOException $e) {
        $_SESSION['erro'] = 'erroalimento';
        unset($_SESSION['sucesso']);
        header('Location: painel-restaurante.php');
        exit;
    }

}

//
// AGENDAR COLETA
//

if(isset($_POST['action']) && $_POST['action'] == 'agendarColeta') {
    if(!isset($_SESSION['id']) || $_SESSION['tipo'] != 'ONG') {
        $_SESSION['erro'] = 'acesso';
        unset($_SESSION['sucesso']);
        header('Location: home.php');
        exit;
    }

    try {
        $alimentoId = (int) ($_POST['alimento_id'] ?? 0);
        if($alimentoId <= 0) {
            $_SESSION['erro'] = 'erroagendamento';
            unset($_SESSION['sucesso']);
            header('Location: mapa.php');
            exit;
        }

        $codigoColeta = gerarCodigoColeta();

        $stmt = $pdo->prepare("
            UPDATE cadastrar_alimento
            SET ong_id = ?,
                codigo_coleta = ?,
                coleta_concluida_em = NULL
            WHERE id = ?
            AND ong_id IS NULL
            AND retirar_ate >= CURDATE()
        ");
        $stmt->execute([
            $_SESSION['id'],
            $codigoColeta,
            $alimentoId
        ]);
        if($stmt->rowCount() == 0) {
            $_SESSION['erro'] = 'indisponivel';
            unset($_SESSION['sucesso']);
            header('Location: mapa.php');
            exit;
        }

        $_SESSION['sucesso'] = 'agendamento';
        unset($_SESSION['erro']);
        header('Location: mapa.php');
        exit;
    } catch(PDOException $e) {
        $_SESSION['erro'] = 'erroagendamento';
        unset($_SESSION['sucesso']);
        header('Location: mapa.php');
        exit;
    }

}

//
// CANCELAR AGENDAMENTO
//

if(isset($_POST['action']) && $_POST['action'] == 'cancelarAgendamento') {
    if(!isset($_SESSION['id'])) {
        $_SESSION['erro'] = 'acesso';
        unset($_SESSION['sucesso']);
        header('Location: home.php');
        exit;
    }

    try {
        $alimentoId = (int) ($_POST['alimento_id'] ?? 0);
        if($alimentoId <= 0) {
            $_SESSION['erro'] = 'errocancelamento';
            unset($_SESSION['sucesso']);
            header('Location: ' . ($_SESSION['tipo'] == 'ONG' ? 'painel-ong.php' : 'painel-restaurante.php'));
            exit;
        }

        if($_SESSION['tipo'] == 'ONG') {
            $stmt = $pdo->prepare("
                UPDATE cadastrar_alimento
                SET ong_id = NULL,
                    codigo_coleta = NULL,
                    coleta_concluida_em = NULL
                WHERE id = ?
                AND ong_id = ?
                AND coleta_concluida_em IS NULL
            ");
            $stmt->execute([
                $alimentoId,
                $_SESSION['id']
            ]);
            $redirect = 'painel-ong.php';
        } else {
            $stmt = $pdo->prepare("
                UPDATE cadastrar_alimento
                SET ong_id = NULL,
                    codigo_coleta = NULL,
                    coleta_concluida_em = NULL
                WHERE id = ?
                AND restaurante_id = ?
                AND coleta_concluida_em IS NULL
            ");
            $stmt->execute([
                $alimentoId,
                $_SESSION['id']
            ]);
            $redirect = 'painel-restaurante.php';
        }

        if($stmt->rowCount() == 0) {
            $_SESSION['erro'] = 'errocancelamento';
            unset($_SESSION['sucesso']);
            header('Location: ' . $redirect);
            exit;
        }

        $_SESSION['sucesso'] = 'cancelamento';
        unset($_SESSION['erro']);
        header('Location: ' . $redirect);
        exit;
    } catch(PDOException $e) {
        $_SESSION['erro'] = 'errocancelamento';
        unset($_SESSION['sucesso']);
        header('Location: ' . ($_SESSION['tipo'] == 'ONG' ? 'painel-ong.php' : 'painel-restaurante.php'));
        exit;
    }

}

//
// CONCLUIR COLETA
//

if(isset($_POST['action']) && $_POST['action'] == 'concluirColeta') {
    if(!isset($_SESSION['id']) || $_SESSION['tipo'] != 'RES') {
        $_SESSION['erro'] = 'acesso';
        unset($_SESSION['sucesso']);
        header('Location: home.php');
        exit;
    }

    try {
        $alimentoId = (int) ($_POST['alimento_id'] ?? 0);
        $codigoColeta = strtoupper(trim($_POST['codigo_coleta'] ?? ''));

        if($alimentoId <= 0 || !$codigoColeta) {
            $_SESSION['erro'] = 'codigocoleta';
            unset($_SESSION['sucesso']);
            header('Location: painel-restaurante.php');
            exit;
        }

        $stmt = $pdo->prepare("
            UPDATE cadastrar_alimento
            SET coleta_concluida_em = NOW()
            WHERE id = ?
            AND restaurante_id = ?
            AND ong_id IS NOT NULL
            AND codigo_coleta = ?
            AND coleta_concluida_em IS NULL
            AND retirar_ate >= CURDATE()
        ");
        $stmt->execute([
            $alimentoId,
            $_SESSION['id'],
            $codigoColeta
        ]);

        if($stmt->rowCount() == 0) {
            $_SESSION['erro'] = 'codigocoleta';
            unset($_SESSION['sucesso']);
            header('Location: painel-restaurante.php');
            exit;
        }

        $_SESSION['sucesso'] = 'coleta';
        unset($_SESSION['erro']);
        header('Location: painel-restaurante.php');
        exit;
    } catch(PDOException $e) {
        $_SESSION['erro'] = 'codigocoleta';
        unset($_SESSION['sucesso']);
        header('Location: painel-restaurante.php');
        exit;
    }
}

//
// EXCLUIR ALIMENTO
//

if(isset($_POST['action']) && $_POST['action'] == 'excluirAlimento') {
    if(!isset($_SESSION['id']) || $_SESSION['tipo'] != 'RES') {
        $_SESSION['erro'] = 'acesso';
        unset($_SESSION['sucesso']);
        header('Location: home.php');
        exit;
    }

    try {
        $alimentoId = (int) ($_POST['alimento_id'] ?? 0);
        if($alimentoId <= 0) {
            $_SESSION['erro'] = 'erroexclusao';
            unset($_SESSION['sucesso']);
            header('Location: painel-restaurante.php');
            exit;
        }

        $stmt = $pdo->prepare("
            DELETE FROM cadastrar_alimento
            WHERE id = ?
            AND restaurante_id = ?
        ");
        $stmt->execute([
            $alimentoId,
            $_SESSION['id']
        ]);
        if($stmt->rowCount() == 0) {
            $_SESSION['erro'] = 'erroexclusao';
            unset($_SESSION['sucesso']);
            header('Location: painel-restaurante.php');
            exit;
        }

        $_SESSION['sucesso'] = 'exclusao';
        unset($_SESSION['erro']);
        header('Location: painel-restaurante.php');
        exit;
    } catch(PDOException $e) {
        $_SESSION['erro'] = 'erroexclusao';
        unset($_SESSION['sucesso']);
        header('Location: painel-restaurante.php');
        exit;
    }

}

//
// LOGOUT
//

if(isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    header('Location: home.php');
    exit;

}

//
// EDITAR PERFIL
//

if(isset($_POST['action']) && $_POST['action'] == 'editarPerfil') {
    try {
        $tabela = $_SESSION['tipo'] == 'ONG'
            ? 'ONG'
            : 'RESTAURANTE';
        $campoExtra = $_SESSION['tipo'] == 'ONG'
            ? 'area_atuacao'
            : 'tipo_culinaria';
        //
        // CAMPOS
        //

        $cnpj = $_POST['cnpj'];
        $razaoSocial = $_POST['razao_social'];
        $sigla = $_POST['sigla'];
        $nomeFantasia = $_POST['nome_fantasia'];
        $campoExtraValor = $_SESSION['tipo'] == 'ONG'
            ? $_POST['area_atuacao']
            : $_POST['tipo_culinaria'];
        $cep = $_POST['cep'];
        $rua = $_POST['rua'];
        $numero = $_POST['numero'];
        $complemento = $_POST['complemento'];
        $bairro = $_POST['bairro'];
        $cidade = $_POST['cidade'];
        $uf = $_POST['uf'];
        $telefone = $_POST['telefone'];
        $celular = $_POST['celular'];
        $email = $_POST['email'];
        //
        // UPDATE
        //

        $stmt = $pdo->prepare("

            UPDATE $tabela SET

            cnpj = ?,
            razao_social = ?,
            sigla = ?,
            nome_fantasia = ?,
            $campoExtra = ?,
            cep = ?,
            rua = ?,
            numero = ?,
            complemento = ?,
            bairro = ?,
            cidade = ?,
            uf = ?,
            telefone = ?,
            celular = ?,
            email = ?

            WHERE id = ?

        ");
        $stmt->execute([

            $cnpj,
            $razaoSocial,
            $sigla,
            $nomeFantasia,
            $campoExtraValor,
            $cep,
            $rua,
            $numero,
            $complemento,
            $bairro,
            $cidade,
            $uf,
            $telefone,
            $celular,
            $email,
            $_SESSION['id']

        ]);
        $_SESSION['nome'] = $nomeFantasia;
        $_SESSION['sucesso'] = 'perfil';
        unset($_SESSION['erro']);
        header('Location: perfil.php');
        exit;
    } catch(PDOException $e) {
        $_SESSION['erro'] = 'erroperfil';
        unset($_SESSION['sucesso']);
        header('Location: perfil.php');
        exit;
    }

}

// =====================================================
// ESQUECI MINHA SENHA
// =====================================================

//
// ENVIAR E-MAIL DE RECUPERAÇÃO
//

if(isset($_POST['action']) && $_POST['action'] == 'esqueciSenha') {
    $email = trim($_POST['email'] ?? '');

    if (!$email) {
        $_SESSION['erro_recuperacao'] = 'E-mail não encontrado. Verifique e tente novamente.';
        header('Location: esqueci-senha.php');
        exit;
    }

    // Busca em ONG e RESTAURANTE
    $tabela = null;
    $stmt = $pdo->prepare("SELECT id FROM ONG WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $tabela = 'ONG';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM RESTAURANTE WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $tabela = 'RESTAURANTE';
        }
    }

    if (!$tabela) {
        $_SESSION['erro_recuperacao'] = 'E-mail não encontrado. Verifique e tente novamente.';
        header('Location: esqueci-senha.php');
        exit;
    }

    // Gera token seguro e salva no banco
    $token = bin2hex(random_bytes(32));
    $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

    try {
        // Invalida tokens anteriores do mesmo e-mail
        $pdo->prepare("UPDATE recuperacao_senha SET usado = 1 WHERE email = ?")->execute([$email]);

        $stmt = $pdo->prepare("
            INSERT INTO recuperacao_senha (email, token, tabela, expira_em)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$email, $token, $tabela, $expira]);
    } catch (PDOException $e) {
        $_SESSION['erro_recuperacao'] = 'E-mail não encontrado. Verifique e tente novamente.';
        header('Location: esqueci-senha.php');
        exit;
    }

    // Monta o link
    // ATENÇÃO: troque pela URL real do seu site no InfinityFree
    $baseUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
    $link = rtrim($baseUrl, '/') . '/redefinir-senha.php?token=' . $token;

    // Envia e-mail com PHPMailer (inclusão manual, sem Composer)
    require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php';
    require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
    require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // ===================================================
        // CONFIGURAÇÕES SMTP — preencha com seus dados
        // No InfinityFree, use um serviço externo como:
        // Gmail, Brevo (ex-Sendinblue), ou Mailtrap para testes
        // ===================================================
        $mail->isSMTP();
        $mail->Host       = 'smtp-relay.brevo.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'abe32a001@smtp-brevo.com';
        $mail->Password   = 'RcUEQPgxmb0SkZFj';
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('lauren.moliv@gmail.com', 'FoodSave');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Recuperação de senha — FoodSave';
        $mail->Body    = "
            <div style='font-family: Inter, sans-serif; max-width: 480px; margin: 0 auto; padding: 32px;'>
                <h2 style='color: #2E7D32;'><span style='color:#333'>Food</span>Save</h2>
                <p>Olá! Recebemos uma solicitação para redefinir sua senha.</p>
                <p>Clique no botão abaixo para criar uma nova senha. O link é válido por <strong>1 hora</strong>.</p>
                <a href='{$link}'
                   style='display:inline-block; background:#2E7D32; color:#fff; padding:12px 24px;
                          border-radius:8px; text-decoration:none; font-weight:600; margin: 16px 0;'>
                    Redefinir minha senha
                </a>
                <p style='color:#888; font-size:13px;'>Se você não solicitou isso, ignore este e-mail. Sua senha permanece a mesma.</p>
                <hr style='border:none; border-top:1px solid #eee; margin-top:24px;'>
                <p style='color:#aaa; font-size:12px;'>FoodSave — Conectando alimentos a quem precisa</p>
            </div>
        ";
        $mail->AltBody = "Acesse o link para redefinir sua senha: {$link}\n\nO link expira em 1 hora.";

        $mail->send();

        $_SESSION['sucesso_recuperacao'] = 'Link de recuperação enviado! Verifique seu e-mail (incluindo spam).';
        header('Location: esqueci-senha.php');
        exit;

    } catch (Exception $e) {
        // Mesmo com erro no e-mail, não revela qual e-mail existe
        //$_SESSION['sucesso_recuperacao'] = 'Link de recuperação enviado! Verifique seu e-mail (incluindo spam).';
        $_SESSION['erro_recuperacao'] = 'Erro ao enviar: ' . $mail->ErrorInfo;
        header('Location: esqueci-senha.php');
        exit;
    }
}

//
// REDEFINIR SENHA (processar o link do e-mail)
//

if(isset($_POST['action']) && $_POST['action'] == 'redefinirSenha') {
    $token = trim($_POST['token'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar_senha'] ?? '';

    if ($senha !== $confirmar) {
        $_SESSION['erro_recuperacao'] = 'As senhas não coincidem. Tente novamente.';
        header('Location: redefinir-senha.php?token=' . urlencode($token));
        exit;
    }

    try {
        // Valida token
        $stmt = $pdo->prepare("
            SELECT * FROM recuperacao_senha
            WHERE token = ?
            AND usado = 0
            AND expira_em > NOW()
        ");
        $stmt->execute([$token]);
        $registro = $stmt->fetch();

        if (!$registro) {
            $_SESSION['erro_recuperacao'] = 'Link inválido ou expirado. Solicite um novo.';
            header('Location: redefinir-senha.php?token=' . urlencode($token));
            exit;
        }

        $novasenha = password_hash($senha, PASSWORD_DEFAULT);
        $tabela = $registro['tabela']; // 'ONG' ou 'RESTAURANTE'
        $email = $registro['email'];

        // Atualiza a senha
        $stmt = $pdo->prepare("UPDATE {$tabela} SET senha = ? WHERE email = ?");
        $stmt->execute([$novasenha, $email]);

        // Marca token como usado
        $pdo->prepare("UPDATE recuperacao_senha SET usado = 1 WHERE token = ?")->execute([$token]);

        $_SESSION['sucesso'] = 'login';
        $_SESSION['erro_msg'] = null;
        header('Location: index.php?senha_redefinida=1');
        exit;

    } catch (PDOException $e) {
        $_SESSION['erro_recuperacao'] = 'Link inválido ou expirado. Solicite um novo.';
        header('Location: redefinir-senha.php?token=' . urlencode($token));
        exit;
    }
}
