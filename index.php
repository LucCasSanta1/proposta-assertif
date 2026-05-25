<?php
session_start();
$erro = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['senha'] === 'SENHA_DO_CLIENTE') {
        $_SESSION['auth'] = true;
        header('Location: proposta.php');
        exit;
    }
    $erro = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposta Comercial - Assertif</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', Arial, sans-serif;
            background: #0f1c2e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card {
            background: white;
            padding: 48px 40px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }
        .logo {
            font-size: 22px;
            font-weight: 700;
            color: #0f1c2e;
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }
        .logo span { color: #e05a2b; }
        .subtitle {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 32px;
        }
        label {
            display: block;
            text-align: left;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
        }
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }
        input[type="password"]:focus { border-color: #e05a2b; }
        button {
            width: 100%;
            padding: 13px;
            background: #e05a2b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: 16px;
            transition: background 0.2s;
        }
        button:hover { background: #c44e22; }
        .erro {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 13px;
            margin-top: 14px;
        }
        .footer {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 28px;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">Assertif<span>.</span></div>
    <div class="subtitle">Consultoria Tributária</div>

    <form method="POST" action="">
        <label for="senha">Senha de acesso</label>
        <input type="password" id="senha" name="senha" placeholder="Digite a senha" autofocus>
        <button type="submit">Acessar proposta</button>
        <?php if ($erro): ?>
        <div class="erro">Senha incorreta. Verifique e tente novamente.</div>
        <?php endif; ?>
    </form>

    <div class="footer">Material confidencial &mdash; uso exclusivo do destinatário</div>
</div>
</body>
</html>
