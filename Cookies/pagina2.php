<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION["pessoa2"] = [
        "nome" => $_POST["nome"],
        "idade" => $_POST["idade"],
        "peso" => $_POST["peso"],
        "altura" => $_POST["altura"]
    ];
}

$tema = $_COOKIE["tema"] ?? "claro";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dupla | Segunda pessoa</title>
    <style>
        :root {
            --ink: <?= $tema == "escuro" ? "#f7f3eb" : "#17231d"; ?>;
            --muted: <?= $tema == "escuro" ? "#b9c6bc" : "#657268"; ?>;
            --paper: <?= $tema == "escuro" ? "#18221d" : "#f4f0e8"; ?>;
            --panel: <?= $tema == "escuro" ? "#223128" : "#fffdf8"; ?>;
            --line: <?= $tema == "escuro" ? "#3b4e42" : "#d8ddd3"; ?>;
            --accent: #e36a3d;
            --lime: #c9e86b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            background: var(--paper);
            background-image: radial-gradient(<?= $tema == "escuro" ? "#415448" : "#dfe5d9"; ?> 1px, transparent 1px);
            background-size: 18px 18px;
            font-family: Georgia, "Times New Roman", serif;
        }
        .shell { width: min(1120px, calc(100% - 40px)); margin: 0 auto; padding: 48px 0 70px; }
        .topline { display: flex; align-items: center; justify-content: space-between; margin-bottom: 48px; }
        .eyebrow { display: flex; align-items: center; gap: 10px; color: var(--accent); font: 700 12px Arial, sans-serif; letter-spacing: 2px; text-transform: uppercase; }
        .eyebrow::before { content: ""; width: 30px; height: 3px; background: var(--accent); }
        .progress { color: var(--muted); font: 12px Arial, sans-serif; }
        .hero { display: grid; grid-template-columns: 1fr .9fr; gap: 70px; align-items: end; margin-bottom: 54px; }
        h1 { margin: 0; font-size: clamp(50px, 7vw, 88px); line-height: .9; letter-spacing: -4px; }
        .hero p { max-width: 330px; margin: 0 0 6px; color: var(--muted); font: 17px/1.5 Arial, sans-serif; }
        .card { padding: clamp(26px, 4vw, 44px); background: var(--panel); border: 1px solid var(--line); box-shadow: 10px 10px 0 var(--lime); }
        .card h2 { margin: 0 0 24px; font-size: 31px; }
        .fields { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 16px; }
        label { display: grid; gap: 8px; color: var(--muted); font: 700 11px Arial, sans-serif; letter-spacing: 1px; text-transform: uppercase; }
        label:first-child { grid-column: 1 / -1; }
        input { width: 100%; padding: 13px 0 10px; border: 0; border-bottom: 2px solid var(--line); outline: 0; color: var(--ink); background: transparent; font: 18px Georgia, serif; }
        input:focus { border-color: var(--accent); }
        .actions { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-top: 36px; }
        button { padding: 15px 22px; border: 0; color: #17231d; background: var(--lime); cursor: pointer; font: 700 13px Arial, sans-serif; }
        button:hover { color: #fffdf8; background: var(--accent); }
        .results { margin-top: 72px; }
        .results-heading { display: flex; align-items: baseline; justify-content: space-between; gap: 20px; border-bottom: 2px solid var(--ink); padding-bottom: 14px; }
        .results h2 { margin: 0; font-size: 30px; }
        .results-heading span { color: var(--muted); font: 12px Arial, sans-serif; }
        .profiles { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 16px; }
        .profile { padding: 24px; border: 1px solid var(--line); background: var(--panel); }
        .profile:first-child { border-top: 4px solid var(--accent); }
        .profile:last-child { border-top: 4px solid var(--lime); }
        .profile h3 { margin: 0 0 20px; font-size: 25px; }
        .profile dl { display: grid; grid-template-columns: 1fr auto; gap: 12px; margin: 0; font: 15px Arial, sans-serif; }
        .profile dt { color: var(--muted); }
        .profile dd { margin: 0; font-weight: 700; }
        @media (max-width: 760px) {
            .shell { width: min(100% - 28px, 1120px); padding-top: 32px; }
            .topline { margin-bottom: 40px; }
            .hero { grid-template-columns: 1fr; gap: 24px; margin-bottom: 42px; }
            .profiles { grid-template-columns: 1fr; }
        }
        @media (max-width: 440px) {
            .topline { align-items: flex-start; flex-direction: column; gap: 12px; }
            .fields { grid-template-columns: 1fr; }
            label:first-child { grid-column: auto; }
            .actions { align-items: stretch; flex-direction: column; }
            button { width: 100%; }
        }
    </style>
</head>
<body>
<main class="shell">
    <header class="topline">
        <div class="eyebrow">Dupla / cadastro</div>
        <div class="progress">ETAPA 2 DE 2</div>
    </header>

    <section class="hero">
        <h1>Agora,<br>o outro lado.</h1>
        <p>Feche o cadastro com os dados da segunda pessoa e veja os dois perfis reunidos abaixo.</p>
    </section>

    <section class="card" aria-labelledby="form-title">
        <h2 id="form-title">Segunda pessoa</h2>
        <form method="POST">
            <div class="fields">
                <label>Nome
                    <input type="text" name="nome" autocomplete="name" required>
                </label>
                <label>Idade
                    <input type="number" name="idade" min="0" required>
                </label>
                <label>Peso <span>(kg)</span>
                    <input type="number" step="0.1" name="peso" min="0" required>
                </label>
                <label>Altura <span>(m)</span>
                    <input type="number" step="0.01" name="altura" min="0" required>
                </label>
            </div>
            <div class="actions">
                <span class="progress">OS DADOS FICAM SALVOS NA SESSÃO</span>
                <button type="submit">Salvar e ver perfis &#8594;</button>
            </div>
        </form>
    </section>

<?php
if(isset($_SESSION["pessoa2"])){
    echo '<section class="results" aria-labelledby="results-title">';
    echo '<div class="results-heading"><h2 id="results-title">Perfis reunidos</h2><span>SESSÃO ATIVA</span></div>';
    echo '<div class="profiles">';
    echo '<article class="profile"><h3>Primeira pessoa</h3><dl>';
    foreach($_SESSION["pessoa1"] as $campo => $valor){
        echo '<dt>'.htmlspecialchars(ucfirst($campo)).'</dt><dd>'.htmlspecialchars($valor).'</dd>';
    }
    echo '</dl></article>';
    echo '<article class="profile"><h3>Segunda pessoa</h3><dl>';
    foreach($_SESSION["pessoa2"] as $campo => $valor){
        echo '<dt>'.htmlspecialchars(ucfirst($campo)).'</dt><dd>'.htmlspecialchars($valor).'</dd>';
    }
    echo '</dl></article></div></section>';
}
?>
</main>
</body>
</html>