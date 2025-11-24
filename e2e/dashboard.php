<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title> <style>

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        body {
            background-color: #f0f2f5; 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; 
        }

        .card {
            background: white;
            padding: 2.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        p {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

 
        .success-badge {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: inline-block;
            width: 100%;
        }


        .btn-logout {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn-logout:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>Bem-vindo!</h1>
        
        <div class="success-badge" data-cy="msg-sucesso">
            Você está logado com sucesso.
        </div>

        <p>login funcionando.</p>

        <a href="logout.php" class="btn-logout" data-cy="btn-logout">Sair do Sistema</a>
    </div>

</body>
</html>