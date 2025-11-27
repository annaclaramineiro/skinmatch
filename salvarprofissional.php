<?php
session_start();
include_once("conexao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Receber e limpar os dados
    $nome = trim($_POST['nome']);
    $cnpj = preg_replace('/[^0-9]/', '', $_POST['cnpj']);
    $endereco = trim($_POST['endereco']);
    $cidade = trim($_POST['id_cidade']);
    $uf = trim($_POST['id_uf']);
    $email = trim($_POST['email']);
    $especialidade = trim($_POST['especialidade']);
    $telefone = trim($_POST['telefone']);
    $senha_hash = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // Validação
    if (empty($nome) || empty($cnpj) || empty($email) || 
        empty($telefone) || empty($especialidade) ||
        empty($cidade) || empty($uf)) {

        die("Todos os campos obrigatórios devem ser preenchidos.");
    }

    if (strlen($cnpj) != 14) {
        die("CNPJ inválido. Deve conter 14 números.");
    }

    // 💡 Agora sim: colunas EXATAS da tabela profissional
    $sql = "INSERT INTO profissional 
    (nome, cnpj, email, senha, especialidade, telefone, endereco, id_uf, id_cidade) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssss",
        $nome,
        $cnpj,
        $email,
        $senha_hash,
        $especialidade,
        $telefone,
        $endereco,
        $uf,
        $cidade
    );
}
if ($stmt->execute()) {
    echo "<script>
            window.location.href = 'loginprofissional.html';
          </script>";
} else {
    echo "<p>Erro ao cadastrar: " . $stmt->error . "</p>";
}
?>