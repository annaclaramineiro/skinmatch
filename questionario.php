<?php
session_start();
?>
<html>

<head>
  <meta charset="UTF-8">
  <title>Questionário SkinMatch</title>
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
      padding: 80px 20px;
      text-align: center;
    }

    header {
    
      top: 0;
      width: 100%;
      z-index: 999;
      transition: 0.3s ease;
    }

    .top-bar {
      background-color: #71472d;
      height: 8px;
      width: 100%;
    }

    .header-content {
      background-color: #e3d7ce;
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
      font-size: 1em;
      padding: 8px 14px;
      border-radius: 6px;
      transition: 0.3s;
    }

    nav a:hover,
    nav a.ativo {
      background-color: #91714f;
      color: #fff;
    }

    header.scrolled .header-content {
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      background-color: #e3d7ceee;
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

    .logo {
      width: 100px;
      margin: 10px;
    }
  header.scrolled .header-content {
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      background-color: #e3d7ceee;
    }
    h1 {
      color: #71472d;
      margin-bottom: 20px;
    }

    #quiz {
      max-width: 600px;
      background: #fff;
      margin: 30px auto;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .opcao {
      background-color: #e3d7ce;
      color: #71472d;
      padding: 12px;
      border-radius: 8px;
      margin: 10px 0;
      cursor: pointer;
      transition: 0.3s;
      font-weight: 500;
    }

    .opcao:hover {
      background-color: #91714f;
      color: #fff;
      transform: none;
    }

    #btnProxima {
      display: none;
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #71472d;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s;
    }

    #btnProxima:hover {
      background-color: #91714f;
    }

    #resultado {
      max-width: 500px;
      background: #fff;
      margin: 30px auto;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
.cards-produtos {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
  margin-top: 15px;
}

.card {
  background: #fff;
  border: 1px solid #e3d7ce;
  border-radius: 10px;
  padding: 15px;
  text-align: center;
  box-shadow: 0 3px 8px rgba(0,0,0,0.08);
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.12);
}

.card img {
  width: 80%;
  border-radius: 8px;
  margin-bottom: 10px;
}

.card h4 {
  color: #71472d;
  margin-bottom: 6px;
  font-size: 1em;
}

.card p {
  font-size: 0.9em;
  color: #555;
  margin-bottom: 12px;
}

.card a {
  display: inline-block;
  padding: 8px 12px;
  background: #71472d;
  color: #fff;
  border-radius: 6px;
  text-decoration: none;
  font-size: 0.9em;
  transition: 0.3s;
}

.card a:hover {
  background: #91714f;
}

    .oculto {
      display: none;
    }

    .btn-voltar {
      background-color: #71472d;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      font-size: 1em;
      cursor: pointer;
      transition: 0.3s;
      margin: 20px auto;
      display: block;
      font-family: "Poppins", sans-serif;
    }

    .btn-voltar:hover {
      background-color: #91714f;
      transform: scale(1.05);
    }
  </style>
</head>

