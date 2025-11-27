<?php
include_once("conexao.php");

$sql = "SELECT * FROM uf ORDER BY nome_uf";
$result = $conn->query($sql);

echo '<option value="">Selecione</option>';

while($row = $result->fetch_assoc()){
    echo '<option value="'.$row['id_uf'].'">'.$row['nome_uf'].' ('.$row['sigla'].')</option>';
}
?>

