<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Uni9 Flix</title>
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
                <li><a href="adicionar.php">ADICIONAR</a></li>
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
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>BEM-VINDO À UNI9 FLIX</h1>
                <p>Descubra milhares de filmes e séries para maratonar</p>
                <div class="hero-buttons">
                    <a href="filmes.php" class="btn-primary">Explorar Filmes</a>
                    <a href="series.php" class="btn-secondary">Ver Séries</a>
                </div>
            </div>
        </section>

        <!-- Conteúdo em Destaque -->
        <section class="container">
            <h2 class="section-title">🎬 Em Destaque</h2>
            <div class="content-grid">
                <?php
                $destaques = $conn->query("
                    (SELECT titulo, capa_url, video_url, 'filme' as tipo FROM filmes LIMIT 4)
                    UNION ALL 
                    (SELECT titulo, capa_url, video_url, 'serie' as tipo FROM series LIMIT 4)
                ");
                
                if($destaques->num_rows > 0){
                    while($row = $destaques->fetch_assoc()){
                        $capa = $row['capa_url'] ? 'capas/' . $row['capa_url'] : 'https://via.placeholder.com/300x400/333/fff?text='.urlencode($row['titulo']);
                        echo '
                        <div class="content-card">
                            <div class="content-image">
                                <img src="'.$capa.'" alt="'.$row['titulo'].'">
                            </div>
                            <div class="content-info">
                                <h3>'.$row['titulo'].'</h3>
                                <span class="content-type">'.strtoupper($row['tipo']).'</span>
                            </div>
                        </div>';
                    }
                }
                ?>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>UNI9 FLIX</h3>
                    <p>O melhor catálogo de filmes e séries</p>
                </div>
                <div class="footer-section">
                    <h4>Navegação</h4>
                    <ul>
                        <li><a href="index.php">Início</a></li>
                        <li><a href="filmes.php">Filmes</a></li>
                        <li><a href="series.php">Séries</a></li>
                        <li><a href="adicionar.php">ADICIONAR</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 UNI9 FLIX. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>