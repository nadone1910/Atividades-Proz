<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $pontos = filter_input(INPUT_POST, 'pontos', FILTER_VALIDATE_INT);

    if ($nome !== '' && $pontos !== false && $pontos !== null && $pontos >= 0) {
        $_SESSION['participantes'][] = ['nome' => $nome, 'pontos' => $pontos];
    }
}

$participantes = $_SESSION['participantes'] ?? [];

// Ordena do maior para o menor número de pontos.
// Em caso de empate, ordena alfabeticamente pelo nome.
usort($participantes, function (array $a, array $b): int {
    return $b['pontos'] <=> $a['pontos'] ?: $a['nome'] <=> $b['nome'];
});

$maiorPontuacao = $participantes[0]['pontos'] ?? 0;
$totalParticipantes = count($participantes);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking | Dupla</title>
    <style>
        :root {
            --ink: #17231d;
            --muted: #657268;
            --paper: #f4f0e8;
            --panel: #fffdf8;
            --line: #d8ddd3;
            --accent: #e36a3d;
            --lime: #c9e86b;
            --gold: #e8b94f;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background: var(--paper);
            background-image: radial-gradient(#dfe5d9 1px, transparent 1px);
            background-size: 18px 18px;
            font-family: Georgia, "Times New Roman", serif;
        }
        .shell { width: min(940px, calc(100% - 40px)); margin: 0 auto; padding: 52px 0 72px; }
        .eyebrow { display: flex; align-items: center; gap: 10px; color: var(--accent); font: 700 12px Arial, sans-serif; letter-spacing: 2px; text-transform: uppercase; }
        .eyebrow::before { content: ""; width: 30px; height: 3px; background: var(--accent); }
        header { display: flex; align-items: end; justify-content: space-between; gap: 24px; margin-bottom: 52px; }
        h1 { margin: 22px 0 0; font-size: clamp(58px, 10vw, 106px); line-height: .83; letter-spacing: -5px; }
        .summary { padding: 15px 18px; border-left: 3px solid var(--lime); color: var(--muted); font: 13px/1.45 Arial, sans-serif; }
        .summary strong { display: block; color: var(--ink); font: 700 28px Georgia, serif; }
        .add-form { display: grid; grid-template-columns: minmax(180px, 1fr) 160px auto; align-items: end; gap: 18px; padding: 24px; margin-bottom: 42px; border: 1px solid var(--line); background: var(--panel); }
        .add-form label { display: grid; gap: 8px; color: var(--muted); font: 700 11px Arial, sans-serif; letter-spacing: 1px; text-transform: uppercase; }
        .add-form input { width: 100%; padding: 12px 0 9px; border: 0; border-bottom: 2px solid var(--line); outline: 0; color: var(--ink); background: transparent; font: 18px Georgia, serif; }
        .add-form input:focus { border-color: var(--accent); }
        button { padding: 14px 20px; border: 0; color: var(--ink); background: var(--lime); cursor: pointer; font: 700 13px Arial, sans-serif; }
        button:hover { color: var(--panel); background: var(--accent); }
        .leaders { display: grid; grid-template-columns: repeat(3, 1fr); align-items: end; gap: 12px; margin-bottom: 42px; }
        .leader { min-height: 174px; padding: 24px 20px 20px; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid var(--line); background: var(--panel); }
        .leader:nth-child(1) { order: 2; min-height: 212px; border-top: 5px solid var(--gold); }
        .leader:nth-child(2) { order: 1; border-top: 5px solid #b8c0ba; }
        .leader:nth-child(3) { order: 3; border-top: 5px solid #b8794a; }
        .place { color: var(--accent); font: 700 12px Arial, sans-serif; letter-spacing: 1px; }
        .leader h2 { margin: 18px 0 6px; font-size: 27px; }
        .points { color: var(--muted); font: 14px Arial, sans-serif; }
        .points strong { color: var(--ink); font: 700 22px Georgia, serif; }
        .ranking { border-top: 2px solid var(--ink); }
        .ranking-title { display: flex; justify-content: space-between; padding: 15px 0; color: var(--muted); font: 700 11px Arial, sans-serif; letter-spacing: 1px; text-transform: uppercase; }
        .row { display: grid; grid-template-columns: 58px minmax(120px, 1fr) minmax(120px, 2fr) 100px; align-items: center; gap: 16px; padding: 19px 16px; border-top: 1px solid var(--line); background: rgba(255, 253, 248, .72); }
        .row:first-of-type { border-top: 0; }
        .position { color: var(--accent); font: 700 20px Georgia, serif; }
        .name { font-size: 21px; }
        .bar { height: 8px; overflow: hidden; background: var(--line); }
        .bar span { display: block; height: 100%; background: var(--lime); }
        .row:nth-child(3) .bar span { background: var(--gold); }
        .score { text-align: right; font: 700 15px Arial, sans-serif; }
        .empty { padding: 24px 0; color: var(--muted); font-family: Arial, sans-serif; }
        @media (max-width: 650px) {
            .shell { width: min(100% - 28px, 940px); padding-top: 34px; }
            header { align-items: start; flex-direction: column; margin-bottom: 40px; }
            .leaders { grid-template-columns: 1fr; align-items: stretch; }
            .leader, .leader:nth-child(1) { min-height: 0; }
            .leader:nth-child(1) { order: 1; }
            .leader:nth-child(2) { order: 2; }
            .leader:nth-child(3) { order: 3; }
            .row { grid-template-columns: 38px 1fr 80px; gap: 10px; }
            .bar { grid-column: 2 / -1; grid-row: 2; }
            .score { grid-column: 3; grid-row: 1; }
        }
    </style>
</head>
<body>
<main class="shell">
    <header>
        <div>
            <div class="eyebrow">Dupla / placar</div>
            <h1>Ranking.</h1>
        </div>
        <div class="summary"><strong><?= $totalParticipantes; ?></strong>participantes na disputa</div>
    </header>

    <form class="add-form" method="POST">
        <label>Nome do participante
            <input type="text" name="nome" placeholder="Ex.: Marina" autocomplete="off" required>
        </label>
        <label>Pontuação
            <input type="number" name="pontos" min="0" placeholder="0" required>
        </label>
        <button type="submit">Adicionar ao ranking +</button>
    </form>

    <?php if ($totalParticipantes > 0): ?>
        <section class="leaders" aria-label="Pódio">
            <?php foreach (array_slice($participantes, 0, 3) as $indice => $participante): ?>
                <article class="leader">
                    <div class="place"><?= $indice + 1; ?>º LUGAR</div>
                    <h2><?= htmlspecialchars($participante['nome'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <div class="points"><strong><?= $participante['pontos']; ?></strong> pontos</div>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="ranking" aria-labelledby="ranking-title">
            <div class="ranking-title"><span id="ranking-title">Classificação completa</span><span>Pontos</span></div>
            <?php foreach ($participantes as $indice => $participante): ?>
                <div class="row">
                    <div class="position"><?= str_pad((string) ($indice + 1), 2, '0', STR_PAD_LEFT); ?></div>
                    <div class="name"><?= htmlspecialchars($participante['nome'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="bar"><span style="width: <?= $maiorPontuacao > 0 ? round(($participante['pontos'] / $maiorPontuacao) * 100) : 0; ?>%"></span></div>
                    <div class="score"><?= $participante['pontos']; ?> pts</div>
                </div>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <p class="empty">Ainda não há participantes no ranking.</p>
    <?php endif; ?>
</main>
</body>
</html>