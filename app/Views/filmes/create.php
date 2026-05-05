<nav class="navbar">
    <a href="/mvc/public" class="navbar-logo"><img src="/mvc/public/img/Movie2See.svg" alt=""></a>
</nav>
 
<div class="form-wrapper">
    <div class="form-card">
 
        <h2 class="form-heading">Novo <span>Filme</span></h2>
 
        <form method="POST" action="/mvc/public/filmes/store" enctype="multipart/form-data">
 
            <div class="form-group">
                <input type="text" name="titulo" class="form-input" placeholder="Título" required autocomplete="off">
            </div>
 
            <div class="form-group">
                <input type="text" name="genero" class="form-input" placeholder="Gênero" autocomplete="off">
            </div>
 
            <div class="form-group">
                <input type="number" name="ano_lancamento" class="form-input" placeholder="Ano de lançamento" min="1888" max="2099">
            </div>
 
            <div class="form-group">
                <input type="text" name="trailer" class="form-input" placeholder="Trailer (link do YouTube)" autocomplete="off">
            </div>
 
            <!-- Avaliação por estrelas -->
            <div class="form-group">
                <label class="detail-label">Avaliação</label>
                <div class="star-rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="avaliacao" id="star<?= $i ?>" value="<?= $i ?>">
                        <label for="star<?= $i ?>">&#9733;</label>
                    <?php endfor; ?>
                </div>
            </div>
 
            <!-- Assistido -->
            <div class="form-group">
                <label class="detail-label">Assistido</label>
                <div class="toggle-wrapper">
                    <label class="toggle">
                        <input type="hidden" name="assistido" value="0">
                        <input type="checkbox" name="assistido" value="1" id="assistido-toggle">
                        <span class="toggle-track">
                            <span class="toggle-thumb"></span>
                        </span>
                        <span class="toggle-text" id="toggle-label">Não</span>
                    </label>
                </div>
            </div>
 
            <!-- Upload de capa -->
            <div class="form-group">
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
                        <div class="upload-label"><strong>Clique</strong> ou arraste a capa aqui</div>
                        <div class="upload-sub">JPG, PNG, WEBP — até 5MB</div>
                    </div>
 
                    <img id="capa-preview" class="preview-img" src="" alt="Pré-visualização da capa" style="display:none;">
 
                    <div class="preview-overlay" id="preview-overlay" style="display:none;">
                        <button type="button" class="change-btn"
                                onclick="document.getElementById('capa-input').click(); event.stopPropagation()">
                            Trocar imagem
                        </button>
                    </div>
                </div>
 
                <input type="file" id="capa-input" name="imagem" accept="image/*" style="display:none;"
                       onchange="handleFileSelect(event)">
            </div>
 
            <div class="form-actions">
                <a href="/mvc/public" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Salvar Filme</button>
            </div>
 
        </form>
    </div>
</div>