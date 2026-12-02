<?php
$conexao = new mysqli("localhost", "root", "Home@spSENAI2025!", "kastallia");
   if ($conexao->connect_error) {
       die("Falha na conexão: " . $conexao->connect_error);
   }
$nome = $_POST['nome'];
    $email = $_POST['Email'];
    $senha = $_POST['Senha'];
    $cpf = $_POST['CPF'];
    $endereco = $_POST['Endereco'];
    $telefone = $_POST['Telefone'];

    $senha = password_hash($senha, PASSWORD_DEFAULT); // Criptografa a senha

    $sql = "INSERT INTO cadastro (nome, email, senha, cpf, endereco, telefone )
     VALUES ('$nome', '$email', '$senha', '$cpf', '$endereco', '$telefone')";

if ($conexao->query($sql) === TRUE) {
    echo "Cadastro realizado com sucesso!";
} else {
    echo "Erro ao cadastrar: " . $conexao->error;
}

$conexao->close();
?>