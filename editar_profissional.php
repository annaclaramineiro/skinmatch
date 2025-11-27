<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['id_profissional'])) {
    header("Location: loginprofissional.html");
    exit;
}

$id = $_SESSION['id_profissional'];

$sql = "SELECT * FROM profissional WHERE id_profissional = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$prof = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Editar Perfil - Profissional</title>

<!-- ADICIONE O JQUERY -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
body {
    background: #f4eee9;
    font-family: Poppins, sans-serif;
    padding: 30px;
}

.form-box {
    max-width: 500px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

h2 {
    color: #71472d;
    text-align: center;
    margin-bottom: 20px;
}

label {
    font-weight: bold;
    margin-top: 12px;
    display: block;
}

input, select {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 8px;
}

button {
    margin-top: 20px;
    width: 100%;
    padding: 12px;
    background: #71472d;
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
}

button:hover {
    background: #8d6a46;
}

.profile-pic {
    text-align: center;
    margin-bottom: 20px;
}

.profile-pic img {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 50%;
    border: 4px solid #71472d;
}
</style>

</head>
<body>

<div class="form-box">

<h2>Editar Perfil</h2>

<div class="profile-pic">
    <img src="uploads/profissionais/<?= $prof['foto'] ?: 'default.jpg' ?>" alt="Foto de Perfil">
</div>

<form method="POST" action="salvar_edicao_profissional.php" enctype="multipart/form-data">

    <label>Foto de Perfil</label>
    <input type="file" name="foto">

    <label>Nome</label>
    <input type="text" name="nome" value="<?= $prof['nome'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= $prof['email'] ?>" required>

    <label>Telefone</label>
    <input type="text" name="telefone" value="<?= $prof['telefone'] ?>" required>

    <label>Especialidade</label>
    <select name="especialidade">
        <option <?= ($prof['especialidade']=="Dermatologista"?"selected":"") ?>>Dermatologista</option>
        <option <?= ($prof['especialidade']=="Esteticista"?"selected":"") ?>>Esteticista</option>
        <option <?= ($prof['especialidade']=="Cosmetólogo"?"selected":"") ?>>Cosmetólogo</option>
        <option <?= ($prof['especialidade']=="Outro"?"selected":"") ?>>Outro</option>
    </select>

    <label>Estado (UF)</label>
    <select name="id_uf" id="uf" required>
        <option value="">Carregando...</option>
    </select>

    <label>Cidade</label>
    <select name="id_cidade" id="cidade" required>
        <option value="">Selecione um estado</option>
    </select>

    <label>Alterar Senha (opcional)</label>
    <input type="password" name="senha">

    <button type="submit">Salvar Alterações</button>
</form>

</div>

<script>
// Carregar UFs
$(document).ready(function(){

    $.get("carregar_ufs.php", function(data){
        $("#uf").html(data);

        // Selecionar UF atual
        $("#uf").val("<?= $prof['id_uf'] ?>");

        // Depois de carregar UF, carrega cidades
        carregarCidades("<?= $prof['id_uf'] ?>");
    });

});

// Função para carregar cidades do estado selecionado
function carregarCidades(id_uf){
    $.get("carregar_cidade.php?id_uf=" + id_uf, function(data){
        $("#cidade").html(data);

        // Selecionar cidade atual do profissional
        $("#cidade").val("<?= $prof['id_cidade'] ?>");
    });
}

// Quando escolher UF
$("#uf").change(function(){
    let id_uf = $(this).val();
    carregarCidades(id_uf);
});
</script>

</body>
</html>
