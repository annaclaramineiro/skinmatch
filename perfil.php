<?php
session_start();
header("Cache-Control: no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if(!isset($_SESSION['id_usuario'])) {
  header ("Location: login.html");
  exit;
}
?>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SkinMatch - Página Inicial</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    /* 🌿 GERAL */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #f4eee9;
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

    .cuidados {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 40px;
      padding: 50px 20px;
      background-color: #f4eee9;
    }

    .cartao {
      width: 280px;
      padding: 25px;
      border-radius: 25px;
      text-align: center;
      color: #fff;
    }

    .cartao img {
      width: 100%;
      border-radius: 20px;
      margin-bottom: 15px;
    }

    .cartao:nth-child(1) {
      background-color: #5e3c27;
    }

    .cartao:nth-child(2) {
      background-color: #b26b3f;
    }

    .cartao:nth-child(3) {
      background-color: #c79d75;
    }

    .cartao h3 {
      font-size: 1.2em;
      margin-bottom: 10px;
    }

    .cartao p {
      font-size: 0.9em;
      line-height: 1.4;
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
    <div class="top-bar"></div>

    <div class="header-content">
      <img src="logo.png" alt="Logo SkinMatch" class="logo">

      <div class="menu-toggle" onclick="toggleMenu()">☰</div>

      <nav class="menu">
      
        <a href="sobre.html"><i class="fa-solid fa-users"></i> Quem somos</a>
        <a href="agende.php"><i class="fa-solid fa-calendar"></i> Agende sua consulta</a>
        <a href="questionario.php"><i class="fa-solid fa-circle-question"></i> Descubra sua pele</a>
        <a href="cadastro.php"><i class="fa-solid fa-circle-user"></i> Cadastro</a>
        <a href="perfil1.php"><i class="fa-solid fa-id-badge"></i> Perfil</a>
         <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> sair</a>

        
      </nav>
    </div>
  </header>

  <main>
    <section class="banner">
      <img src="banner1.png" alt="Cuidados com a pele">
    </section>

    <section class="cuidados">
      <div class="cartao">
        <img src="balao1.png" alt="Hidratação e Proteção">
        <h3>Hidratação e Proteção</h3>
        <p>
          A falta de hidratação causa ressecamento e sensibilidade.
          Cuide com cremes com ácido hialurônico e protetor solar.
        </p>
      </div>

      <div class="cartao">
        <img src="balao2.png" alt="Controle da Oleosidade e Acne">
        <h3>Controle da Oleosidade e Acne</h3>
        <p>
          A oleosidade em excesso causa brilho e entupimento dos poros.
          Cuide com limpeza diária e produtos com ácido salicílico.
        </p>
      </div>

      <div class="cartao">
        <img src="balao3.png" alt="Renovação e Uniformidade">
        <h3>Renovação e Uniformidade</h3>
        <p>
          Manchas e poros dilatados deixam a pele irregular.
          Cuide com esfoliação leve e produtos com vitamina C.
        </p>
      </div>
    </section>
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



  
  <script>
    // Fixar sombra ao rolar
    window.addEventListener('scroll', function () {
      const header = document.querySelector('header');
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });

    // Ativar o menu responsivo
    function toggleMenu() {
      document.querySelector('.menu').classList.toggle('ativo');
    }

    // Destacar a página atual
    document.addEventListener("DOMContentLoaded"), () => {
      const links = document.querySelectorAll("nav a");
      const current = window.location.pathname.split("/").pop();
    }