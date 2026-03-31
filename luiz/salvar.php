<?php
include('conexao.php');

$nome = $_POST['nome'];
$endereco = $_POST['endereco'];
$fone = $_POST['fone'];

$sql = "INSERT INTO contatos (nome, endereco, telefone)
            VALUES ('$nome', '$endereco', '$fone')";


echo "<html><head><link rel='stylesheet' href='style.css'></head><body>";
echo "<div class='container' style='text-align: center;'>";

if (mysqli_query($conexao, $sql)) {
    echo "<h2>Contato foi adicionado com sucesso!</h2>";
} else {
    echo "<h2>Erro ao adicionar o contato.</h2>" . mysqli_error($conexao);
}

echo "<br><a href='index.php' class='voltar'>VOLTAR</a>";
echo "</div></body></html>";
?>