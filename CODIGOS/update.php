<?php
// 1. Conexão com o banco de dados
$conexao = mysqli_connect("localhost", "root", "Home@spSENAI2025!", "kastallia");

if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}

// Criar variáveis vazias para os campos do formulário
$id = $nome = $email = "";
$usuario_encontrado = false;

// ETAPA 1: Buscar o usuário pelo e-mail para validar quem terá a senha alterada
if (isset($_GET['EmailBusca']) && !empty($_GET['EmailBusca'])) {
    $busca = $_GET['EmailBusca'];
    
    // Prepared Statement para buscar o usuário com segurança
    $stmt = mysqli_prepare($conexao, "SELECT id, nome, email FROM cadastro WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $busca);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($linha = mysqli_fetch_assoc($resultado)) {
        $id = $linha['id'];
        $nome = $linha['nome'];
        $email = $linha['email'];
        $usuario_encontrado = true;
    } else {
        echo "<script>alert('Usuário não encontrado!');</script>";
    }
}

// ETAPA 2: Processar a atualização da SENHA (UPDATE)
if (isset($_POST['btn_atualizar_senha'])) {
    $id_update = $_POST['id'];
    $nova_senha = $_POST['nova_senha'];

    // Criptografa a nova senha por segurança antes de salvar no banco
    $senha_criptografada = password_hash($nova_senha, PASSWORD_DEFAULT);

    // Query de UPDATE focada na senha (ajuste o nome da coluna se for diferente de 'senha')
    $stmt_update = mysqli_prepare($conexao, "UPDATE cadastro SET senha = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt_update, "si", $senha_criptografada, $id_update);
    
    if (mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('Senha atualizada com sucesso!'); window.location.href=window.location.pathname;</script>";
    } else {
        echo "<script>alert('Erro ao atualizar a senha!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Senha - Kastallia</title>
</head>
<body>
    <img src="kastallia.webp" alt="Imagem" class="imagem">
    <h1>Atualizar Senha Kastallia</h1>
    
    <!-- FORMULÁRIO 1: Busca o usuário pelo Email (Método GET) -->
    <form method="GET" action="" class="formulario-busca">
        <label for="EmailBusca">Digite o Email do usuário:</label>
        <input type="email" id="EmailBusca" name="EmailBusca" required>
        <input type="submit" value="Buscar">
    </form>

    <br><hr><br>

    <!-- FORMULÁRIO 2: Só aparece se o e-mail digitado acima existir no banco -->
    <?php if ($usuario_encontrado): ?>
        <h3>Alterar Senha de: <strong><?php echo $nome; ?></strong> (<?php echo $email; ?>)</h3>
        
        <form method="POST" action="" class="formulario-atualizacao">
            <!-- Campo oculto com o ID -->
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <label for="nova_senha">Nova Senha:</label>
            <input type="password" id="nova_senha" name="nova_senha" placeholder="Digite a nova senha" required><br><br>

            <input type="submit" name="btn_atualizar_senha" value="Confirmar Nova Senha">
        </form>
    <?php endif; ?>
<style>
.imagem {
    display: block;
    margin-left: auto;
    margin-right: auto;
    width: 200px; /* Ajuste o tamanho conforme necessário */
}
h1{
    text-align: center;
    color: #333;
}
.formulario-busca {
    text-align: center;
    margin-top: 20px;
}
.formulario-atualizacao {
    text-align: center;
    margin-top: 20px;
}
h3 {
    text-align: center;
    color: #000000ff;
}
label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}
input {
    padding: 8px;
    width: 250px;
    margin-bottom: 10px;
}
input:hover {
    background-color: #ddd;
}
button {
    padding: 10px 20px;
    background-color: #ff69b4;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background-color: #f7c6e8ff;
}  


</style>
</body>
</html>

