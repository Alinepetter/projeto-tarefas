
<?php
// ============================================
// LISTA DE TAREFAS - CONSUMO DE API REST
// ============================================

// Endereço público da API
$apiUrl = getenv('API_URL') ?: 'https://lista-tarefas-2jxj.onrender.com/api/tarefas';

// Consulta à API
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTPHEADER => [
        'Accept: application/json'
    ]
]);

$resposta = curl_exec($curl);
$erroCurl = curl_error($curl);
$statusHttp = curl_getinfo($curl, CURLINFO_HTTP_CODE);

curl_close($curl);

// Variáveis iniciais
$tarefas = [];
$erro = null;

// Tratamento da resposta
if ($resposta === false) {

    $erro = "Não foi possível conectar à API.";

} else {

    // Localiza o início do JSON, ignorando avisos PHP anteriores
    $inicioJson = strpos($resposta, '{');

    if ($inicioJson !== false) {

        $json = substr($resposta, $inicioJson);
        $dados = json_decode($json, true);

        if (
            json_last_error() === JSON_ERROR_NONE &&
            isset($dados['tarefas']) &&
            is_array($dados['tarefas']) &&
            $statusHttp >= 200 &&
            $statusHttp < 300
        ) {
            $tarefas = $dados['tarefas'];

        } else {
            $erro = "A API retornou uma resposta inválida.";
        }

    } else {

        $erro = "Não foi possível interpretar os dados da API.";
    }
}

// ============================================
// INDICADORES
// ============================================

$total = count($tarefas);
$concluidas = 0;

foreach ($tarefas as $tarefa) {

    $status = $tarefa['status'] ?? '';

    if (
        stripos($status, 'conclu') !== false ||
        stripos($status, 'feito') !== false
    ) {
        $concluidas++;
    }
}

$pendentes = $total - $concluidas;

$percentual = $total > 0
    ? round(($concluidas / $total) * 100)
    : 0;

// Proteção contra conteúdo HTML indevido
function proteger($valor) {
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Lista de Tarefas | Painel</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

    <!-- CABEÇALHO -->

    <header>

        <div class="brand">

            <div class="brand-icon">
                ✓
            </div>

            <h1>Lista de Tarefas</h1>

        </div>

        <div class="header-tag">
            SISTEMA INTEGRADO À API REST
        </div>

    </header>


    <!-- BOAS-VINDAS -->

    <section class="welcome">

        <div class="welcome-label">
            PAINEL DE PRODUTIVIDADE
        </div>

        <h2>Organize suas atividades!</h2>

        <p>
            Acompanhe suas tarefas, visualize seu progresso
            e mantenha suas atividades organizadas.
            Os dados são carregados diretamente da API.
        </p>

        <div class="welcome-decoration">
            ✓
        </div>

    </section>


    <!-- INDICADORES -->

    <section class="statistics">

        <div class="stat-card">

            <div class="stat-icon total-icon">
                ☷
            </div>

            <div>

                <div class="stat-label">
                    TOTAL DE TAREFAS
                </div>

                <h3><?= $total ?></h3>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon completed-icon">
                ✓
            </div>

            <div>

                <div class="stat-label">
                    CONCLUÍDAS
                </div>

                <h3><?= $concluidas ?></h3>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon pending-icon">
                ◷
            </div>

            <div>

                <div class="stat-label">
                    PENDENTES
                </div>

                <h3><?= $pendentes ?></h3>

            </div>

        </div>

    </section>


    <!-- PROGRESSO -->

    <section class="progress-section">

        <div class="progress-heading">

            <h3>Progresso das atividades</h3>

            <span><?= $percentual ?>%</span>

        </div>

        <div class="progress-track">

            <div
                class="progress-fill"
                style="width: <?= $percentual ?>%;"
            ></div>

        </div>

    </section>


    <!-- LISTAGEM -->

    <section class="tasks-section">

        <div class="section-heading">

            <h2>Minhas tarefas</h2>

            <div class="task-counter">
                <?= $total ?> atividades
            </div>

        </div>


        <?php if ($erro): ?>

            <p class="task-description">
                <?= proteger($erro) ?>
            </p>

        <?php elseif ($total === 0): ?>

            <p class="task-description">
                Nenhuma tarefa cadastrada na API.
            </p>

        <?php else: ?>

            <div class="task-list">

                <?php foreach ($tarefas as $indice => $tarefa): ?>

                    <?php

                    $texto = $tarefa['texto'] ?? 'Tarefa sem descrição';
                    $status = $tarefa['status'] ?? 'Pendente';

                    $concluida =
                        stripos($status, 'conclu') !== false ||
                        stripos($status, 'feito') !== false;

                    $classeStatus = $concluida
                        ? 'completed'
                        : 'pending';

                    $textoStatus = $concluida
                        ? 'Concluída'
                        : proteger($status);

                    ?>

                    <div class="task-item">

                        <div class="task-number">
                            <?= $indice + 1 ?>
                        </div>

                        <div class="task-information">

                            <div class="task-description">
                                <?= proteger($texto) ?>
                            </div>

                        </div>

                        <div class="task-status">

                            <span class="status <?= $classeStatus ?>">

                                <span class="status-dot"></span>

                                <?= $textoStatus ?>

                            </span>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>


    <!-- RODAPÉ -->

    <footer>

        Sistema de gerenciamento de tarefas

        <br>

        Desenvolvido com
        <span class="footer-tech">PHP + API REST</span>

    </footer>

</div>

</body>
</html>
