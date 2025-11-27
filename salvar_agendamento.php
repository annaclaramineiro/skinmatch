<?php
session_start();
include_once("conexao.php");

// Verifica login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit;
}

// Verifica se veio via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>alert('Acesso inválido.'); window.location='perfil.php';</script>";
    exit;
}

// Recebe dados
$id_usuario     = $_SESSION['id_usuario'];
$id_profissional = $_POST['id_profissional'] ?? null;
$data           = $_POST['data'] ?? null;
$horario        = $_POST['horario'] ?? null;
$motivo         = trim($_POST['motivo'] ?? "");

// Validação simples
if (!$id_profissional || !$data || !$horario || empty($motivo)) {
    echo "<script>alert('Preencha todos os campos.'); history.back();</script>";
    exit;
}

// 1 — Verificar se o horário já está ocupado
$check = $conn->prepare("
    SELECT id_agendamento 
    FROM agendamentos 
    WHERE id_profissional = ? AND data = ? AND horario = ?
");
$check->bind_param("iss", $id_profissional, $data, $horario);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    echo "<script>alert('Este horário já foi marcado! Escolha outro.'); history.back();</script>";
    exit;
}

// 2 — Inserir agendamento
$sql = "INSERT INTO agendamentos (id_usuario, id_profissional, data, horario, motivo)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro no prepare: " . $conn->error);
}

$stmt->bind_param("iisss", $id_usuario, $id_profissional, $data, $horario, $motivo);

if ($stmt->execute()) {
    echo "<script>alert('Consulta agendada com sucesso!'); 
    window.location='perfil.php';</script>";
} else {
    echo "<script>alert('Erro ao agendar: " . $stmt->error . "'); history.back();</script>";
}
?>
