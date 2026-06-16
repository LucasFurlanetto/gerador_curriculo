<?php
// Recebe os dados do formulário com PHP
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$whatsapp = $_POST['whatsapp'] ?? '';
$idade = $_POST['idade'] ?? '';
$objetivo = $_POST['objetivo'] ?? '';
$escolaridade = $_POST['escolaridade'] ?? '';
$empresas = $_POST['empresa'] ?? [];
$cargos = $_POST['cargo'] ?? [];
$periodos = $_POST['periodo'] ?? [];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currículo de <?php echo htmlspecialchars($nome); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Oculta os botões na hora da impressão */
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 p-8 font-sans">

    <div class="max-w-4xl mx-auto bg-white p-10 rounded shadow-lg border-t-8 border-gray-800">
        
        <header class="border-b-2 border-gray-200 pb-6 mb-6">
            <h1 class="text-4xl font-bold uppercase tracking-wider text-gray-900"><?php echo htmlspecialchars($nome); ?></h1>
            <p class="text-lg text-gray-600 mt-2"><?php echo htmlspecialchars($email); ?> &bull; <?php echo htmlspecialchars($idade); ?> anos</p>
            <p class="text-lg text-gray-600 mt-2"><?php echo htmlspecialchars($escolaridade); ?> &bull; Escolaridade</p>
            <p class="text-lg text-gray-600 mt-2"><?php echo htmlspecialchars($whatsapp); ?> &bull; whatsapp</p>
        </header>
        <header class="border-b-2 border-gray-200 pb-6 mb-6">
            <h2 class="text-2xl font-semibold mb-4 text-gray-800 border-l-4 border-gray-800 pl-3">Objetivo</h2>
            <p class="text-lg text-gray-600 mt-2"><?php echo htmlspecialchars($objetivo); ?></p>
        
        </header>
        <section>
            <h2 class="text-2xl font-semibold mb-4 text-gray-800 border-l-4 border-gray-800 pl-3">Experiências Profissionais</h2>
            
            <div class="space-y-6 mt-4">
                <?php
                // Loop PHP para formatar e exibir as experiências cadastradas
                if (!empty($empresas)) {
                    for ($i = 0; $i < count($empresas); $i++) {
                        $empresaAtual = htmlspecialchars($empresas[$i]);
                        $cargoAtual = htmlspecialchars($cargos[$i]);
                        $periodoAtual = htmlspecialchars($periodos[$i]);
                        
                        echo "<div class='mb-4'>";
                        echo "<h3 class='text-xl font-bold text-gray-800'>{$cargoAtual}</h3>";
                        echo "<p class='text-md text-gray-600 font-semibold'>{$empresaAtual} | <span class='text-gray-500 italic'>{$periodoAtual}</span></p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>Nenhuma experiência informada.</p>";
                }
                ?>
            </div>
        </section>

    </div>

    <div class="max-w-4xl mx-auto mt-6 text-center no-print">
        <button onclick="window.print();" class="bg-green-600 text-white font-bold px-6 py-3 rounded shadow hover:bg-green-700 transition mr-2">
            Imprimir / Baixar PDF
        </button>
        <a href="index.php" class="bg-gray-500 text-white font-bold px-6 py-3 rounded shadow hover:bg-gray-600 transition inline-block">
            Voltar
        </a>
    </div>

</body>
</html>