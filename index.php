<?php
// Lista de possíveis endpoints da sua API da Tarefa 3
$endpoints = [
    "https://api-lista-tarefas-eu2j.onrender.com/api/tarefas",
    "https://onrender.com",
    "https://onrender.com"
];

$tarefas = [];
$erroApi = true;
$httpCode = 0;

foreach ($endpoints as $apiUrl) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);

    $resposta = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($resposta !== false && $httpCode === 200) {
        // Ignora eventuais avisos do PHP antes do início do JSON ([ ou {)
        $inicioArray = strpos($resposta, '[');
        $inicioObj = strpos($resposta, '{');

        // Garante que não está pegando HTML (<)
        $inicioHtml = stripos($resposta, '<!DOCTYPE');
        if ($inicioHtml === false) {
            $inicioHtml = stripos($resposta, '<html');
        }

        if ($inicioHtml === false) {
            if ($inicioArray !== false && ($inicioObj === false || $inicioArray < $inicioObj)) {
                $respostaLimpa = substr($resposta, $inicioArray);
            } elseif ($inicioObj !== false) {
                $respostaLimpa = substr($resposta, $inicioObj);
            } else {
                $respostaLimpa = $resposta;
            }

            $dados = json_decode($respostaLimpa, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($dados)) {
                if (isset($dados['tarefas']) && is_array($dados['tarefas'])) {
                    $tarefas = $dados['tarefas'];
                } elseif (isset($dados['dados']) && is_array($dados['dados'])) {
                    $tarefas = $dados['dados'];
                } else {
                    $tarefas = $dados;
                }
                $erroApi = false;
                break; // Encontrou o JSON válido, encerra o loop
            }
        }
    }
}

// Cálculos dinâmicos com base nos dados recebidos da API
$total = count($tarefas);
$concluidas = 0;

foreach ($tarefas as $tarefa) {
    if (!is_array($tarefa)) continue;
    $status = mb_strtolower($tarefa['status'] ?? '');
    if ($status === 'concluída' || $status === 'concluida') {
        $concluidas++;
    }
}

$pendentes = $total - $concluidas;
$progresso = $total > 0 ? round(($concluidas / $total) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tarefas | Painel</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="brand">
                <div class="brand-icon">✓</div>
                <h1>Lista de Tarefas</h1>
            </div>
            <span class="header-tag">SISTEMA INTEGRADO À API REST</span>
        </header>

        <section class="welcome">
            <div class="welcome-label">PAINEL DE PRODUTIVIDADE</div>
            <h2>Organize suas atividades!</h2>
            <p>Acompanhe suas tarefas, visualize seu progresso e mantenha suas atividades organizadas. Os dados são carregados diretamente da API.</p>
            <div class="welcome-decoration">✓</div>
        </section>

        <?php if ($erroApi): ?>
            <div class="tasks-section" style="margin-bottom: 28px; border-color: #d99a45; background: #fff4e4;">
                <p style="color: #b77b2e; font-weight: 600;">
                    Aviso: Não foi possível ler o JSON da API (HTTP <?= $httpCode ?>). Verifique se o endereço /api/tarefas retorna JSON puro no navegador.
                </p>
            </div>
        <?php endif; ?>

        <section class="statistics">
            <div class="stat-card">
                <div class="stat-icon total-icon">☷</div>
                <div>
                    <div class="stat-label">TOTAL DE TAREFAS</div>
                    <h3><?= $total ?></h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon completed-icon">✓</div>
                <div>
                    <div class="stat-label">CONCLUÍDAS</div>
                    <h3><?= $concluidas ?></h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon pending-icon">◷</div>
                <div>
                    <div class="stat-label">PENDENTES</div>
                    <h3><?= $pendentes ?></h3>
                </div>
            </div>
        </section>

        <section class="progress-section">
            <div class="progress-heading">
                <h3>Progresso das atividades</h3>
                <span><?= $progresso ?>%</span>
            </div>
            <div class="progress-track">
                <div class="progress-fill" style="width: <?= $progresso ?>%;"></div>
            </div>
        </section>

        <section class="tasks-section">
            <div class="section-heading">
                <h2>Minhas tarefas</h2>
                <span class="task-counter"><?= $total ?> atividades</span>
            </div>

            <div class="task-list">
                <?php foreach ($tarefas as $index => $tarefa): ?>
                    <?php 
                        if (!is_array($tarefa)) continue;
                        $statusTexto = $tarefa['status'] ?? 'Pendente';
                        $isConcluida = in_array(mb_strtolower($statusTexto), ['concluída', 'concluida']);
                        $classeStatus = $isConcluida ? 'completed' : 'pending';
                        $descricao = $tarefa['texto'] ?? $tarefa['titulo'] ?? $tarefa['descricao'] ?? 'Tarefa sem descrição';
                    ?>
                    <div class="task-item">
                        <div class="task-number"><?= $index + 1 ?></div>
                        <div class="task-information">
                            <div class="task-description"><?= htmlspecialchars($descricao) ?></div>
                        </div>
                        <div class="task-status">
                            <span class="status <?= $classeStatus ?>">
                                <span class="status-dot"></span>
                                <?= htmlspecialchars($statusTexto) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <footer>
            <p>Sistema de gerenciamento de tarefas</p>
            <p class="footer-tech">Desenvolvido com PHP + API REST</p>
        </footer>
    </div>
</body>
</html>
