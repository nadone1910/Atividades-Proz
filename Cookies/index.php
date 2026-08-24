<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION["pessoa1"] = [
        "nome" => $_POST["nome"],
        "idade" => $_POST["idade"],
        "peso" => $_POST["peso"],
        "altura" => $_POST["altura"]
    ];

    setcookie("tema", $_POST["tema"], time() + (86400 * 30), "/");

    header("Location: pagina2.php");
    exit();
}

$tema = $_COOKIE["tema"] ?? "claro";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dupla | Primeira pessoa</title>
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
            font-family: Georgia, "Times New Roman", serif;
            color: var(--ink);
            background: var(--paper);
            background-image: radial-gradient(<?= $tema == "escuro" ? "#415448" : "#dfe5d9"; ?> 1px, transparent 1px);
            background-size: 18px 18px;
        }

        .shell {
            width: min(1120px, calc(100% - 40px));
            min-height: 100vh;
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(260px, 0.85fr) minmax(360px, 1.15fr);
            align-items: center;
            gap: clamp(40px, 8vw, 120px);
            padding: 48px 0;
        }

        .intro { position: relative; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
            color: var(--accent);
            font: 700 12px/1 Arial, sans-serif;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .eyebrow::before { content: ""; width: 30px; height: 3px; background: var(--accent); }
        h1 { max-width: 560px; margin: 0; font-size: clamp(52px, 7vw, 94px); line-height: .88; letter-spacing: -4px; }
        .intro p { max-width: 390px; margin: 30px 0 0; color: var(--muted); font: 18px/1.5 Arial, sans-serif; }
        .stamp {
            width: 118px;
            height: 118px;
            display: grid;
            place-items: center;
            margin-top: 52px;
            border: 2px solid var(--ink);
            border-radius: 50%;
            color: var(--ink);
            font: 700 11px/1.2 Arial, sans-serif;
            text-align: center;
            transform: rotate(-12deg);
        }

        .card {
            position: relative;
            padding: clamp(28px, 5vw, 54px);
            background: var(--panel);
            border: 1px solid var(--line);
            box-shadow: 12px 12px 0 var(--lime);
        }
        .card::before { content: "01"; position: absolute; top: 22px; right: 26px; color: var(--accent); font: 700 13px Arial, sans-serif; }
        h2 { margin: 0 0 8px; font-size: 34px; line-height: 1; }
        .subhead { margin: 0 0 30px; color: var(--muted); font: 14px Arial, sans-serif; }
        .fields { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 16px; }
        label { display: grid; gap: 8px; color: var(--muted); font: 700 11px Arial, sans-serif; letter-spacing: 1px; text-transform: uppercase; }
        label:first-child { grid-column: 1 / -1; }
        input, select {
            width: 100%;
            padding: 13px 0 10px;
            border: 0;
            border-bottom: 2px solid var(--line);
            outline: 0;
            color: var(--ink);
            background: transparent;
            font: 18px Georgia, serif;
        }
        input:focus, select:focus { border-color: var(--accent); }
        .actions { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-top: 38px; }
        button { padding: 15px 22px; border: 0; color: #17231d; background: var(--lime); cursor: pointer; font: 700 13px Arial, sans-serif; letter-spacing: .5px; }
        button:hover { background: var(--accent); color: #fffdf8; }
        .step { color: var(--muted); font: 12px Arial, sans-serif; }

        @media (max-width: 760px) {
            .shell { grid-template-columns: 1fr; gap: 42px; padding: 38px 0 54px; }
            h1 { font-size: clamp(58px, 17vw, 82px); }
            .stamp { display: none; }
            .card { box-shadow: 8px 8px 0 var(--lime); }
        }
        @media (max-width: 440px) {
            .shell { width: min(100% - 28px, 1120px); }
            .fields { grid-template-columns: 1fr; }
            label:first-child { grid-column: auto; }
            .actions { align-items: flex-start; flex-direction: column-reverse; }
            button { width: 100%; }
        }
    </style>
</head>
<body>
<main class="shell">
    <section class="intro">
        <div class="eyebrow">Dupla / cadastro</div>
        <h1>Comece<br>por você.</h1>
        <p>Registre os dados da primeira pessoa. Depois, a gente coloca os dois lados na mesma tela.</p>
        <div class="stamp">DOIS<br>PERFIS<br>UMA<br>HISTÓRIA</div>
    </section>

    <section class="card" aria-labelledby="form-title">
        <h2 id="form-title">Primeira pessoa</h2>
        <p class="subhead">Um pouco de contexto para começar.</p>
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
                <label>Tema da interface
                    <select name="tema">
                        <option value="claro" <?= $tema == "claro" ? "selected" : ""; ?>>Claro</option>
                        <option value="escuro" <?= $tema == "escuro" ? "selected" : ""; ?>>Escuro</option>
                    </select>
                </label>
            </div>
            <div class="actions">
                <span class="step">ETAPA 1 DE 2</span>
                <button type="submit">Continuar para a segunda pessoa &#8594;</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>