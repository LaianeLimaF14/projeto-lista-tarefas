<!DOCTYPE html>
<html>
<head><title>Produtos</title></head>
<body>
    <h1>Produtos</h1>
    <a href="?action=dashboard">Voltar</a> | 
    <a href="?action=product_create">Novo Produto</a>
    <hr>
    <table border="1">
        <tr><th>ID</th><th>Nome</th><th>Preço</th><th>Ações</th></tr>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td>R$ <?= number_format($p['price'], 2, ',', '.') ?></td>
            <td>
                <a href="?action=product_edit&id=<?= $p['id'] ?>">Editar</a>
                <a href="?action=product_delete&id=<?= $p['id'] ?>" onclick="return confirm('Excluir?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>