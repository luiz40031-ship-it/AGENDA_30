<?php
include('conexao.php');

$id = $_GET['id'];

$sql = "DELETE FROM contatos WHERE id=$id";

// Iniciamos o HTML para aplicar o estilo
echo "<html><head>";
echo "<title>Contacto Excluído</title>";
echo "<link rel='stylesheet' href='style.css'>"; // Importa o seu CSS
echo "</head><body>";

// Imagem da Logo Ultimate centralizada (opcional, para manter o tema)
echo "<img src='clash_ultimate.png' class='imagem-rei2' style='height:150px; margin-bottom:-20px;'>";

echo "<div class='container' style='text-align: center;'>";

if (mysqli_query($conexao, $sql)) {
    echo "<h2>O contacto foi excluído com sucesso!</h2>";
} else {
    echo "<h2>Erro ao excluir o contacto.</h2> " . mysqli_error($conexao);
}

// Botão VOLTAR com a classe que criámos para parecer um botão do jogo
echo "<br><br>";
echo "<a href='index.php' class='btn-acao btn-editar' style='display:inline-block; width: auto; padding: 10px 30px;'>VOLTAR À ARENA</a>";

echo "</div>";
echo "</body></html>";
?>