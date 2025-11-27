<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: perfil.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Perfil do Usuário</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="profile-container">
    <h2>Bem-vindo, <?php echo $_SESSION['username']; ?>!</h2>
    <p>Esta é sua área de perfil.</p>
    <a href="logout.php">Sair</a>
  </div>
</body>
</html>
