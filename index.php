<?php
// Detalhes da conexão com o banco de dados
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "mini_blog_db";

// 1. Tentar estabelecer a conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Checar se a conexão falhou
if ($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}

/* * ============================================
 * PARTE 3: PROCESSAMENTO DO FORMULÁRIO (PHP)
 * ============================================
 */

// 2. Verifica se a requisição é do tipo POST (ou seja, se o formulário foi enviado)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Pega os valores de autor e mensagem (com segurança)
    $autor = $_POST['autor'];
    $mensagem = $_POST['mensagem'];

    // 4. Prepara a query SQL INSERT INTO (usando Prepared Statements)
    // Usar "?" previne contra SQL Injection, é a forma mais segura!
    $sql_insert = "INSERT INTO recados (autor, mensagem) VALUES (?, ?)";
    
    // Prepara a query
    $stmt = $conexao->prepare($sql_insert);
    
    // "ss" significa que estamos passando duas "Strings" (texto)
    $stmt->bind_param("ss", $autor, $mensagem);
    
    // 5. Executa a query
    if ($stmt->execute()) {
        // 6. Redireciona de volta para a index.php (Padrão PRG)
        // Isso evita que o formulário seja reenviado se o usuário atualizar a página
        header("Location: index.php");
        exit; // É importante sair do script após o redirecionamento
    } else {
        echo "Erro ao inserir recado: " . $stmt->error;
    }
    
    // Fecha o statement
    $stmt->close();
}

/* * ============================================
 * PARTE 2: BUSCA DOS DADOS (PHP + SQL)
 * ============================================
 */

// Query SQL para buscar os recados (isso só roda DEPOIS do POST)
$sql_select = "SELECT id, autor, mensagem, data_publicacao FROM recados ORDER BY data_publicacao DESC";
$resultado = $conexao->query($sql_select);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mural de Recados</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 20px auto; }
        
        /* Estilos do Formulário */
        form { background-color: #f9f9f9; border: 1px solid #ddd; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
        form div { margin-bottom: 15px; }
        form label { display: block; margin-bottom: 5px; font-weight: bold; }
        form input[type="text"], form textarea {
            width: 95%; /* Ajusta para caber no padding */
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        form textarea { resize: vertical; min-height: 80px; }
        form input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        form input[type="submit"]:hover { background-color: #0056b3; }

        /* Estilos da Tabela */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 12px; }
        th { background-color: #f2f2f2; }
        td:nth-child(3) { word-break: break-all; } /* Quebra de linha na mensagem */
    </style>
</head>
<body>
    <h1>Mural de Recados</h1>

    <form action="index.php" method="POST">
        <div>
            <label for="autor">Autor:</label>
            <input type.="text" id.="autor" name="autor" required>
        </div>
        <div>
            <label for="mensagem">Mensagem:</label>
            <textarea id="mensagem" name="mensagem" required></textarea>
        </div>
        <div>
            <input type="submit" value="Enviar Recado">
        </div>
    </form>

    <hr>
    <h2>Recados Anteriores</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Autor</th>
            <th>Mensagem</th>
            <th>Data</th>
        </tr>
        <?php
        // 4. Processar e exibir os resultados
        if ($resultado->num_rows > 0) {
            while($linha = $resultado->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $linha["id"] . "</td>";
                echo "<td>" . htmlspecialchars($linha["autor"]) . "</td>";
                echo "<td>" . htmlspecialchars($linha["mensagem"]) . "</td>";
                
                $data_formatada = date('d/m/Y \à\s H:i', strtotime($linha["data_publicacao"]));
                echo "<td>" . $data_formatada . "</td>";
                
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Nenhum recado encontrado</td></tr>";
        }
        ?>
    </table>
    
    <?php
    // 5. Fechar a conexão
    $conexao->close();
    ?>
</body>
</html>