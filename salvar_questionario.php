<?php
session_start();
include_once("conexao.php");

// Verifica login
if (!isset($_SESSION['id_usuario'])) {
    echo "<script>alert('Você precisa estar logado para salvar seu resultado.'); window.location='login.html';</script>";
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$tipo_pele = $_POST['tipo_pele'];
$observacoes = $_POST['observacoes'];

// SQL para salvar o teste completo
$sql = "INSERT INTO questionario (id_usuario, tipo_pele, observacoes, data_resposta) 
        VALUES (?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $id_usuario, $tipo_pele, $observacoes);

if ($stmt->execute()) {
    echo "<script>alert('Resultado salvo com sucesso!'); window.location='perfil.php';</script>";
} else {
    echo "<script>alert('Erro ao salvar.'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
