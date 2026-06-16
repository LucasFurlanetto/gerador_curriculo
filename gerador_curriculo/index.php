<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Currículos - Formulário</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 p-8 font-sans">

    <div class="max-w-3xl mx-auto bg-white p-8 rounded shadow">
        <h1 class="text-3xl font-bold mb-6 border-b pb-2">Crie seu Currículo</h1>
        
        <form action="gerar.php" method="POST">
            
            <h2 class="text-xl font-semibold mb-4">Dados Pessoais</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block mb-1">Nome Completo</label>
                    <input type="text" name="nome" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="block mb-1">E-mail</label>
                    <input type="email" name="email" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="block mb-1">Whatsapp</label>
                    <input type="tel" name="whatsapp" placeholder="(11) 98765-4321" class="w-full border p-2 rounded" required pattern="\(?[1-9]{2}\)?\s?[0-9]{4,5}-?[0-9]{4}">
                </div>
                <div>
                    <label class="block mb-1">Data de Nascimento</label>
                    <input type="date" id="data_nascimento" name="data_nascimento" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="block mb-1">Idade (Calculada automaticamente)</label>
                    <input type="number" id="idade" name="idade" class="w-full border p-2 rounded bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block mb-1">Escolaridade</label>
                    <input type="text" id="escolaridade" name="escolaridade" class="w-full border p-2 rounded" required>
                </div>
            </div>
            <h2 class="text-xl font-semibold mb-4">Objetivo</h2>
            <div id="objetivo" class="mb-4"> 
                <input type="text" name="objetivo" placeholder="Seu objetivo" class="w-full border p-2 rounded mb-2" required>
            </div>
            <h2 class="text-xl font-semibold mb-4">Experiências Profissionais</h2>
            <div id="experiencias-container" class="mb-4">
                <div class="border border-gray-300 p-4 mb-3 rounded bg-gray-50">
                    <input type="text" name="empresa[]" placeholder="Nome da Empresa" class="w-full border p-2 rounded mb-2" required>
                    <input type="text" name="cargo[]" placeholder="Cargo Ocupado" class="w-full border p-2 rounded mb-2" required>
                    <input type="text" name="periodo[]" placeholder="Período (Ex: 2020 - 2023)" class="w-full border p-2 rounded" required>
                </div>
            </div>
            
            <button type="button" id="btn-add-exp" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 mb-8 transition">
                + Adicionar Experiência
            </button>

            <div class="border-t pt-6">
                <button type="submit" class="w-full bg-blue-600 text-white font-bold px-4 py-3 rounded hover:bg-blue-700 transition">
                    Gerar Currículo
                </button>
            </div>
        </form>
    </div>

    <script>
        // JS para cálculo de idade automático
        document.getElementById('data_nascimento').addEventListener('change', function() {
            const dataNasc = new Date(this.value);
            const hoje = new Date();
            let idade = hoje.getFullYear() - dataNasc.getFullYear();
            const mes = hoje.getMonth() - dataNasc.getMonth();
            
            if (mes < 0 || (mes === 0 && hoje.getDate() < dataNasc.getDate())) {
                idade--;
            }
            document.getElementById('idade').value = idade;
        });

        // JS para incluir campos dinamicamente
        document.getElementById('btn-add-exp').addEventListener('click', function() {
            const container = document.getElementById('experiencias-container');
            const novaExp = document.createElement('div');
            novaExp.className = 'border border-gray-300 p-4 mb-3 rounded bg-gray-50';
            novaExp.innerHTML = `
                <input type="text" name="empresa[]" placeholder="Nome da Empresa" class="w-full border p-2 rounded mb-2" required>
                <input type="text" name="cargo[]" placeholder="Cargo Ocupado" class="w-full border p-2 rounded mb-2" required>
                <input type="text" name="periodo[]" placeholder="Período (Ex: 2020 - 2023)" class="w-full border p-2 rounded" required>
            `;
            container.appendChild(novaExp);
        });
    </script>
</body>
</html>