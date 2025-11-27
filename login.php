<?php
session_start();
include_once("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Busca o usuário pelo e-mail
    $sql = "SELECT * FROM usuario WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    // Verifica se encontrou o usuário
    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Verifica a senha HASH
        if (password_verify($senha, $usuario["senha"])) {

            // Salva dados na sessão
            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nome"] = $usuario["nome"];
            $_SESSION["email"] = $usuario["email"];

            header("Location: perfil.php");
            exit;

        } else {
            echo "<script>alert('❌ Senha incorreta!'); window.history.back();</script>";
        }

    } else {
        echo "<script>alert('❌ Usuário não encontrado!'); window.history.back();</script>";
    }
}
?>
