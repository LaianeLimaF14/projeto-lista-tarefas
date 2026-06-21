<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tarefa</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 40px;">
    <h1><?= isset($task) ? 'Editar' : 'Nova' ?> Tarefa</h1>
    
    <form method="POST">
        <label>Título da Tarefa:</label><br>
        <input type="text" name="title" value="<?= $task['title'] ?? '' ?>" required style="width: 300px; padding: 5px;"><br><br>
        
        <label>Status:</label><br>
        <select name="status" style="padding: 5px;">
            <option value="pendente" <?= (isset($task) && $task['status'] === 'pendente') ? 'selected' : '' ?>>Pendente</option>
            <option value="concluida" <?= (isset($task) && $task['status'] === 'concluida') ? 'selected' : '' ?>>Concluída</option>
        </select><br><br>
        
        <button type="submit" style="padding: 7px 15px;">Salvar Tarefa</button>
        <a href="?action=dashboard">Cancelar</a>
    </form>
</body>
</html>