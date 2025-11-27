<?php
session_start();
include_once("conexao.php");

// Verifica login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit;
}

// Buscar profissionais (JOIN CORRETO)
$sql = "SELECT 
            p.id_profissional,
            p.nome,
            p.especialidade,
            p.endereco,
            p.foto,
            c.nome_cidade,
            u.nome_uf
        FROM profissional p
        LEFT JOIN cidade c ON p.id_cidade = c.id_cidade
        LEFT JOIN uf u ON p.id_uf = u.id_uf
        ORDER BY u.nome_uf, c.nome_cidade, p.nome ASC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Agende sua Consulta</title>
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
    color: #333;
    padding-top: 130px;
}

h2 {
    text-align: center;
    color: #71472d;
    margin-bottom: 30px;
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

nav.menu {
    display: flex;
    gap: 15px;
}

nav a {
    color: #71472d;
    text-decoration: none;
    font-size: 0.9em;
    padding: 8px 14px;
    border-radius: 6px;
    transition: 0.3s;
}

nav a:hover,
nav a.ativo {
    background-color: #91714f;
    color: #fff;
}

.menu-toggle {
    display: none;
    font-size: 28px;
    color: #71472d;
    cursor: pointer;
}

@media (max-width: 768px) {
    nav.menu {
        display: none;
        flex-direction: column;
        background-color: #e3d7ce;
        width: 100%;
        text-align: center;
        padding: 10px 0;
    }
    nav.menu.ativo {
        display: flex;
    }
    .menu-toggle {
        display: block;
    }
}

/* CARDS */
.container {
    max-width: 900px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-3px);
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 12px;
}

.card h3 {
    margin-top: 12px;
    font-size: 1.3em;
    color: #71472d;
}

.card p {
    margin: 4px 0;
}

.btn {
    display: block;
    text-align: center;
    margin-top: 12px;
    padding: 10px;
    background: #71472d;
    color: white;
    border-radius: 8px;
    text-decoration: none;
}

.btn:hover {
    background: #8d6a46;
}
</style>
</head>

<body>

<header>
    <div class="header-content">
      <img src="logo.png" alt="Logo SkinMatch" class="logo">
      <div class="menu-toggle" onclick="toggleMenu()">☰</div>

      <nav class="menu">
        <a href="index.html"><i class="fa-solid fa-house"></i> Página Inicial</a>
        <a href="sobre.html"><i class="fa-solid fa-users"></i> Quem somos</a>
        <a href="agende.php" class="ativo"><i class="fa-solid fa-calendar"></i> Agende sua consulta</a>
        <a href="questionario.php"><i class="fa-solid fa-circle-question"></i> Descubra sua pele</a>
        <a href="cadastro.php"><i class="fa-solid fa-circle-user"></i> Cadastro</a>
        <a href="profissional.html"><i class="fa-solid fa-user-nurse"></i> Para profissionais</a>
        <a href="login.html"><i class="fa-solid fa-arrow-right-to-bracket"></i>Login</a>
      </nav>
    </div>
</header>

<h2>Profissionais Disponíveis</h2>

<div class="container">

<?php while ($p = $result->fetch_assoc()): ?>

    <?php
        $foto = !empty($p['foto']) 
            ? "uploads/profissionais/" . $p['foto'] 
            : "uploads/profissionais/default.jpg";
    ?>

    <div class="card">

        <img src="<?= $foto ?>" alt="Foto do profissional">

        <h3><?= $p['nome'] ?></h3>

        <p><b>Especialidade:</b> <?= $p['especialidade'] ?></p>
        <p><b>Endereço:</b> <?= $p['endereco'] ?></p>
        <p><b>Cidade:</b> <?= $p['nome_cidade'] ?></p>
        <p><b>UF:</b> <?= $p['nome_uf'] ?></p>

        <a class="btn" href="agendamento.php?id=<?= $p['id_profissional'] ?>">
            Agendar Consulta
        </a>

    </div>

<?php endwhile; ?>

</div>

<script>
function toggleMenu(){
    document.querySelector("nav.menu").classList.toggle("ativo");
}
</script>

</body>
</html>
