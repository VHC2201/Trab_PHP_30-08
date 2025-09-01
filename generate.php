<?php
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $dob = $_POST['dob'];
    $age = intval($_POST['age']);
    $email = htmlspecialchars($_POST['email']);
    $celular = htmlspecialchars($_POST['celular']);
    $cidade_nascimento = htmlspecialchars($_POST['cidade_nascimento']);
    $educacao = htmlspecialchars($_POST['educacao']);
    $habilidades = htmlspecialchars($_POST['habilidades']);
    $idiomas = isset($_POST['idioma']) ? $_POST['idioma'] : [];
    $niveis_idioma = isset($_POST['nivel_idioma']) ? $_POST['nivel_idioma'] : [];
    $empresas = isset($_POST['empresa']) ? $_POST['empresa'] : [];
    $atividades = isset($_POST['atividade']) ? $_POST['atividade'] : [];
    $nomes_referencia = isset($_POST['nome_referencia']) ? $_POST['nome_referencia'] : [];
    $telefones_referencia = isset($_POST['telefone_referencia']) ? $_POST['telefone_referencia'] : [];
    $dobDate = new DateTime($dob);
    $today = new DateTime();
    $calculatedAge = $today->diff($dobDate)->y;
    if ($age !== $calculatedAge || $age < 0) {
        $error = "Erro: A idade não corresponde à data de nascimento ou é inválida.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerador de Currículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
<div class="container mt-5" id="resumeContent">
    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error; ?>
        </div>
        <a href="index.php" class="btn btn-secondary no-print">Voltar</a>
    <?php else: ?>
        <h2 class="mb-3 text-center no-print">Gerador de Currículo</h2>
        <h3 class="mb-3"><?php echo $name; ?></h3>
        <p><strong>Data de Nascimento:</strong> <?php echo $dob; ?></p>
        <p><strong>Idade:</strong> <?php echo $age; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>Celular:</strong> <?php echo $celular; ?></p>
        <p><strong>Cidade de Nascimento:</strong> <?php echo $cidade_nascimento; ?></p>
        <p><strong>Nível Acadêmico:</strong> <?php echo $educacao; ?></p>
        <p><strong>Habilidades:</strong> <?php echo $habilidades; ?></p>
        <hr>
        <h4>Idiomas</h4>
        <ul>
            <?php
            if (!empty($idiomas) && !empty($niveis_idioma)) {
                foreach ($idiomas as $idx => $idioma) {
                    $nivel = isset($niveis_idioma[$idx]) ? htmlspecialchars($niveis_idioma[$idx]) : '';
                    echo "<li>" . htmlspecialchars($idioma) . " - <strong>{$nivel}</strong></li>";
                }
            }
            ?>
        </ul>
        <h4>Experiências Profissionais</h4>
        <?php
        if (!empty($empresas) && !empty($atividades)) {
            foreach ($empresas as $idx => $empresa) {
                $atividade = isset($atividades[$idx]) ? htmlspecialchars($atividades[$idx]) : '';
                echo "<div class='mb-2'><strong>Empresa:</strong> " . htmlspecialchars($empresa) . "<br>";
                echo "<strong>Funções/Atividades:</strong> {$atividade}</div>";
            }
        }
        ?>
        <h4>Referências Pessoais</h4>
        <?php
        if (!empty($nomes_referencia) && !empty($telefones_referencia)) {
            foreach ($nomes_referencia as $idx => $nome) {
                $tel = isset($telefones_referencia[$idx]) ? htmlspecialchars($telefones_referencia[$idx]) : '';
                echo "<div class='mb-2'><strong>Nome:</strong> " . htmlspecialchars($nome) . "<br>";
                echo "<strong>Telefone:</strong> {$tel}</div>";
            }
        }
        ?>
        <div class="mb-3 text-center no-print">
            <button class="btn btn-success" onclick="window.print();">Download/Imprimir Currículo</button>
            <a href="index.php" class="btn btn-secondary ms-2">Voltar</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>