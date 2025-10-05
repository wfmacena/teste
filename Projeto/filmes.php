<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Filmes - Uni9 Flix</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
            </ul>
        </nav>
        <div class="search-bar">
            <input type="text" placeholder="Pesquisar...">
            <button><i class="fas fa-search"></i></button>
        </div>
    </header>

    <main>
        <div class="container">
            <h1 class="main-title">
                <?php
                if(isset($_GET['genero']) && !empty($_GET['genero'])){
                    $genero_id = intval($_GET['genero']);
                    $genero_result = $conn->query("SELECT nome FROM genero WHERE id = $genero_id");
                    
                    if($genero_result->num_rows > 0){
                        $genero_nome = $genero_result->fetch_assoc()['nome'];
                        echo "FILMES DE ".strtoupper($genero_nome);
                    } else {
                        echo "LISTA DE TODOS OS FILMES";
                    }
                } else {
                    echo "LISTA DE TODOS OS FILMES";
                }
                ?>
            </h1>

            <!-- Filmes em Destaque -->
            <section class="featured-movies">
                <h2>Filmes em Destaque</h2>
                <div class="movies-grid">
                    <?php
                    // CORREÇÃO: Adicionar WHERE tipo = 'filme'
                    if(isset($_GET['genero']) && !empty($_GET['genero'])){
                        $genero_id = intval($_GET['genero']);
                        $featured_sql = "SELECT f.*, g.nome as genero_nome 
                                        FROM filmes f 
                                        INNER JOIN genero g ON f.genero_id = g.id 
                                        WHERE f.tipo = 'filme' AND f.genero_id = $genero_id
                                        LIMIT 6";
                    } else {
                        $featured_sql = "SELECT f.*, g.nome as genero_nome 
                                        FROM filmes f 
                                        INNER JOIN genero g ON f.genero_id = g.id 
                                        WHERE f.tipo = 'filme'
                                        LIMIT 6";
                    }
                    
                    $featured_result = $conn->query($featured_sql);
                    
                    if($featured_result->num_rows > 0){
                        while($row = $featured_result->fetch_assoc()){
                            $capa = $row['capa_url'] ? 'capas/' . $row['capa_url'] : 'https://via.placeholder.com/200x300/333/fff?text='.urlencode($row['titulo']);
                            $video_link = $row['video_url'] ? $row['video_url'] : 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette';
                            
                            echo '
                            <div class="movie-card">
                                <div class="movie-image">
                                    <img src="'.$capa.'" alt="'.$row['titulo'].'" onerror="this.src=\'https://via.placeholder.com/200x300/333/fff?text='.urlencode($row['titulo']).'\'">
                                </div>
                                <div class="movie-info">
                                    <a href="'.$video_link.'" target="_blank" class="movie-link">
                                        <h3>'.$row['titulo'].'</h3>
                                    </a>
                                    <span class="year">2025</span>
                                    <span class="type">FILME</span>
                                </div>
                            </div>';
                        }
                    } else {
                        echo '<p>Nenhum filme em destaque encontrado.</p>';
                    }
                    ?>
                </div>
            </section>

            <!-- Filmes Recentes -->
            <section class="recent-movies">
                <h2>Filmes Recentes</h2>
                <div class="movies-list">
                    <?php
                    // CORREÇÃO: Adicionar WHERE tipo = 'filme'
                    if(isset($_GET['genero']) && !empty($_GET['genero'])){
                        $genero_id = intval($_GET['genero']);
                        $recent_sql = "SELECT f.*, g.nome as genero_nome 
                                      FROM filmes f 
                                      INNER JOIN genero g ON f.genero_id = g.id 
                                      WHERE f.tipo = 'filme' AND f.genero_id = $genero_id
                                      ORDER BY f.id DESC 
                                      LIMIT 10";
                    } else {
                        $recent_sql = "SELECT f.*, g.nome as genero_nome 
                                      FROM filmes f 
                                      INNER JOIN genero g ON f.genero_id = g.id 
                                      WHERE f.tipo = 'filme'
                                      ORDER BY f.id DESC 
                                      LIMIT 10";
                    }

                    $recent_result = $conn->query($recent_sql);
                    
                    if($recent_result->num_rows > 0){
                        while($row = $recent_result->fetch_assoc()){
                            $video_link = $row['video_url'] ? $row['video_url'] : 'https://maxvip.site/vale-a-pena-comprar-imoveis-e-veiculos-em-leiloes/#google_vignette';
                            
                            echo '
                            <div class="movie-item">
                                <div class="movie-content">
                                    <a href="'.$video_link.'" target="_blank" class="movie-link">
                                        <h3>'.$row['titulo'].'</h3>
                                    </a>
                                    <div class="movie-meta">
                                        <span class="year">2025</span>
                                        <span class="duration">120 min</span>
                                        <span class="rating">4.5</span>
                                    </div>
                                    <p class="date">'.date('M. d, Y').'</p>
                                </div>
                            </div>';
                        }
                    } else {
                        echo '<p>Nenhum filme recente encontrado.</p>';
                    }
                    ?>
                </div>
            </section>
        </div>
    </main>
</body>
</html>