<?php

echo '<img src="kastallia.webp" alt="Imagem" class="imagem">';
// Seu código PHP continua aqui embaixo


echo "<h2>Consultar cadastro </h2>";
echo "<form method='GET' action='consultar.php'>";
echo "  <label>Digite o Nome:</label> ";
echo "  <input type='text' name='nome' value=''> ";
echo "  <input type='submit' value='Buscar'>";
echo "</form><hr>";
echo "<link rel='stylesheet' href='consultar.css'>";

if (isset($_GET['nome'])) {
    $busca = $_GET['nome'];
    $conexao = new mysqli('localhost', 'root', 'Home@spSENAI2025!', 'kastallia');
    $sql = "SELECT * FROM cadastro WHERE nome LIKE '%$busca%'";
    $resultado = $conexao->query($sql);
    echo "<h3>Resultados Encontrados:</h3>";
    if ($resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            echo "ID: " . $linha['id'] . " - Nome: " . $linha['nome'] . " - Email: " . $linha['email'] . " - Telefone: " . $linha['telefone'] . "<br>";
        }
    } else {
        echo "Nenhum cliente encontrado.";
    }
    $conexao->close();
   
}

?>