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

// QUERY CERTA ↓
$sql = "INSERT INTO questionario (tipo_pele, observacoes, data_resposta, id_usuario)
        VALUES (?, ?, NOW(), ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "<script>alert('Erro no prepare: " . addslashes($conn->error) . "');</script>";
    exit;
}

if (!$stmt->bind_param("ssi", $tipo_pele, $observacoes, $id_usuario)) {
    echo "<script>alert('Erro no bind_param: " . addslashes($stmt->error) . "');</script>";
    exit;
}

if ($stmt->execute()) {
    echo "<script>alert('Salvo!'); window.location='perfil.php';</script>";
} else {
    echo "<script>alert('Erro no execute: " . addslashes($stmt->error) . "');</script>";
}

$stmt->close();
$conn->close();
?>
