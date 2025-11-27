<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['id_profissional'])) {
    die("Acesso negado.");
}

$id = $_SESSION['id_profissional'];

$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$telefone = trim($_POST['telefone']);
$especialidade = trim($_POST['especialidade']);
$endereco = trim($_POST['endereco']);
$cidade = trim($_POST['id_cidade']);
$uf = trim($_POST['id_uf']);

// Se senha foi preenchida → atualizar senha
$senha_sql = "";
if (!empty($_POST['senha'])) {
    $senha_hash = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $senha_sql = ", senha = '$senha_hash' ";
}

// upload de foto
$foto_nome = null;
if (!empty($_FILES['foto']['name'])) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $foto_nome = "prof_$id." . $ext;

    move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/profissionais/" . $foto_nome);

    $foto_sql = ", foto = '$foto_nome' ";
} else {
    $foto_sql = "";
}

// Atualizar DB
$sql = "UPDATE profissional SET 
            nome = ?, 
            email = ?, 
            telefone = ?, 
            especialidade = ?, 
            endereco = ?, 
            id_cidade = ?, 
            id_uf = ?
            $senha_sql
            $foto_sql
        WHERE id_profissional = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssi",
    $nome, $email, $telefone, $especialidade,
    $endereco, $cidade, $uf, $id
);

if ($stmt->execute()) {
    echo "<script>alert('Perfil atualizado com sucesso!'); window.location='painel_profissional.php';</script>";
} else {
    echo "Erro: " . $conn->error;
}
?>
