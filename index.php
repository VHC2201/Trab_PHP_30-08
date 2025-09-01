<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerador de Currículo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Gerador de Currículo</h2>
    <form id="resumeForm" action="generate.php" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Nome Completo</label>
            <input type="text" class="form-control" name="name" id="name" required placeholder="Digite seu nome completo">
        </div>
        <div class="mb-3">
            <label for="dob" class="form-label">Data de Nascimento</label>
            <input type="date" class="form-control" name="dob" id="dob" required>
        </div>
        <div class="mb-3">
            <label for="age" class="form-label">Idade</label>
            <input type="number" class="form-control" name="age" id="age" readonly min="0" value="0" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email" required placeholder="Digite seu email">
        </div>
        <div class="mb-3">
            <label for="celular" class="form-label">Número de Celular</label>
            <input type="text" class="form-control" name="celular" id="celular" required placeholder="Digite seu telefone contendo o DDD">
        </div>
        <div class="mb-3">
            <label for="cidade_nascimento" class="form-label">Cidade e Estado de Nascimento</label>
            <input type="text" class="form-control" name="cidade_nascimento" id="cidade_nascimento" required placeholder="Digite a cidade e estado de nascimento">
        </div>
        <div class="mb-3">
            <label for="educacao" class="form-label">Nível Acadêmico</label>
            <select name="educacao" id="educacao" class="form-select" required>
                <option value="">Selecione o nível</option>
                <option value="Fundamental Completo">Fundamental Completo</option>
                <option value="Fundamental Incompleto">Fundamental Incompleto</option>
                <option value="Médio Completo">Médio Completo</option>
                <option value="Médio Incompleto">Médio Incompleto</option>
                <option value="Técnico Completo">Técnico Completo</option>
                <option value="Técnico Incompleto">Técnico Incompleto</option>
                <option value="Superior Completo">Superior Completo</option>
                <option value="Superior Incompleto">Superior Incompleto</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="habilidades" class="form-label">Habilidades</label>
            <input type="text" class="form-control" name="habilidades" id="habilidades" required placeholder="Digite suas habilidades">
        </div>
        <div class="mb-3">
            <label class="form-label">Idiomas</label>
            <div id="idiomasFields">
                <div class="input-group mb-2">
                    <input type="text" name="idioma[]" class="form-control" placeholder="Idioma" required>
                    <select name="nivel_idioma[]" class="form-select ms-2" required>
                        <option value="">Selecione o nível</option>
                        <option value="Básico">Básico</option>
                        <option value="Intermediário">Intermediário</option>
                        <option value="Avançado">Avançado</option>
                        <option value="Fluente">Fluente</option>
                    </select>
                    <button type="button" class="btn btn-outline-secondary add-idioma ms-2">+</button>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Experiências Profissionais</label>
            <div id="experienceFields">
                <div class="mb-2 border p-2 rounded">
                    <div class="input-group mb-2">
                        <input type="text" name="empresa[]" class="form-control" placeholder="Nome da empresa" required>
                    </div>
                    <div class="input-group mb-2">
                        <input type="text" name="atividade[]" class="form-control" placeholder="Funções/Atividades realizadas" required>
                        <button type="button" class="btn btn-outline-secondary add-experience ms-2">+</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Referências Pessoais</label>
            <div id="referenceFields">
                <div class="mb-2 border p-2 rounded">
                    <div class="input-group mb-2">
                        <input type="text" name="nome_referencia[]" class="form-control" placeholder="Nome da referência" required>
                    </div>
                    <div class="input-group mb-2">
                        <input type="text" name="telefone_referencia[]" class="form-control" placeholder="Telefone da referência" required>
                        <button type="button" class="btn btn-outline-secondary add-reference ms-2">+</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3 text-center">
            <button type="submit" class="btn btn-primary">Gerar Currículo</button>
        </div>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>