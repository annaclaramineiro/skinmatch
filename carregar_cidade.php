<?php
include_once("conexao.php");

$id_uf = $_GET['id_uf'];

$sql = "SELECT * FROM cidade WHERE id_uf = ? ORDER BY nome_cidade";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_uf);
$stmt->execute();
$result = $stmt->get_result();

echo '<option value="">Selecione</option>';

while ($row = $result->fetch_assoc()) {
    echo '<option value="'.$row['id_cidade'].'">'.$row['nome_cidade'].'</option>';
}
?>
