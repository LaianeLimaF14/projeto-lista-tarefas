<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= isset($product) ? 'Editar' : 'Novo' ?> Produto</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 40px;">
    <h1><?= isset($product) ? 'Editar Produto' : 'Novo Produto' ?></h1>
    
    <form method="POST">
        <label>Nome:</label><br>
        <input type="text" name="name" value="<?= $product['name'] ?? '' ?>" required style="width: 300px; padding: 5px;"><br><br>
        
        <label>Descrição:</label><br>
        <textarea name="description" style="width: 300px; padding: 5px;"><?= $product['description'] ?? '' ?></textarea><br><br>
        
        <label>Preço:</label><br>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?? '' ?>" required style="width: 300px; padding: 5px;"><br><br>
        
        <button type="submit" style="padding: 7px 15px;">Salvar</button>
        <a href="?action=products">Cancelar</a>
    </form>
</body>
</html>