<body>
  <header>
    <img src="logo.png" alt="Logo SkinMatch" class="logo">
  </header>

  <h1>Descubra seu tipo de pele</h1>

  <div id="quiz">
    <h2 id="pergunta"></h2>
    <div id="opcoes"></div>
    <button id="btnProxima" onclick="proximaPergunta()">Próxima</button>
  </div>

  <div id="resultado" class="oculto"></div>

  <button class="btn-voltar" onclick="voltarPagina()"><i class="fas fa-arrow-left"></i> Voltar</button>

  <script>
    const perguntas = [
      {
        texto: "1. Sua pele costuma ficar oleosa durante o dia?",
        opcoes: [
          { texto: "Sim, bastante", tipo: "oleosa" },
          { texto: "Às vezes", tipo: "mista" },
          { texto: "Quase nunca", tipo: "seca" }
        ]
      },
      {
        texto: "2. Você sente a pele repuxando após lavar o rosto?",
        opcoes: [
          { texto: "Sim", tipo: "seca" },
          { texto: "Às vezes", tipo: "mista" },
          { texto: "Não", tipo: "oleosa" }
        ]
      },
      {
        texto: "3. Sua pele apresenta brilho excessivo na zona T (testa, nariz e queixo)?",
        opcoes: [
          { texto: "Sim", tipo: "oleosa" },
          { texto: "Somente às vezes", tipo: "mista" },
          { texto: "Não", tipo: "seca" }
        ]
      },
      {
        texto: "4. Qual dessas situações descreve melhor sua pele?",
        opcoes: [
          { texto: "Produz muito óleo", tipo: "oleosa" },
          { texto: "Equilibrada, às vezes um pouco oleosa", tipo: "mista" },
          { texto: "Descama / fica áspera", tipo: "seca" },
          { texto: "Fica vermelha facilmente ou irritada", tipo: "seca" }
        ]
      }
    ];

    let indiceAtual = 0;
    let pontuacao = { oleosa: 0, seca: 0, mista: 0 };

    const perguntaEl = document.getElementById("pergunta");
    const opcoesEl = document.getElementById("opcoes");
    const resultadoEl = document.getElementById("resultado");
    const btnProxima = document.getElementById("btnProxima");

    function mostrarPergunta() {
      let pergunta = perguntas[indiceAtual];
      perguntaEl.textContent = pergunta.texto;
      opcoesEl.innerHTML = "";

      pergunta.opcoes.forEach(opcao => {
        const btn = document.createElement("div");
        btn.textContent = opcao.texto;
        btn.classList.add("opcao");
        btn.onclick = () => selecionarOpcao(opcao.tipo);
        opcoesEl.appendChild(btn);
      });
    }

    function selecionarOpcao(tipo) {
      pontuacao[tipo]++;
      btnProxima.style.display = "block";
    }

    function proximaPergunta() {
      btnProxima.style.display = "none";
      indiceAtual++;
      if (indiceAtual < perguntas.length) {
        mostrarPergunta();
      } else {
        mostrarResultado();
      }
    }

    function mostrarResultado() {
  document.getElementById("quiz").classList.add("oculto");
  resultadoEl.classList.remove("oculto");

  const tipo = Object.keys(pontuacao).reduce((a, b) =>
    pontuacao[a] > pontuacao[b] ? a : b
  );

 const mensagens = {
   oleosa: `
    <p>Sua pele é oleosa — Ela produz mais sebo, causando brilho excessivo e tendência à acne. Prefira produtos leves, oil-free e com textura em gel.</p>
    <br>
    <h3 style="color:#71472d; margin-bottom:10px;">🔥 Produtos recomendados:</h3>

    <div class="cards-produtos">

      <div class="card">
    <img src ="gel_limpeza.jpg">
    <h4>Gel de Limpeza Oil-Free</h4>
    <a href="https://www.principiaskin.com/gel-de-limpeza-gl-02-200g-glicerina-pca-sodio-pele-sensivel.html?gad_source=4&gad_campaignid=22190892659&gbraid=0AAAAACnHXQaZVxamCN5_RGCpAAfrNGtXm&gclid=Cj0KCQiAiqDJBhCXARIsABk2kSmCHv--OJlRwfDftcqSBlGv17dTKxJHlWsQtcxXGV7PcQrp9leygvYaAhEcEALw_wcB" target="_blank"></a>
        <p>Remove a oleosidade sem agredir a pele.</p>
              </div>

      <div cl ass="card">
        <img src="nivea.jpg" alt="Protetor Solar Toque Seco">
               <a href="https://www.amazon.com.br/NIVEA-Protetor-Solar-Facial-Antissinais/dp/B0BD6755LC/ref=asc_df_B0BD6755LC?mcid=60e6bf54461d37e3a8464f10126852df&tag=googleshopp00-20&linkCode=df0&hvadid=709963977515&hvpos=&hvnetw=g&hvrand=5768907612045273436&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=1001566&hvtargid=pla-1790989501331&psc=1&language=pt_BR&gad_source=4" target="_blank">
 <h4>Protetor Solar Toque Seco</h4></a>
        <p>Controle de brilho com proteção diária.</p>
      </div>

      <div class="card">
        <img src="hidratante.jpg" alt="Hidratante em Gel">
        <a href="https://www.amazon.com.br/Garnier-Uniform-Hidratante-Facial-Antiacne/dp/B0DP82JTQH/ref=asc_df_B0DP82JTQH?mcid=273fa97aab093fdab5c0fbfe837adc94&tag=googleshopp00-20&linkCode=df0&hvadid=709963977566&hvpos=&hvnetw=g&hvrand=9088550502362939049&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=1001566&hvtargid=pla-2392718075008&language=pt_BR&gad_source=1&th=1" target="_blank"><h4>Hidratante em Gel</h4></a>
        <p>Hidratação leve para o dia a dia.</p>
       
      </div>

    </div>
  `,

  seca: `
    <p>Sua pele é seca — tende a repuxar e ficar opaca. Foque em hidratação profunda com ingredientes como ácido hialurônico e ceramidas.</p>
    <br>
    <h3 style="color:#71472d; margin-bottom:10px;">🔥 Produtos recomendados:</h3>

    <div class="cards-produtos">

      <div class="card">
        <img src="hidratante_s.jpg" alt="Creme Hidratante">
        <h4>Creme Hidratante Profundo</h4>
        <p>Nutrientes para restaurar a barreira da pele.</p>
        <a href="https://www.amazon.com.br/Cetaphil-Lo%C3%A7%C3%A3o-Hidratante-59mL-Travel/dp/B0CKS3LM2R/ref=asc_df_B0CKS3LM2R?mcid=85c270d1d17832b383e99cd2624fe5bf&tag=googleshopp00-20&linkCode=df0&hvadid=709963977494&hvpos=&hvnetw=g&hvrand=6636156643091451817&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=9196984&hvtargid=pla-2371561759341&language=pt_BR&gad_source=4&th=1" target="_blank"><i class="fa-solid fa-bag-shopping"></i></a>
      </div>

      <div class="card">
        <img src="serum.jpg" alt="Sérum Hialurônico">
        <h4>Sérum de Ácido Hialurônico</h4>
        <p>Hidratação intensa e brilho natural.</p>
        <a href="https://www.amazon.com.br/S%C3%A9rum-Hidratante-Principia-%C3%81cidos-Hialur%C3%B4nicos/dp/B08N18SRNJ/ref=asc_df_B08N18SRNJ?mcid=ea500ddaffe73f999884f498600344de&tag=googleshopp00-20&linkCode=df0&hvadid=709963977566&hvpos=&hvnetw=g&hvrand=7333264658801694479&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=9196984&hvtargid=pla-1122240417489&psc=1&language=pt_BR&gad_source=1" target="_blank"><i class="fa-solid fa-bag-shopping"></i></a>
      </div>

      <div class="card">
        <img src="protetor.jpg" alt="Protetor facial">
        <h4>Protetor Facial</h4>
        <p>Perfeito para pele seca e sensível.</p>
        <a href="https://www.amazon.com.br/Novo-Neutrogena-Sun-Fresh-Facial/dp/B08NVML21R/ref=asc_df_B08NVML21R?mcid=dc0f1af58fa43623b22da18dc23ad784&tag=googleshopp00-20&linkCode=df0&hvadid=709963977515&hvpos=&hvnetw=g&hvrand=3760053439374279402&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=9196984&hvtargid=pla-1188056155144&language=pt_BR&gad_source=1&th=1" target="_blank"><i class="fa-solid fa-bag-shopping"></i></a>
      </div>

    </div>
  `,

  mista: `
    <p>Sua pele é mista — oleosa na zona T e seca nas bochechas. O segredo é equilibrar hidratação e controle de brilho.</p>
    <br>
    <h3 style="color:#71472d; margin-bottom:10px;">🔥 Produtos recomendados:</h3>

    <div class="cards-produtos">

      <div class="card">
        <img src="hidratante.m.jpg" alt="Hidratante em gel">
        <h4>Hidratante em gel</h4>
        <p>Controla o brilho sem ressecar.</p>
        <a href="https://www.amazon.com.br/Hidratante-Facial-Neutrogena-Hydro-Boost/dp/B06XQ27YLL/ref=asc_df_B06XQ27YLL?mcid=5e2923a0e9123595ae2852db19a04f89&tag=googleshopp00-20&linkCode=df0&hvadid=709877018109&hvpos=&hvnetw=g&hvrand=17555304964041841971&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=9196984&hvtargid=pla-384190047758&language=pt_BR&gad_source=4&th=1" target="_blank"><i class="fa-solid fa-bag-shopping"></i></a>
      </div>

      <div class="card">
        <img src="gel_limpeza.m.jpg" alt="Gel de limpeza suave">
        <h4>Gel de Limpeza Suave</h4>
        <p>Limpeza sem agressão.</p>
        <a href="https://www.amazon.com.br/Hidratante-Facial-Neutrogena-Hydro-Boost/dp/B06XQ27YLL/ref=asc_df_B06XQ27YLL?mcid=5e2923a0e9123595ae2852db19a04f89&tag=googleshopp00-20&linkCode=df0&hvadid=709877018109&hvpos=&hvnetw=g&hvrand=17555304964041841971&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=9196984&hvtargid=pla-384190047758&language=pt_BR&gad_source=4&th=1" target="_blank"><i class="fa-solid fa-bag-shopping"></i></a>
      </div>

      <div class="card">
        <img src="simple.jpg" alt="Sérum Balance">
        <h4>Sérum Balance Control</h4>
        <p>Equilibra oleosidade e hidratação.</p>
        <a href="https://simpleorganic.com.br/products/ultra-serum-acido-glicolico-acido-hilauronico-squalane?utm_source=chatgpt.com" target="_blank"><i class="fa-solid fa-bag-shopping"></i></a>
      </div>

    </div>
  `
};


  // Conteúdo do resultado
  resultadoEl.innerHTML = `
  <h2>Resultado do teste</h2>
  ${mensagens[tipo]}

  <form action="salvar_questionario.php" method="POST">
      <input type="hidden" name="tipo_pele" value="${tipo}">
      <button type="submit" class="btn-voltar">Salvar diagnóstico</button>
  </form>

  <button onclick="window.location.reload()" class="btn-voltar">Refazer teste</button>
`;
    }

    function voltarPagina() {
      window.history.back();
    }

    mostrarPergunta();
  </script>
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
    </script>
</body>

</html>