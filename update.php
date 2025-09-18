<?php
include 'conexao.php';

// Recebe os dados do formulário
$id    = intval($_POST['id']);
$nome  = $_POST['nome'];
$email = $_POST['email'];

// Atualiza no banco
$sql = "UPDATE usuarios SET nome='$nome', email='$email' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao atualizar: " . $conn->error;
}
?>
