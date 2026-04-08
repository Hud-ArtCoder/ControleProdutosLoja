<?php include 'conexao.php'; ?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Controle de Produtos</h1>
        <form action="salvar.php" method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>
            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" required></textarea>
            <label for="preco">Preço:</label>
            <input type="number" id="preco" name="preco" step="0.01" required>
            <label for="quantidade">Quantidade:</label>
            <input type="number" id="quantidade" name="quantidade" required>
            <button type="submit">Salvar</button>
        </form>

        <h2>Lista de Produtos</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Ações</th>
            </tr>
            <?php 
            $sql = "SELECT * FROM produtos";
            $resultado = $conn->query($sql);
            if ($resultado->num_rows > 0) {
                while($produto = $resultado->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $produto['id'] . "</td>";
                    echo "<td>" . $produto['nome'] . "</td>";
                    echo "<td>" . $produto['descricao'] . "</td>";
                    echo "<td>" . "R$ " . number_format($produto['preco'], 2, ',', '.') . "</td>";
                    echo "<td>" . $produto['quantidade'] . "</td>";
                    echo "<td>
                    <a class='editar' href='editar.php?id=" . $produto['id'] . "'>Editar</a>
                    <a class='excluir' href='excluir.php?id=" . $produto['id'] . "' onclick=\"return confirm('Tem certeza que deseja excluir este produto?');\">Excluir</a>
                    </td>"; // faz a confirmação antes de excluir o produto
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Nenhum produto encontrado.</td></tr>";
            }
            ?>
        </table>    
    </div>
    
</body>
</html>