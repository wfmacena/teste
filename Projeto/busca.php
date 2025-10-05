<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Busca - Uni9 Flix</title>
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
            <form method="GET" action="busca.php">
                <input type="text" name="q" placeholder="Pesquisar..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </header>

    <main>
        <div class="container">
            <h1 class="main-title">
                <?php
                if(isset($_GET['q']) && !empty($_GET['q'])){
                    echo 'RESULTADOS PARA: "'.htmlspecialchars($_GET['q']).'"';
                } else {
                    echo 'BUSCAR';
                }
                ?>
            </h1>

            <?php
            if(isset($_GET['q']) && !empty($_GET['q'])){
                $search_term = $conn->real_escape_string($_GET['q']);
                
                // Buscar em filmes
                $filmes_sql = "SELECT f.*, g.nome as genero_nome 
                              FROM filmes f 
                              INNER JOIN genero g ON f.genero_id = g.id 
                              WHERE f.titulo LIKE '%$search_term%' 
                              ORDER BY f.titulo";
                
                $filmes_result = $conn->query($filmes_sql);
                
                // Buscar em séries
                $series_sql = "SELECT s.*, g.nome as genero_nome 
                              FROM series s 
                              INNER JOIN genero g ON s.genero_id = g.id 
                              WHERE s.titulo LIKE '%$search_term%' 
                              ORDER BY s.titulo";
                
                $series_result = $conn->query($series_sql);
                
                $total_resultados = $filmes_result->num_rows + $series_result->num_rows;
                ?>

                <p class="search-count"><?php echo $total_resultados; ?> resultado(s) encontrado(s)</p>

                <?php if($filmes_result->num_rows > 0): ?>
                <section class="search-results">
                    <h2>🎬 Filmes</h2>
                    <div class="movies-grid">
                        <?php
                        while($row = $filmes_result->fetch_assoc()){
                            $capa = $row['capa_url'] ? 'capas/' . $row['capa_url'] : 'https://via.placeholder.com/300x400/333/fff?text='.urlencode($row['titulo']);
                            $video_link = $row['video_url'] ? $row['video_url'] : '#';
                            
                            echo '
                            <div class="movie-card">
                                <div class="movie-image">
                                    <img src="'.$capa.'" alt="'.$row['titulo'].'" onerror="this.src=\'https://via.placeholder.com/300x400/333/fff?text='.urlencode($row['titulo']).'\'">
                                </div>
                                <div class="movie-info">
                                    <a href="'.$video_link.'" target="_blank" class="movie-link">
                                        <h3>'.$row['titulo'].'</h3>
                                    </a>
                                    <span class="genre">'.$row['genero_nome'].'</span>
                                    <span class="type">FILME</span>
                                </div>
                            </div>';
                        }
                        ?>
                    </div>
                </section>
                <?php endif; ?>

                <?php if($series_result->num_rows > 0): ?>
                <section class="search-results">
                    <h2>📺 Séries</h2>
                    <div class="movies-grid">
                        <?php
                        while($row = $series_result->fetch_assoc()){
                            $capa = $row['capa_url'] ? 'capas/' . $row['capa_url'] : 'https://via.placeholder.com/300x400/333/fff?text='.urlencode($row['titulo']);
                            $video_link = $row['video_url'] ? $row['video_url'] : '#';
                            
                            echo '
                            <div class="movie-card">
                                <div class="movie-image">
                                    <img src="'.$capa.'" alt="'.$row['titulo'].'" onerror="this.src=\'https://via.placeholder.com/300x400/333/fff?text='.urlencode($row['titulo']).'\'">
                                </div>
                                <div class="movie-info">
                                    <a href="'.$video_link.'" target="_blank" class="movie-link">
                                        <h3>'.$row['titulo'].'</h3>
                                    </a>
                                    <span class="genre">'.$row['genero_nome'].'</span>
                                    <span class="type">SÉRIE</span>
                                </div>
                            </div>';
                        }
                        ?>
                    </div>
                </section>
                <?php endif; ?>

                <?php if($total_resultados == 0): ?>
                <div class="no-results">
                    <p>Nenhum resultado encontrado para "<?php echo htmlspecialchars($_GET['q']); ?>"</p>
                    <p>Tente usar palavras-chave diferentes ou verifique a ortografia.</p>
                </div>
                <?php endif; ?>

            <?php } else { ?>
                <div class="no-search">
                    <p>Digite algo na barra de pesquisa para buscar filmes e séries.</p>
                </div>
            <?php } ?>
        </div>
    </main>
</body>
</html>