<?php
include_once("conexao.php");

$data = $_POST['data'];
$id_profissional = $_POST['id_profissional'];

// Lista de horários disponíveis
$horarios = [
    "08:00", "09:00", "10:00", "11:00",
    "13:00", "14:00", "15:00", "16:00", "17:00"
];

// Buscar horários já agendados
$sql = "SELECT horario FROM agendamentos 
        WHERE id_profissional = ? AND data = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $id_profissional, $data);
$stmt->execute();
$result = $stmt->get_result();

$ocupados = [];
while ($row = $result->fetch_assoc()) {
    $ocupados[] = $row['horario'];
}

// Montar opções
foreach ($horarios as $h) {
    if (!in_array($h . ":00", $ocupados)) {
        echo "<option value='$h'>$h</option>";
    }
}
?>
