<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login Sistema</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            margin-top: 200px;
            font-size: 20px;
        }

        form {
            border: 5px solid #99966dff;
            padding: 100px;
            border-radius: 70px;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <form action="login.php" method="POST">
        <h2>Faça login</h2>

        <?php if (isset($_GET['erro'])): ?>
            <div class="error" data-cy="msg-erro">Usuário ou senha inválidos!</div>
        <?php endif; ?>

        <label>Email:</label><br>
        <input type="email" name="email" data-cy="input-email" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" data-cy="input-senha" required><br><br>

        <button type="submit" data-cy="btn-entrar">Entrar</button>
    </form>
</body>

</html>