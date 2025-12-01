<?php
include_once("conexao.php");

$id = $_POST['id_usuario'];
$token = $_POST['token'];
$senha = $_POST['senha'];
$senha2 = $_POST['senha2'];

if ($senha !== $senha2) {
    echo "As senhas não coincidem!";
    exit;
}

// Verifica se o token ainda é válido
$sql = "SELECT * FROM recuperacao_senha WHERE token = ? AND id_usuario = ? AND expira > NOW()";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $token, $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Token inválido!";
    exit;
}

// Hash da senha
$hash = password_hash($senha, PASSWORD_DEFAULT);

// Atualiza a senha do usuário
$sql2 = "UPDATE usuario SET senha = ? WHERE id_usuario = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("si", $hash, $id);
$stmt2->execute();

// Apaga o token
$sql3 = "DELETE FROM recuperacao_senha WHERE token = ?";
$stmt3 = $conn->prepare($sql3);
$stmt3->bind_param("s", $token);
$stmt3->execute();

echo "Senha alterada com sucesso!";
?>
