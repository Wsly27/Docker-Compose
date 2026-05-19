<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Pessoas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background: #f5f5f5; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        input, button { padding: 10px; margin: 8px 0; width: 100%; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #007bff; color: white; border: none; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        .btn { background: #28a745; text-decoration: none; color: white; padding: 10px 15px; display: inline-block; border-radius: 5px; margin-top: 10px; text-align: center; }
        .btn:hover { background: #1e7e34; }
        .sucesso { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Cadastro de Pessoa</h1>
        <?php if(isset($_GET['sucesso'])): ?>
            <div class="sucesso">✅ Cadastro realizado com sucesso!</div>
        <?php endif; ?>
        <form action="cadastrar.php" method="POST">
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="text" name="sobrenome" placeholder="Sobrenome" required>
            <input type="text" name="endereco" placeholder="Endereço" required>
            <button type="submit">💾 Salvar</button>
        </form>
        <a href="listar.php" class="btn">📋 Ver Cadastros</a>
    </div>
</body>
</html>

