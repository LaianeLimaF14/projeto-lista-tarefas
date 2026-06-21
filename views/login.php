<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Autenticação - Sistema de Tarefas</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 40px;">
    <h1>Controle de Acesso</h1>

    <?php if (isset($error)): ?>
        <p style="color: red; font-weight: bold;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <p style="color: green; font-weight: bold;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <table cellpadding="20" style="border-collapse: collapse; width: 100%; max-width: 800px;">
        <tr>
            <td valign="top" style="border-right: 1px solid #ccc; width: 50%;">
                <h2>Iniciar Sessão</h2>
                <form action="?action=login" method="POST">
                    <input type="hidden" name="auth_action" value="login">
                    
                    <label>E-mail:</label><br>
                    <input type="email" name="email" required style="width: 90%; padding: 5px;"><br><br>
                    
                    <label>Senha:</label><br>
                    <input type="password" name="password" required style="width: 90%; padding: 5px;"><br><br>
                    
                    <button type="submit" style="padding: 7px 15px;">Entrar</button>
                </form>
            </td>

            <td valign="top" style="width: 50%;">
                <h2>Criar Conta</h2>
                <form action="?action=register" method="POST">
                    <input type="hidden" name="auth_action" value="register">
                    
                    <label>Nome Completo:</label><br>
                    <input type="text" name="name" required style="width: 90%; padding: 5px;"><br><br>
                    
                    <label>E-mail:</label><br>
                    <input type="email" name="email" required style="width: 90%; padding: 5px;"><br><br>
                    
                    <label>Senha:</label><br>
                    <input type="password" name="password" required style="width: 90%; padding: 5px;"><br><br>
                    
                    <button type="submit" style="padding: 7px 15px;">Registar</button>
                </form>
            </td>
        </tr>
    </table>
</body>
</html>