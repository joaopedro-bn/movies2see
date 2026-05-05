<nav class="navbar">
    <a href="/mvc/public" class="navbar-logo"><img src="/mvc/public/img/Movie2See.svg" alt="Movie2See"></a>
    <a href="/mvc/public" class="btn-secondary">← Voltar</a>
</nav>
 
<div class="detail-wrapper">
 
    <!-- Coluna esquerda: trailer + poster -->
    <div class="detail-left">
 
        <div class="trailer-box">
            <?php
                $trailerUrl = $filme['trailer'] ?? '';
                preg_match('#(?:v=|youtu\.be/)([a-zA-Z0-9_-]{11})#', $trailerUrl, $m);
                $videoId = $m[1] ?? null;
            ?>
 
            <?php if ($videoId): ?>
                <iframe
                    src="https://www.youtube.com/embed/<?= htmlspecialchars($videoId) ?>"
                    frameborder="0"
                    allowfullscreen
                    class="trailer-iframe">
                </iframe>
            <?php else: ?>
                <div class="trailer-empty">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.2">
                        <polygon points="5 3 19 12 5 21 5 3"/>
                    </svg>
                    <p>Nenhum trailer adicionado</p>
                </div>
            <?php endif; ?>
        </div>
 
        <?php if (!empty($filme['imagem'])): ?>
            <img src="/mvc/public/<?= htmlspecialchars($filme['imagem']) ?>" class="detail-poster" alt="Capa do filme">
        <?php endif; ?>
 
    </div>
 
    <!-- Coluna direita: formulário de edição -->
    <div class="detail-right">
 
        <form method="POST" action="/mvc/public/filmes/<?= $filme['id'] ?>/update" enctype="multipart/form-data">
 
            <div class="detail-field">
                <label class="detail-label">Título</label>
                <input type="text" name="titulo" class="form-input" value="<?= htmlspecialchars($filme['titulo']) ?>" required>
            </div>
 
            <div class="detail-row">
                <div class="detail-field">
                    <label class="detail-label">Gênero</label>
                    <input type="text" name="genero" class="form-input" value="<?= htmlspecialchars($filme['genero']) ?>">
                </div>
                <div class="detail-field">
                    <label class="detail-label">Ano</label>
                    <input type="number" name="ano_lancamento" class="form-input" value="<?= htmlspecialchars($filme['ano_lancamento']) ?>" min="1888" max="2099">
                </div>
            </div>
 
            <div class="detail-row">
 
                <!-- Avaliação por estrelas -->
                <div class="detail-field">
                    <label class="detail-label">Avaliação</label>
                    <div class="star-rating">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" name="avaliacao" id="star<?= $i ?>" value="<?= $i ?>"
                                <?= (isset($filme['avaliacao']) && (int)$filme['avaliacao'] === $i) ? 'checked' : '' ?>>
                            <label for="star<?= $i ?>">&#9733;</label>
                        <?php endfor; ?>
                    </div>
                </div>
 
                <!-- Assistido -->
                <div class="detail-field">
                    <label class="detail-label">Assistido</label>
                    <div class="toggle-wrapper">
                        <label class="toggle">
                            <input type="hidden" name="assistido" value="0">
                            <input type="checkbox" name="assistido" value="1" id="assistido-toggle"
                                <?= !empty($filme['assistido']) ? 'checked' : '' ?>>
                            <span class="toggle-track">
                                <span class="toggle-thumb"></span>
                            </span>
                            <span class="toggle-text" id="toggle-label">
                                <?= !empty($filme['assistido']) ? 'Sim' : 'Não' ?>
                            </span>
                        </label>
                    </div>
                </div>
 
            </div>
 
            <div class="detail-field">
                <label class="detail-label">Trailer (link do YouTube)</label>
                <input type="text" name="trailer" class="form-input" value="<?= htmlspecialchars($filme['trailer'] ?? '') ?>" placeholder="https://www.youtube.com/watch?v=...">
            </div>
 
            <div class="detail-field">
                <label class="detail-label">Trocar capa</label>
                <div class="upload-area" id="drop-zone" onclick="document.getElementById('capa-input').click()"
                     ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
 
                    <div class="upload-placeholder" id="upload-placeholder">
                        <div class="upload-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#3200e8" stroke-width="1.8" width="22" height="22">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                        </div>
                        <div class="upload-label"><strong>Clique</strong> ou arraste para trocar a capa</div>
                        <div class="upload-sub">JPG, PNG, WEBP — até 5MB</div>
                    </div>
 
                    <img id="capa-preview" class="preview-img" src="" alt="" style="display:none;">
                    <div class="preview-overlay" id="preview-overlay" style="display:none;">
                        <button type="button" class="change-btn"
                                onclick="document.getElementById('capa-input').click(); event.stopPropagation()">
                            Trocar imagem
                        </button>
                    </div>
                </div>
                <input type="file" id="capa-input" name="imagem" accept="image/*" style="display:none;" onchange="handleFileSelect(event)">
            </div>
 
            <div class="form-actions">
                <a href="/mvc/public" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Salvar alterações</button>
            </div>
 
        </form>
    </div>
</div>