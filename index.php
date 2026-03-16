
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    

</head>
<body>
    <div class="container">
        <div class="left">
<div id="caixa">
    <div id="img">
        <img id="cac" src="assets/img/—Pngtree—cactus_5990771.png" alt="#">
        <h1 id="txt">XODÓ</h1>
        <img id="cac2" src="assets/img/—Pngtree—cactus_5990771.png" alt="#">
        
    </div>
    <div class="caixa-brancax">
        <h1 id="n">Não leve a vida assim tão só, arranje um</h1>
        <h1 id="n">xodó</h1>
    </div>
    </div>
        </div>
        <div class="divider"></div>
        <div class="right">
            <div class="enter">
        <h1>Entrar</h1>
        </div>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <div class="caixa-branca">
            
                <input class="input1" type="email" placeholder="Insira seu email" name="email"><br>
            </div>
            
            <div class="caixa-branca2">
                <input class="input2"  type="senha" placeholder= "senha" name="senha">
                

            </div>
            <a href="pagina_inicial.php"><button id= "bo" class="meu-botao">Entrar</button></a>

            <p id="cadastro">É novo?</p> <a id= "castro2" href="cadastro_pessoa.php"> Crie uma conta!</a>
            </form>
        </div>
    </div>
</body>
</html>

<?php
// Conectando ao banco de dados
$host = "localhost"; // Host do banco de dados
$usuario_bd = "root"; // Usuário do banco de dados
$senha_bd = ""; // Senha do banco de dados
$banco_dados = "cadastro_ong"; // Nome do banco de dados

$conn = new mysqli($host, $usuario_bd, $senha_bd, $banco_dados);

// Verificando a conexão
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Verificando se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pegar os dados do formulário
    $nome_ong = $_POST["nome_ong"];
    $nome_responsavel = $_POST["nome_responsavel"];
    $email = $_POST["email"];
    $cnpj = $_POST["cnpj"];
    $senha = $_POST["senha"];
    $celular = $_POST["celular"];

    // Consultando o banco de dados
    $sql = "SELECT id FROM usuarios WHERE email='$email' AND senha='$senha'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        // Iniciar sessão
        session_start();
        $_SESSION['email'] = $email;
        $_SESSION['senha'] = $senha;

      // Redirecionar para a página inicial       
        header("Location: pagina_inicial.php");
    } else {
        echo "Nome de usuário ou senha incorretos.";
    }
}

$conn->close();
?>

<?php

// Conectando ao banco de dados
$host = "localhost"; // Host do banco de dados
$usuario_bd = "root"; // Usuário do banco de dados
$senha_bd = ""; // Senha do banco de dados
$banco_dados = "cadastro_pessoa"; // Nome do banco de dados

$conn = new mysqli($host, $usuario_bd, $senha_bd, $banco_dados);

// Verificando a conexão
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Verificando se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Consultando o banco de dados
    $sql = "SELECT id FROM usuarios WHERE email='$email' AND senha='$senha'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        // Iniciar sessão
        session_start();
        $_SESSION['email'] = $email;
        $_SESSION['senha'] = $senha;

      // Redirecionar para a página inicial       
        header("Location: pagina_inicial.php");
    } else {
        echo "Nome de usuário ou senha incorretos.";
    }
}

$conn->close();
?> 
