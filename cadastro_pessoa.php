
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="assets/css/cadastrop.css">

</head>
<body>
    <div class="container">

        <div class="left">  
        </div>

        <div class="divider"></div>

        <div class="right">
            <div class="enter">

        <h1>Crie sua conta</h1>

        </div>

        <div id="mamae">
            <div id="caixa-branca">
            <img id='gogi'src="assets/img/google.png" alt="">
            <p>Crie com o google</p> 
        </div>
            
        <div id="caixa-branca2">
        <img id="gogi" src="assets/img/face.png" alt="">
        <p>Crie com o facebook</p>
        </div>
            
        </div>

        <div class="line"><p id="ou">ou</p></div>
        <div class="line2"></div>

    <div id="cadastro">
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <input class="input-cadastro" type="text" placeholder="Nome de usuario" required name="nome_usuario"><br>
    <input class="input-cadastro" type="text"  placeholder="Nome completo" required name="nome_completo"><br>
    <input class="input-cadastro" type="email" placeholder="Email" required name="email"><br>
    <input class="input-cadastro" type="password" placeholder="Senha" required name="senha">
    </div>
    <button  id= "bo" class="meu-botao" >Cadastrar-se</button></form>

        
        </div>

    </div>
</body>
</html>

<?php
// Conexão com o banco de dados
$host = "localhost"; // Host do banco de dados
$usuario_bd = "root"; // Usuário do banco de dados
$senha_bd = ""; // Senha do banco de dados
$banco_dados = "cadastro_pessoa"; // Nome do banco de dados

// Conectar ao banco de dados
$conexao = new mysqli($host, $usuario_bd, $senha_bd, $banco_dados);

// Verificar a conexão
if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

// Verificar se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pegar os dados do formulário
    $nome_usuario = $_POST["nome_usuario"];
    $nome_completo = $_POST["nome_completo"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    
    // Preparar e executar a consulta SQL para inserir os dados
    $sql = $conexao->prepare("INSERT INTO usuarios (nome_usuario, nome_completo, email, senha) VALUES (?, ?, ?, ?)");
    $sql->bind_param("ssss", $nome_usuario, $nome_completo, $email, $senha);
    
    if ($sql->execute()) {
        echo "Usuário registrado com sucesso!";
    } else {
        echo "Erro ao registrar o usuário: " . $conexao->error;
    }
    
    // Fechar a conexão
    $conexao->close();
}
?>