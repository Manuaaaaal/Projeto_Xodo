<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/cadastroo.css">
</head>
<body>
    <section id='main'>
<section id='sessao1'>

<h3 id='cadastro'>Cadastre-se Aqui</h3>
<form id="form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
<label class="label-nome">Ong: *</label>
<input class="input-cadastro" type="text" placeholder="Digite o nome da sua ONG" required name="nome_ong"><br>

<label class="label-nome">Nome do responsável: *</label>
<input class="input-cadastro" type="text" placeholder="Digite o reponsável pela ONG" required name="nome_responsavel"><br>

<label class="label-nome">Email: *</label>
<input class="input-cadastro" type="email" placeholder="Digite o email da sua ONG" required name="email"><br>

<label class="label-nome">CNPJ: *</label>
<input class="input-cadastro" type="number" placeholder="Digite o CNPJ da sua ONG" required name="cnpj">

<label class="label-nome">Senha: *</label>
<input class="input-cadastro" type="password" placeholder="Digite a senha da sua ONG" required name="senha">

<label class="label-nome">Celular: *</label>
<input class="input-cadastro" type="number" placeholder="Digite o número da ONG" required name="celular">


<button>Enviar</button></form>
<div id="div12">
<img src="assets/img/gato-preto.png" alt="#">
</div>




</section>
</section>
</body>
</html>

<?php
// Conexão com o banco de dados
$host = "localhost"; // Host do banco de dados
$usuario_bd = "root"; // Usuário do banco de dados
$senha_bd = ""; // Senha do banco de dados
$banco_dados = "cadastro_ong"; // Nome do banco de dados

// Conectar ao banco de dados
$conexao = new mysqli($host, $usuario_bd, $senha_bd, $banco_dados);

// Verificar a conexão
if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

// Verificar se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pegar os dados do formulário
    $nome_ong = $_POST["nome_ong"];
    $nome_responsavel = $_POST["nome_responsavel"];
    $email = $_POST["email"];
    $cnpj = $_POST["cnpj"];
    $senha = $_POST["senha"];
    $celular = $_POST["celular"];
    
    // Preparar e executar a consulta SQL para inserir os dados
    $sql = $conexao->prepare("INSERT INTO usuarios (nome_ong, nome_responsavel, email, cnpj, senha, celular) VALUES (?, ?, ?, ?, ?, ?)");
    
    // Verificar se a consulta foi preparada corretamente
    if ($sql === false) {
        die("Erro na preparação da consulta: " . $conexao->error);
    }

    $sql->bind_param("ssssss", $nome_ong, $nome_responsavel, $email, $cnpj, $senha, $celular);
    
    if ($sql->execute()) {
        header("Location: index.php");
        echo "Usuário registrado com sucesso!";
    } else {
        echo "Erro ao registrar o usuário: " . $sql->error;
    }
    
    // Fechar a consulta e a conexão
    $sql->close();
    $conexao->close();
}
?>
