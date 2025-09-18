<?php
include 'conexao.php';

// Recebe os dados do formulário
$nome  = $_POST['nome'];
$email = $_POST['email'];

// Insere no banco de dados
$sql = "INSERT INTO usuarios (nome, email) VALUES ('$nome', '$email')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao cadastrar: " . $conn->error;
}
?>
