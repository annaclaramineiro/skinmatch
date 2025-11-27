<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['id_profissional'])) {
    header("Location: loginprofissional.html");
    exit;
}

$id_profissional = $_SESSION['id_profissional']; $nome = $_SESSION['nome_profissional'];

// BUSCAR DADOS DO PROFISSIONAL
$sqlProf = "SELECT nome, foto FROM profissional WHERE id_profissional = ?";
$stmtProf = $conn->prepare($sqlProf);
$stmtProf->bind_param("i", $id_profissional);
$stmtProf->execute();
$profissional = $stmtProf->get_result()->fetch_assoc();
$sql = "SELECT a.id_agendamento, u.nome AS cliente, u.telefone, a.data, a.horario FROM agendamentos a INNER JOIN usuario u ON a.id_usuario = u.id_usuario WHERE a.id_profissional = ? ORDER BY a.data, a.horario"; $stmt = $conn->prepare($sql); $stmt->bind_param("i", $id_profissional); $stmt->execute(); $agendamentos = $stmt->get_result();

// DEFINIR FOTO
$foto = (!empty($profissional['foto']))
        ? "uploads/profissionais/" . $profissional['foto']
        : "uploads/profissionais/default.jpg";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel do Profissional</title>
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

    header h2 {
        margin: 0;
        color: #71472d;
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

        a {
            color: #71472d;
            text-decoration: none;
            align-items: center;
            font-size: 0.8em;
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

    .logout {
        background: #71472d;
        color: #fff;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        transition: .3s;
    }

    .logout:hover {
        background: #91714f;
    }

    main {
        padding: 120px 30px;
    }

    .boas-vindas {
        font-size: 1.6em;
        margin-bottom: 20px;
        color: #5c3a28;
    }

    .cards {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .card {
        background: #fff;
        padding: 20px;
        width: 260px;
        border-radius: 15px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        text-align: center;
    }

    .card i {
        font-size: 35px;
        color: #71472d;
        margin-bottom: 10px;
    }

    .card h3 {
        margin-bottom: 5px;
    }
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

        a {
            color: #71472d;
            text-decoration: none;
            align-items: center;
            font-size: 0.8em;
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

    .tabela {
        margin-top: 40px;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th {
        background: #71472d;
        color: #fff;
        padding: 12px;
    }

    table td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    table tr:hover {
        background-color: #f7ece4;
    }
    .avatar-box {
    width: 70px;
    height: 70px;
    margin-left: 20px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #71472d;
    box-shadow: 0px 4px 8px rgba(0,0,0,0.15);
}

.avatar {
    width: 100%;
    height: 100%;
    object-fit: cover;
}


</style>
</head>
<body>

<header>
    <div class="top-bar"></div>

    <div class="header-content">
      <img src="logo.png" alt="Logo SkinMatch" class="logo">

      <div class="menu-toggle" onclick="toggleMenu()">☰</div>
      <nav class="menu">
 
    <a href="editar_profissional.php" class="btn">Editar Perfil</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> sair</a>
        
        <div class="avatar-box">
    <img src="<?= $foto ?>" alt="Foto do profissional" class="avatar">
</div>
     </nav>

    </div>
</header>

<main>
    <p class="boas-vindas">Olá, <b><?= htmlspecialchars($nome) ?></b> 👋</p>

    <div class="cards">
        <div class="card">
            <i class="fa-solid fa-calendar"></i>
            <h3>Próximos atendimentos</h3>
            <p><?= $agendamentos->num_rows ?> agendamentos</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-user"></i>
            <h3>Clientes atendidos</h3>
            <p>em breve…</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-star"></i>
            <h3>Avaliações</h3>
            <p>em breve…</p>
        </div>
    </div>

    <div class="tabela">
        <h2>Agendamentos</h2>

        <?php if ($agendamentos->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Cliente</th>
                    <th>Telefone</th>
                    <th>Data</th>
                    <th>Horário</th>
                </tr>

                <?php while ($a = $agendamentos->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($a['cliente']) ?></td>
                    <td><?= htmlspecialchars($a['telefone']) ?></td>
                    <td><?= date('d/m/Y', strtotime($a['data'])) ?></td>
                    <td><?= htmlspecialchars($a['horario']) ?></td>
                </tr>
                <?php endwhile; ?>

            </table>
        <?php else: ?>
            <p style="padding: 20px; text-align: center;">Nenhum agendamento encontrado.</p>
        <?php endif; ?>
    </div>

</main>

</body>
</html>
