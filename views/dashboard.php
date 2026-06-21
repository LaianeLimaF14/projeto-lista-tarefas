<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 40px;">
    <h1>Dashboard - Olá, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuário') ?>!</h1>
    <p><a href="?action=logout" style="color: red;">Sair (Logout)</a></p>
    
    <hr>
    <h3>Navegação</h3>
    <p>➡️ <a href="?action=products" style="font-weight: bold;">Acessar a Tela Extra (CRUD de Produtos)</a></p>
    <hr>

    <h3>Minha Lista de Tarefas</h3>
    <p><a href="?action=task_create" style="background: #007bff; color: white; padding: 5px 10px; text-decoration: none;">+ Nova Tarefa</a></p>

    <table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%; max-width: 600px;">
        <tr>
            <th>ID</th>
            <th>Título da Tarefa</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
        <?php if (empty($tasks)): ?>
            <tr><td colspan="4">Nenhuma tarefa cadastrada.</td></tr>
        <?php else: ?>
            <?php foreach ($tasks as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= htmlspecialchars($t['title']) ?></td>
                <td><?= ucfirst($t['status']) ?></td>
                <td>
                    <a href="?action=task_edit&id=<?= $t['id'] ?>">Editar</a> | 
                    <a href="?action=task_delete&id=<?= $t['id'] ?>" onclick="return confirm('Excluir esta tarefa?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</body>
</html>