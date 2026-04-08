<?php 
include 'conexao.php';
$id = $_GET['id'];

$sql = "DELETE FROM produtos WHERE id = $id";
if ($conn->query($sql) === TRUE) {
    header("Location: index.php"); "'onclick=\"return confirm('Produto excluído com sucesso!');\";";

} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}
?>