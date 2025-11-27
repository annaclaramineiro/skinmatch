<?php
session_start();
include_once("conexao.php");

// Verifica login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit;
}

$id = $_SESSION['id_usuario'];

// Busca dados do usuário
$sql = "SELECT nome, email, telefone, cpf, endereco, datanascimento 
        FROM usuario WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

// Busca testes de pele
$sql2 = "SELECT tipo_pele, observacoes, data_resposta 
         FROM questionario WHERE id_usuario = ? ORDER BY data_resposta DESC";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $id);
$stmt2->execute();
$testes = $stmt2->get_result();
?>

<html>
<head>
<meta charset="UTF-8">
<title>Meu Perfil - SkinMatch</title>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
     * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4eee9;
        margin: 0;
        color: #2f1d16;
    }

  /* 🌿 HEADER */
    header {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 999;
      background-color: #e3d7ce;
      border-bottom: 8px solid #71472d;
      transition: 0.3s ease;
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


    main {
      padding-top: 130px;
    }

    .banner img {
      width: 100%;
      height: auto;
      display: block;
    }


    h2 {
        text-align: center;
        color: #7a2b10;
        margin-bottom: 20px;
    }

    .dados {
        background-color: #e7e1dc;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .dados p {
        font-size: 1.1em;
        margin: 8px 0;
    }

    .teste-card {
        background-color: #f6f1ed;
        border-left: 6px solid #71472d;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 12px;
    }

    .botao {
        display: inline-block;
        background: #71472d;
        color: #fff;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.3s;
    }

    .botao:hover {
        background: #91714f;
    }
     /* 🌿 RODAPÉ */
   footer {
  background-color: #5e3c27; /* tom marrom */
  color: #fff;
  padding: 40px 20px;
  text-align: center;
  font-family: 'Poppins', sans-serif;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 40px;
  max-width: 1000px;
  margin: 0 auto 20px auto;
}

.footer-box {
  width: 230px;
  text-align: left;
}

.footer-box i {
  font-size: 28px;
  color: #fff;
  margin-bottom: 10px;
}

.footer-box h4 {
  font-size: 1em;
  font-weight: 700;
  margin-bottom: 8px;
}

.footer-box p {
  font-size: 0.9em;
  line-height: 1.5;
  color: #f1e9e3;
}

.email {
  font-size: 0.9em;
  color: #f3d8c2;
}
</style>

</head>
<body>
<header>
<div class="header-content">
      <img src="logo.png" alt="Logo SkinMatch" class="logo">

      <div class="menu-toggle" onclick="toggleMenu()">☰</div>

      <nav class="menu">
      
      <a href="perfil.php"><i class="fa-solid fa-house"></i> Página Inicial </a>
        <a href="sobre.html"><i class="fa-solid fa-users"></i> Quem somos</a>
        <a href="agende.php"><i class="fa-solid fa-calendar"></i> Agende sua consulta</a>
        <a href="questionario.php"><i class="fa-solid fa-circle-question"></i> Descubra sua pele</a>
        <a href="cadastro.php"><i class="fa-solid fa-circle-user"></i> Cadastro</a>
         <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> sair</a>
</nav>
</div>
</header>
<main>

<h2>Meu Perfil</h2>

<div class="dados">
    <p><b>Nome:</b> <?= htmlspecialchars($usuario['nome']) ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($usuario['email']) ?></p>
    <p><b>Telefone:</b> <?= htmlspecialchars($usuario['telefone']) ?></p>
    <p><b>CPF:</b> <?= htmlspecialchars($usuario['cpf']) ?></p>
    <p><b>Endereço:</b> <?= htmlspecialchars($usuario['endereco']) ?></p>
    <p><b>Data de nascimento:</b> <?= date('d/m/Y', strtotime($usuario['datanascimento'])) ?></p>
</div>

<a class="botao" href="questionario.php">Fazer novo teste</a>

<h2>Meus Diagnósticos</h2>

<?php if ($testes->num_rows > 0): ?>
    <?php while ($t = $testes->fetch_assoc()): ?>
        <div class="teste-card">
            <p><b>Tipo de pele:</b> <?= ucfirst($t['tipo_pele']) ?></p>
            <p><b>Data:</b> <?= date('d/m/Y H:i', strtotime($t['data_resposta'])) ?></p>
            <p><?= nl2br($t['observacoes']) ?></p>
        </div>
    <?php endwhile; ?>

<?php else: ?>
    <p style="text-align:center; color:#71472d; font-style:italic;">
       Você ainda não fez nenhum teste.
    </p>
<?php endif; ?>

</main>
<footer>
  <div class="footer-container">
    <div class="footer-box">
      <i class="fab fa-instagram"></i>
      <h4>DIAGNÓSTICO PERSONALIZADO</h4>
      <p>Análise rápida do seu tipo de pele e das suas necessidades.</p>
    </div>

    <div class="footer-box">
      <i class="fab fa-whatsapp"></i>
      <h4>CONEXÃO COM ESPECIALISTAS</h4>
      <p>Agende consultas com profissionais de estética e dermatologia próximos a você.</p>
    </div>

    <div class="footer-box">
      <i class="fab fa-tiktok"></i>
      <h4>ATENDIMENTO PERSONALIZADO</h4>
      <p>Por chat, whatsapp, email ou redes sociais.</p>
    </div>

    <div class="footer-box">
      <i class="fa-solid fa-wand-magic-sparkles"></i>
      <h4>RECOMENDAÇÃO INTELIGENTE</h4>
      <p>Encontre os melhores produtos de skincare de diversas marcas, indicados pro seu perfil.</p>
    </div>
  </div>

  <p class="email">@SKinMatchcontato@gmail.com</p>
</footer>
</body>
</html>
