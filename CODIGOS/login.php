<?php
// 1. Conexão com o banco de dados
$conexao = mysqli_connect("localhost", "root", "Home@spSENAI2025!", "kastallia");

if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}

// Criar variáveis vazias para os campos do formulário
$id = $nome = $email = "";
$usuario_encontrado = false;

// ETAPA 1: Buscar o usuário pelo e-mail enviado no formulário de busca
if (isset($_GET['EmailBusca']) && !empty($_GET['EmailBusca'])) {
    $busca = $_GET['EmailBusca'];
    
    // Proteção contra SQL Injection usando Prepared Statement
    $stmt = mysqli_prepare($conexao, "SELECT id, nome, email FROM cadastro WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $busca);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    // Se achou o usuário, preenche as variáveis com fetch_assoc
    if ($linha = mysqli_fetch_assoc($resultado)) {
        $id = $linha['id'];
        $nome = $linha['nome'];
        $email = $linha['email'];
        $usuario_encontrado = true;
    } else {
        echo "<script>alert('Usuário não encontrado!');</script>";
    }
}

// ETAPA 2: Processar a atualização (UPDATE) quando clicar em 'Salvar'
if (isset($_POST['btn_atualizar'])) {
    $id_update = $_POST['id'];
    $nome_update = $_POST['nome'];
    $email_update = $_POST['email'];

    // Query de UPDATE segura
    $stmt_update = mysqli_prepare($conexao, "UPDATE cadastro SET nome = ?, email = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt_update, "ssi", $nome_update, $email_update, $id_update);
    
    if (mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('Dados atualizados com sucesso!'); window.location.href=window.location.pathname;</script>";
    } else {
        echo "<script>alert('Erro ao atualizar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Kastallia</title>
</head>
<body>
    <img src="kastallia.webp" alt="Imagem" class="imagem">
    <h1>Update Kastallia</h1>
    
    <!-- FORMULÁRIO 1: Busca o usuário (Método GET) -->
    <form method="GET" action="">
        <label for="EmailBusca">Buscar por Email:</label>
        <input type="email" id="EmailBusca" name="EmailBusca" required>
        <input type="submit" value="Buscar">
    </form>

    <br><hr><br>

    <!-- FORMULÁRIO 2: Só aparece ou habilita se um usuário for encontrado para edição -->
    <?php if ($usuario_encontrado): ?>
        <h3>Editar Dados do Usuário</h3>
        <form method="POST" action="">
            <!-- Campo oculto para guardar o ID do usuário que será atualizado -->
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?php echo $nome; ?>" required><br><br>

            <label for="email">Novo Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>" required><br><br>

            <input type="submit" name="btn_atualizar" value="Salvar Alterações">
        </form>
    <?php endif; ?>
</body>
</html>
