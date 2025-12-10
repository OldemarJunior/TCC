<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interface Frota Brasil</title>
<style>
    body { font-family: Arial, sans-serif; }
    .menu-button {
        width: 200px;
        padding: 15px;
        background: #1565c0;
        color: white;
        border: none;
        font-size: 18px;
        cursor: pointer;
        text-align: left;
        outline: none;
        margin-bottom: 5px;
        display: block;
        box-sizing: border-box;
    }
    .menu-button:hover { background: #1976d2; }
    .submenu { display: none; padding-left: 20px; }
    .menu-title { width: 200px; text-align: center; margin-bottom: 10px; }

    /* Modal */
    .modal {
        display: none; 
        position: fixed; 
        z-index: 1; 
        left: 0;
        top: 0;
        width: 100%; 
        height: 100%; 
        overflow: auto; 
        background-color: rgba(0,0,0,0.5);
    }
    .modal-content {
        background-color: #f2f2f2;
        margin: 5% auto; 
        padding: 20px;
        border: 1px solid #888;
        width: 500px;
        border-radius: 8px;
    }
    .modal-content h2 { text-align: center; }
    .modal-content label { display: block; margin-top: 10px; }
    .modal-content input, .modal-content select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
    .modal-content button { margin-top: 15px; width: 100%; padding: 10px; background-color: #1565c0; color: white; border: none; cursor: pointer; font-size: 16px; }
    .modal-content button:hover { background-color: #1976d2; }
    .close { color: #aaa; float: right; font-size: 24px; font-weight: bold; cursor: pointer; }
    .close:hover { color: black; }

    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #888; padding: 8px; text-align: center; }
    th { background-color: #1565c0; color: white; }
    .edit-button { background-color: #FFA500; color: white; padding: 5px 10px; border: none; cursor: pointer; }
    .edit-button:hover { background-color: #FF8C00; }

    /* Conteúdo principal */
    #conteudo-principal { margin-left: 220px; padding: 20px; }
</style>
</head>
<body>
<center><h2>Seja Bem Vindo ao Frota Brasil!!</h2></center>
<center><h1>Aqui sua gestão de frota é eficiente</h1></center>

<div class="sidebar" style="position: fixed; left: 0; top: 0; height: 100%; background: #f5f5f5; padding: 10px;">
    <h1 class='menu-title'>Menu</h1>

    <button class="menu-button" onclick="openCadastroModal()">Cadastrar Veículos</button>
    <button class="menu-button" onclick="loadTrocaOleo()">Troca de óleo</button>
    <button class="menu-button" onclick="toggleMenu('menu-veiculos')">Relatórios</button>
    <div class="submenu" id="menu-veiculos"></div>
    <button class="menu-button" onclick="openListaModal()">Veículos Cadastrados</button>
</div>

<!-- Conteúdo que será carregado via AJAX -->
<div id="conteudo-principal">
    <p>Selecione uma opção do menu para começar.</p>
</div>

<!-- Modal de cadastro -->
<div id="vehicleModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeCadastroModal()">&times;</span>
        <h2>Cadastro de Veículo</h2>
        <label>Placa:</label> <input type="text" id="placa" placeholder="Digite a placa">
        <label>Renavam:</label> <input type="text" id="renavam" placeholder="Digite o Renavam">
        <label>Chassi:</label> <input type="text" id="chassi" placeholder="Digite o Chassi">
        <label>Modelo:</label> <input type="text" id="modelo" placeholder="Digite o modelo">
        <label>Marca:</label> <input type="text" id="marca" placeholder="Digite a marca do veículo">
        <label>Ano:</label> <input type="number" id="ano" placeholder="Digite o ano de fabricação">
        <label>Tipo de Combustível:</label>
        <select id="combustivel">
            <option value="">Selecione</option>
            <option value="Gasolina">Gasolina</option>
            <option value="Álcool">Álcool</option>
            <option value="Diesel">Diesel</option>
            <option value="Flex">Flex</option>
            <option value="Elétrico">Elétrico</option>
        </select>
        <button onclick="cadastrarVeiculo()">Salvar</button>
    </div>
</div>

<!-- Modal de lista de veículos -->
<div id="listaModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeListaModal()">&times;</span>
        <h2>Veículos Cadastrados</h2>
        <table id="veiculosTable">
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Renavam</th>
                    <th>Chassi</th>
                    <th>Modelo</th>
                    <th>Marca</th>
                    <th>Ano</th>
                    <th>Combustível</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script>
    const veiculos = [];
    let editIndex = null;

    function toggleMenu(id) {
        const submenu = document.getElementById(id);
        submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
    }

    function openCadastroModal() { document.getElementById("vehicleModal").style.display = "block"; }
    function closeCadastroModal() { 
        document.getElementById("vehicleModal").style.display = "none"; 
        editIndex = null;
    }

    function openListaModal() {
        const tbody = document.querySelector("#veiculosTable tbody");
        tbody.innerHTML = "";
        veiculos.forEach((v, index) => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${v.placa}</td>
                <td>${v.renavam}</td>
                <td>${v.chassi}</td>
                <td>${v.modelo}</td>
                <td>${v.marca}</td>
                <td>${v.ano}</td>
                <td>${v.combustivel}</td>
                <td><button class="edit-button" onclick="editarVeiculo(${index})">Editar</button></td>
            `;
            tbody.appendChild(tr);
        });
        document.getElementById("listaModal").style.display = "block";
    }
    function closeListaModal() { document.getElementById("listaModal").style.display = "none"; }

    function cadastrarVeiculo() {
        const placa = document.getElementById("placa").value;
        const renavam = document.getElementById("renavam").value;
        const chassi = document.getElementById("chassi").value;
        const modelo = document.getElementById("modelo").value;
        const marca = document.getElementById("marca").value;
        const ano = document.getElementById("ano").value;x
        const combustivel = document.getElementById("combustivel").value;

        if(!placa || !renavam || !chassi || !modelo || !marca || !ano || !combustivel){
            alert("Por favor, preencha todos os campos!");
            return;
        }

        if(editIndex !== null){
            veiculos[editIndex] = {placa, renavam, chassi, modelo, marca, ano, combustivel};
            alert("Veículo atualizado com sucesso!");
        } else {
            veiculos.push({placa, renavam, chassi, modelo, marca, ano, combustivel});
            alert("Veículo cadastrado com sucesso!");
        }

        document.getElementById("placa").value = '';
        document.getElementById("renavam").value = '';
        document.getElementById("chassi").value = '';
        document.getElementById("modelo").value = '';
        document.getElementById("marca").value = '';
        document.getElementById("ano").value = '';
        document.getElementById("combustivel").value = '';

        closeCadastroModal();
        openListaModal();
    }

    function editarVeiculo(index){
        const v = veiculos[index];
        document.getElementById("placa").value = v.placa;
        document.getElementById("renavam").value = v.renavam;
        document.getElementById("chassi").value = v.chassi;
        document.getElementById("modelo").value = v.modelo;
        document.getElementById("marca").value = v.marca;
        document.getElementById("ano").value = v.ano;
        document.getElementById("combustivel").value = v.combustivel;
        editIndex = index;
        closeListaModal();
        openCadastroModal();
    }

    // Função para carregar a Troca de Óleo via AJAX
    function loadTrocaOleo() {
        fetch('/api/trocadeoleo-frotabrasil')
        .then(response => response.json())
        .then(data => {
            document.getElementById('conteudo-principal').innerHTML = data.html;
        })
        .catch(error => {
            console.error('Erro ao carregar a Troca de Óleo:', error);
            alert('Não foi possível carregar a página Troca de Óleo.');
        });
    }
</script>
</body>
</html>
