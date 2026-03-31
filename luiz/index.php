<html>
<head>
    <title>Agenda de contatos - T30</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Agenda - Turma 30 - 2026</h1>
    <img src="reiclash.png" alt="Rei Clash Royale Rindo" class="imagem-rei">
       <img src="clashroyale.webp" alt="clashroyale" class="imagem-rei2">
    
    
    <div class="container">
        <h2>Cadastrar contato</h2>
        <form action="salvar.php" method="POST">
            Nome: <input type="text" name="nome"> <br>
            Endereço: <input type="text" name="endereco"> <br>
            Telefone: <input type="text" name="fone"><br>
            <input type="submit" value="Cadastrar">
        </form>


    <div class="lista-contatos">
    <?php
    include('conexao.php');

    $sql = "SELECT * FROM contatos";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<div class='card'>";
            
            // Lado Esquerdo: Informações
            echo "<div class='card-info'>";
            echo "<strong>" . $linha['nome'] . "</strong><br>";
            echo $linha['endereco'] . " | " . $linha['telefone'];
            echo "</div>";

            // Lado Direito: Botões
            echo "<div class='card-acoes'>";
            echo "<a href='editar.php?id=" . $linha['id'] . "' class='btn-acao btn-editar'>EDITAR</a>";
            echo "<a href='excluir.php?id=" . $linha['id'] . "' 
                    class='btn-acao btn-excluir' 
                    onclick='return confirm(\"Você quer realmente excluir o contato?\");'>EXCLUIR</a>";
            echo "</div>";

            echo "</div>";
        }
    } else {
        echo "<h3 style='text-align:center;'>Nenhum contato registrado.</h3>";
    }
    ?>
</div>
</body>
</html>