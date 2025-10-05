<?php 
include 'db.php';

// Processar o formulário quando for submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coletar e sanitizar os dados do formulário
    $titulo = mysqli_real_escape_string($conn, $_POST['titulo']);
    $genero_id = intval($_POST['genero_id']);
    $ano = intval($_POST['ano']);
    $minutos = intval($_POST['minutos']);
    $temporadas = isset($_POST['temporadas']) ? intval($_POST['temporadas']) : 0;
    $capa_url = mysqli_real_escape_string($conn, $_POST['capa_url']);
    $video_url = mysqli_real_escape_string($conn, $_POST['video_url']);
    $tipo = mysqli_real_escape_string($conn, $_POST['tipo']);
    
    // Determinar se é filme ou série
    if ($tipo == 'serie') {
        $tabela = 'series';
        $campos_extras = ", temporadas = $temporadas";
    } else {
        $tabela = 'filmes';
        $campos_extras = "";
    }
    
    // Query para inserir no banco de dados
    $sql = "INSERT INTO $tabela (titulo, genero_id, ano, minutos, capa_url, video_url, tipo) 
            VALUES ('$titulo', $genero_id, $ano, $minutos, '$capa_url', '$video_url', '$tipo')$campos_extras";
    
    if ($conn->query($sql)) {
        $mensagem = "Sucesso! $titulo foi adicionado(a) ao catálogo.";
        $classe_mensagem = "sucesso";
    } else {
        $mensagem = "Erro ao adicionar: " . $conn->error;
        $classe_mensagem = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Filme/Série - Uni9 Flix</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: #1a1a1a;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
        }
        
        .form-title {
            font-size: 2rem;
            margin-bottom: 25px;
            color: #e50914;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #fff;
        }
        
        .form-group input, 
        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #333;
            border-radius: 5px;
            background: #0c0c0c;
            color: #fff;
            font-size: 1rem;
        }
        
        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            border-color: #e50914;
            outline: none;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .btn-submit {
            background: #e50914;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }
        
        .btn-submit:hover {
            background: #f40612;
        }
        
        .mensagem {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        
        .sucesso {
            background: #4CAF50;
            color: white;
        }
        
        .erro {
            background: #f44336;
            color: white;
        }
        
        .tipo-selecionado {
            display: none;
        }
        
        #temporadas-group {
            display: none;
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">UNI9<span>FLIX</span></div>
        <nav>
            <ul>
                <li><a href="index.php">INÍCIO</a></li>
                <li class="dropdown">
                    <a href="#">GÊNERO</a>
                    <ul class="dropdown-menu">
                        <?php
                        $result = $conn->query("SELECT * FROM genero");
                        while($row = $result->fetch_assoc()){
                            echo '<li><a href="filmes.php?genero='.$row['id'].'">'.$row['nome'].'</a></li>';
                        }
                        ?>
                    </ul>
                </li>
                <li><a href="filmes.php">FILMES</a></li>
                <li><a href="series.php">SÉRIES</a></li>
                <li><a href="adicionar.php" style="color: #e50914;">ADICIONAR</a></li>
            </ul>
        </nav>
        <div class="search-bar">
            <form method="GET" action="busca.php">
                <input type="text" name="q" placeholder="Pesquisar...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="form-container">
                <h2 class="form-title">ADICIONAR FILME OU SÉRIE</h2>
                
                <?php if (isset($mensagem)): ?>
                <div class="mensagem <?php echo $classe_mensagem; ?>">
                    <?php echo $mensagem; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="adicionar.php">
                    <div class="form-group">
                        <label for="tipo">Tipo de Conteúdo:</label>
                        <select id="tipo" name="tipo" required onchange="toggleCampos()">
                            <option value="">Selecione o tipo</option>
                            <option value="filme">Filme</option>
                            <option value="serie">Série</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="titulo">Nome do Filme ou Série:</label>
                        <input type="text" id="titulo" name="titulo" required placeholder="Ex: Vingadores, La Casa de Papel">
                    </div>
                    
                    <div class="form-group">
                        <label for="genero_id">Gênero:</label>
                        <select id="genero_id" name="genero_id" required>
                            <option value="">Selecione o gênero</option>
                            <?php
                            $generos = $conn->query("SELECT * FROM genero ORDER BY nome");
                            while($genero = $generos->fetch_assoc()){
                                echo '<option value="'.$genero['id'].'">'.$genero['nome'].'</option>';
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="ano">Ano de Lançamento:</label>
                            <input type="number" id="ano" name="ano" min="1900" max="2030" required placeholder="Ex: 2020">
                        </div>
                        
                        <div class="form-group" id="minutos-group">
                            <label for="minutos">Duração (minutos):</label>
                            <input type="number" id="minutos" name="minutos" min="1" placeholder="Ex: 120">
                        </div>
                        
                        <div class="form-group" id="temporadas-group">
                            <label for="temporadas">Temporadas:</label>
                            <input type="number" id="temporadas" name="temporadas" min="1" placeholder="Ex: 3">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="capa_url">URL da Capa (imagem):</label>
                        <input type="url" id="capa_url" name="capa_url" placeholder="https://exemplo.com/capa.jpg">
                    </div>
                    
                    <div class="form-group">
                        <label for="video_url">URL do Vídeo:</label>
                        <input type="url" id="video_url" name="video_url" required placeholder="https://exemplo.com/video.mp4">
                    </div>
                    
                    <button type="submit" class="btn-submit">ADICIONAR AO CATÁLOGO</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        function toggleCampos() {
            var tipo = document.getElementById('tipo').value;
            var minutosGroup = document.getElementById('minutos-group');
            var temporadasGroup = document.getElementById('temporadas-group');
            var minutosInput = document.getElementById('minutos');
            var temporadasInput = document.getElementById('temporadas');
            
            if (tipo === 'filme') {
                minutosGroup.style.display = 'block';
                temporadasGroup.style.display = 'none';
                minutosInput.setAttribute('required', 'required');
                temporadasInput.removeAttribute('required');
            } else if (tipo === 'serie') {
                minutosGroup.style.display = 'block';
                temporadasGroup.style.display = 'block';
                minutosInput.setAttribute('required', 'required');
                temporadasInput.setAttribute('required', 'required');
            } else {
                minutosGroup.style.display = 'block';
                temporadasGroup.style.display = 'none';
                minutosInput.removeAttribute('required');
                temporadasInput.removeAttribute('required');
            }
        }
        
        // Inicializar a visibilidade dos campos ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            toggleCampos();
        });
    </script>
</body>
</html>