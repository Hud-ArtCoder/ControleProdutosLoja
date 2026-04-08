<?php 
include 'conexao.php';
$id = $_GET['id'];
$sql = "SELECT * FROM produtos WHERE id = $id";
$resultado = $conn->query($sql);
$produto = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div>
        <h1>Editar Produto</h1>
        <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?php echo $produto['nome']; ?>" required>
            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" required><?php echo $produto['descricao']; ?></textarea>
            <label for="preco">Preço:</label>
            <input type="number" id="preco" name="preco" step="0.01" value="<?php echo $produto['preco']; ?>" required>
            <label for="quantidade">Quantidade:</label>
            <input type="number" id="quantidade" name="quantidade" value="<?php echo $produto['quantidade']; ?>" required>
            <button type="submit">Atualizar</button>
        </form>
    </div>
</body>
</html>