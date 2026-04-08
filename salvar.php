<?php 
include 'conexao.php';
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];
$quantidade = $_POST['quantidade'];

$sql = "INSERT INTO produtos (nome, descricao, preco, quantidade) VALUES ('$nome', '$descricao', '$preco', '$quantidade')";
if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Produto salvo com sucesso!');
            window.location.href = 'index.php';
          </script>"; // Redireciona para index.php após salvar notificando com um alerta
    
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}
?>