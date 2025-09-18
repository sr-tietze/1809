<?php
include 'conexao.php';

// Verifica se recebeu o ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "SELECT * FROM usuarios WHERE id = $id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
    } else {
        echo "Usuário não encontrado.";
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuário</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Editar Usuário</h2>

<form action="update.php" method="post">
  <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

  <label>Nome:</label><br>
  <input type="text" name="nome" value="<?php echo $usuario['nome']; ?>" required><br><br>

  <label>Email:</label><br>
  <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required><br><br>

  <button type="submit">Salvar Alterações</button>
</form>

<br>
<a href="index.php">← Voltar</a>

</body>
</html>
