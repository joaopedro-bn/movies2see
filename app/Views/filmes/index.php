<nav class="navbar">
    <div class="navbar-logo">
        <a href="/mvc/public"><img src="/mvc/public/img/Movie2See.svg" alt=""></a>
    </div>

    <a href="/mvc/public/filmes/novo" class="btn-primary">+ Novo Filme</a>
</nav>
 
<div class="page-content">
    <p class="section-label">Minha Lista</p>
 
    <div class="movie-grid">
 
        <?php if (empty($filmes)): ?>
            <div class="empty-state">
                <i class="bi bi-play-btn"></i>
                <p>Nenhum filme ainda. Adicione o primeiro!</p>
            </div>
 
        <?php else: ?>
            <?php
            $poster_classes = ['poster-v1', 'poster-v2', 'poster-v3', 'poster-v4', 'poster-v5'];
            $poster_icons   = ['🎬', '🎥', '🎞', '🍿', '🎭'];
            ?>
 
        
        <?php foreach ($filmes as $i => $filme): ?>
            <?php
            $variant = $poster_classes[$i % count($poster_classes)];
            $icon    = $poster_icons[$i % count($poster_icons)];
            ?>

            <a href="/mvc/public/filmes/<?= $filme['id'] ?>" class="movie-card">
                
                <div class="movie-poster <?= $variant ?>">
                    <?php if (!empty($filme['imagem'])): ?>
                        <img class="poster-img" src="/mvc/public/<?= $filme['imagem'] ?>">
                    <?php else: ?>
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                            <span class="poster-icon"><?= $icon ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="poster-gradient"></div>
                    <div class="poster-year"><?= htmlspecialchars($filme['ano_lancamento']) ?></div>

                    <div class="poster-play">   
                        <div class="play-circle">
                            <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                </div>

                <div class="movie-info">
                    <div class="movie-title"><?= htmlspecialchars($filme['titulo']) ?></div>
                    <div class="movie-genre"><?= htmlspecialchars($filme['genero']) ?></div>
                    <form action="/mvc/public/filmes/delete" method="POST" name="drop">
                        <input type="hidden" name="id" value="<?= $filme['id'] ?>">
                        <button type="submit" class="drop"><i class="bi bi-trash drop"></i></button>
                    </form>
                </div>
            </a>
        <?php endforeach; ?>
 
        <?php endif; ?>
 
    </div>
</div>