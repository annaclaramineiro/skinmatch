<html>
 <head>
  <title>cadastro concluido</title>
 <style>
   body {
	   display: flex;
	   align-items: center;
	   justify-content: center;
	   gap: 25px;
	   background-color: #f4eef4;
     }
	 
   p{
		 font-size: 2.0em;
		font-family: verdana;
		color: #7a2b10;
    }
a {
      color: #7a2b10;
      text-decoration: none;
      font-size: 1.1em;
      padding: 10px 15px;
      border-radius: 6px;
      transition: background-color 0.3s ease;
}
	a:hover{
      color: white;
    }
 </style>
 </head>
 <body>

 <?php

  include_once('conexao.php');
  
  $nome = $_POST['nome'];
  $datanascimento = $_POST['datanascimento'];
  $telefone = $_POST['telefone'];
  $email = $_POST['email'];
  $cpf = $_POST['cpf'];
  $endereco = $_POST['endereco'];
    $uf = $_POST['id_uf'];
    $cidade = $_POST['id_cidade'];

  $senha_hash = password_hash($_POST['senha'], PASSWORD_DEFAULT);

  
 $sql = "INSERT INTO usuario (nome, datanascimento, telefone, email, cpf, endereco, senha, id_uf, id_cidade)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssss", $nome, $datanascimento, $telefone, $email, $cpf, $endereco,$senha_hash, $uf, $cidade);

if ($stmt->execute()) {
    echo "<script>
            window.location.href = 'login.html';
          </script>";
} else {
    echo "<p>Erro ao cadastrar: " . $stmt->error . "</p>";
}


 ?>

 </body>
</html>