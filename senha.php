<?php
include_once("conexao.php");

// RECEBE TOKEN
if (!isset($_GET['token'])) {
    echo "Token inválido!";
    exit;
}

$token = $_GET['token'];

// VERIFICA TOKEN
$sql = "SELECT * FROM recuperacao_senha WHERE token = ? AND expira > NOW()";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Link expirado ou inválido!";
    exit;
}

$rec = $result->fetch_assoc();
$id_usuario = $rec['id_usuario'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Redefinir Senha</title>

<style>
body {
    background: #f4eee9;
    font-family: Poppins, sans-serif;
    padding: 30px;
}
.form-box {
    max-width: 450px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
button {
    margin-top: 20px;
    width: 100%;
    padding: 12px;
    background: #71472d;
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
}
</style>

</head>
<body>

<div class="form-box">
<h2>Redefinir Senha</h2>

<form method="POST" action="salvar_senha.php">
    <input type="hidden" name="id_usuario" value="<?= $id_usuario ?>">
    <input type="hidden" name="token" value="<?= $token ?>">

    <label>Nova Senha</label>
    <input type="password" name="senha" required>

    <label>Confirmar Senha</label>
    <input type="password" name="senha2" required>

    <button type="submit">Salvar Nova Senha</button>
</form>
</div>

</body>
</html>
