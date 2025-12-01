<?php
session_start();
include_once("conexao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    // Verifica campos vazios
    if (empty($email) || empty($senha)) {
        $_SESSION['erro_login'] = "Preencha todos os campos.";
        header("Location: login_profissional.php");
        exit;
    }

    // Buscar profissional pelo email
    $sql = "SELECT id_profissional, nome, senha FROM profissional WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Verifica se encontrou o profissional
    if ($result->num_rows === 1) {
        $profissional = $result->fetch_assoc();

        // Verifica senha usando password_hash
        if (password_verify($senha, $profissional['senha'])) {

            // Criar sessão do profissional
            $_SESSION['id_profissional'] = $profissional['id_profissional'];
            $_SESSION['nome_profissional'] = $profissional['nome'];

            header("Location: painel_profissional.php");
            exit;

      } else {
            echo "<script>alert('❌ Senha incorreta!'); window.history.back();</script>";
        }

    } else {
        echo "<script>alert('❌ Usuário não encontrado!'); window.history.back();</script>";
    }
}


?>
