<?php
session_start();
include_once("conexao.php");

// Verifica login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit;
}

// Verifica se recebeu o ID
if (!isset($_GET['id'])) {
    echo "<script>alert('Profissional não selecionado.'); window.location='agende.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// Buscar dados do profissional
$id_profissional = intval($_GET['id']);

$sql = "SELECT 
            p.nome,
            p.especialidade,
            p.endereco,
            p.foto,
            c.nome_cidade,
            u.nome_uf
        FROM profissional p
        LEFT JOIN cidade c ON p.id_cidade = c.id_cidade
        LEFT JOIN uf u ON p.id_uf = u.id_uf
        WHERE p.id_profissional = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_profissional);
$stmt->execute();
$profissional = $stmt->get_result()->fetch_assoc();

if (!$profissional) {
    echo "<script>alert('Profissional não encontrado.'); window.location='agende.php';</script>";
    exit;
}

// Foto do profissional
$foto = !empty($profissional['foto']) 
        ? "uploads/profissionais/" . $profissional['foto']
        : "uploads/profissionais/default.jpg";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Agendar Consulta</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Poppins", sans-serif;
    background-color: #f8f5f2;
    padding-top: 130px;
}

/* HEADER */
header {
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 999;
    background-color: #e3d7ce;
    border-bottom: 8px solid #71472d;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 40px;
}

.logo {
    width: 100px;
}

.menu-toggle {
    display: none;
    font-size: 28px;
    color: #71472d;
    cursor: pointer;
}

nav.menu {
    display: flex;
    gap: 15px;
}

nav a {
    color: #71472d;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 6px;
}

nav a:hover {
    background: #91714f;
    color: #fff;
}

/* RESPONSIVO MENU */
@media (max-width: 768px) {
    nav.menu {
        display: none;
        flex-direction: column;
        text-align: center;
        width: 100%;
    }
    nav.menu.ativo {
        display: flex;
    }
    .menu-toggle {
        display: block;
    }
}

/* CONTAINER */
.container {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
}

.prof-data {
    display: flex;
    gap: 20px;
    align-items: center;
    margin-bottom: 20px;
}

.prof-data img {
    width: 130px;
    height: 130px;
    border-radius: 12px;
    object-fit: cover;
}

.prof-data h2 {
    color: #71472d;
}

label {
    font-weight: bold;
    margin-top: 15px;
    display: block;
}

input, select {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-top: 6px;
}

button {
    margin-top: 20px;
    width: 100%;
    padding: 13px;
    background: #71472d;
    color: #fff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
}

button:hover {
    background: #8d6a46;
}
</style>
</head>

<body>

<header>
    <div class="header-content">
      <img src="logo.png" class="logo">

      <div class="menu-toggle" onclick="toggleMenu()">☰</div>

      <nav class="menu">
        <a href="index.html">Início</a>
        <a href="agende.php" class="ativo">Agendar</a>
        <a href="perfil.php">Perfil</a>
        <a href="logout.php">Sair</a>
      </nav>
    </div>
</header>

<div class="container">

    <div class="prof-data">
        <img src="<?= $foto ?>">

        <div>
            <h2><?= $profissional['nome'] ?></h2>
            <p><b><?= $profissional['especialidade'] ?></b></p>
            <p><?= $profissional['nome_cidade'] ?> / <?= $profissional['nome_uf'] ?></p>
            <p><?= $profissional['endereco'] ?></p>
        </div>
    </div>

    <form action="salvar_agendamento.php" method="POST">

        <input type="hidden" name="id_profissional" value="<?= $id_profissional ?>">

        <label>Data</label>
        <input type="date" name="data" id="data" required>

        <label>Horário disponível</label>
        <select id="horarios" name="horario" required>
            <option value="">Selecione a data</option>
        </select>

        <label>Motivo da consulta</label>
        <input type="text" name="motivo" placeholder="Ex: Acne, melasma..." required>

        <button type="submit">Confirmar Agendamento</button>
    </form>

</div>

<script>
function toggleMenu() {
    document.querySelector("nav.menu").classList.toggle("ativo");
}

// Carregar horários automaticamente
$("#data").change(function () {
    let data = $("#data").val();

    if (data !== "") {
        $("#horarios").html("<option>Carregando...</option>");

        $.post("buscar_horarios.php", {
            data: data,
            id_profissional: <?= $id_profissional ?>
        }, function (retorno) {
            $("#horarios").html(retorno);
        });
    }
});
</script>

</body>
</html>
