<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Usuário - SkinMatch</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
    
    /* HEADER */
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
    a{
      color: #71472d;
      text-decoration: none;
      align-items: center;
      font-size:0.8em;
      padding: 6px 04px;
      border-radius: 10px;
      transition: 0.3s;
    }

    a:hover,
    a.ativo {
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

    /* FORMULÁRIO */
    .form-container2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .form-container2 h3 {
      font-size: 28px;
      color: #5C4033;
      font-weight: 700;
      text-shadow: 1px 1px 2px #d5c5b8;
    }

    .form-container {
      background-color: #e3d7ce;
      padding: 30px;
      border-radius: 10px;
      width: 360px;
      margin: 0 auto 40px;
      text-align: left;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
      color: #4a3223;
    }

    input, select {
      width: 100%;
      padding: 8px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    input[type="submit"] {
      width: 100%;
      padding: 10px;
      background-color: #d5a09e;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #eac0be;
    }

    /* BOTÃO VOLTAR */
    .btn-voltar {
      background-color: #71472d;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      font-size: 1em;
      cursor: pointer;
      transition: 0.3s;
      margin: 30px auto;
      display: block;
      font-family: "Poppins", sans-serif;
    }

    .btn-voltar:hover {
      background-color: #91714f;
      transform: scale(1.05);
    }

    /*RODAPÉ*/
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

  <script>
    function mascara(src, mask){
      var i = src.value.length;
      var saida = mask.substring(0,1);
      var texto = mask.substring(i);
      if (texto.substring(0,1) != saida) {
        src.value += texto.substring(0,1);
      }
    }

    function voltarPagina() {
      window.history.back();
    }

    window.addEventListener('scroll', function() {
      const header = document.querySelector('header');
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });

    document.addEventListener("DOMContentLoaded", () => {
      const links = document.querySelectorAll("nav a");
      const current = window.location.pathname.split("/").pop();

      links.forEach(link => {
        if (link.getAttribute("href") === current) {
          link.classList.add("ativo");
        }
      });
    });
  </script>
</head>

<body>
 
  <header>
    <div class="header-content">
      <img src="logo.png" alt="Logo SkinMatch" class="logo">
      <div class="menu-toggle" onclick="toggleMenu()">☰</div>

         <nav class="menu">
        <a href="index.html"><i class="fa-solid fa-house"></i> Página Inicial</a>
        <a href="sobre.html"><i class="fa-solid fa-users"></i> Quem somos</a>
        <a href="agende.php"><i class="fa-solid fa-calendar"></i> Agende sua consulta</a>
        <a href="questionario.php"><i class="fa-solid fa-circle-question"></i> Descubra sua pele</a>
        <a href="cadastro.php"><i class="fa-solid fa-circle-user"></i> Cadastro</a>
        <a href="profissional.html"><i class="fa-solid fa-user-nurse"></i> Para profissinais</a>
         <a href="login.html"><i class="fa-solid fa-arrow-right-to-bracket"></i>Login</a>
      </nav>
      </nav>
    </div>
  </header>

  <div class="form-container2">
    <h3>Cadastro de Usuário</h3>
  </div>

  <div class="form-container">
    <form action="cadastrar.php" method="post">
      <label for="nome">Nome completo</label>
      <input type="text" id="nome" name="nome" placehouder="" required>

      <label for="data">Data de nascimento</label>
      <input type="date" id="datanascimento" name="datanascimento" placeholder="Data nascimento" required>

      <label for="telefone">Telefone</label>
      <input type="text" id="telefone" name="telefone" maxlength="13" onkeypress="mascara(this, '## #####-####')" required>

      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" required>

      <label for="cpf">CPF</label>
      <input type="text" id="cpf" name="cpf" maxlength="14" onkeypress="mascara(this, '###.###.###-##')" required>
     
      <label>Estado (UF)</label>
      <select name="id_uf" id="uf" required>
      <option value="">Selecione</option>
      </select>

<label>Cidade</label>
<select name="id_cidade" id="cidade" required>
    <option value="">Selecione um estado</option>
</select>

<label>Endereço</label>
<input type="text" name="endereco" placeholder="Rua, número, bairro" required>

      <label for="senha">Senha</label>
      <input type="password" id="senha" name="senha" required>
     
      <input type="submit" value="Enviar" id="Enviar">
    </form>
      <a href="login.html"><i class="fa-solid fa-user"></i> Já possui uma conta? Faça seu login</a>
  </div>

  <button class="btn-voltar" onclick="voltarPagina()"><i class="fas fa-arrow-left"></i> Voltar</button>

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
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// CARREGAR UF
$(document).ready(function(){
    $.get("carregar_ufs.php", function(data){
        $("#uf").html(data);
    });
});

// CARREGAR CIDADES AO ESCOLHER O ESTADO
$("#uf").change(function(){
    let id_uf = $(this).val();

    $.get("carregar_cidade.php?id_uf=" + id_uf, function(data){
        $("#cidade").html(data);
    });
});
</script>

</body>

</html>
