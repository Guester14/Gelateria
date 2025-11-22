<?php include 'includes/header.php'; ?>

<section class="section">
    <div class="container">
        <h2 class="section-title">Nossos Sabores</h2>
        <p style="text-align: center; margin-bottom: 3rem; font-size: 1.2rem; color: #3EB489;">
            Descubra nossa coleção exclusiva de gelatos artesanais
        </p>

        <!-- Filtros -->
        <div class="filtros-container" style="margin-bottom: 3rem; text-align: center;">
            <button class="btn-filtro active" data-categoria="todos">Todos</button>
            <button class="btn-filtro" data-categoria="classicos">Clássicos</button>
            <button class="btn-filtro" data-categoria="especiais">Especiais</button>
            <button class="btn-filtro" data-categoria="veganos">Veganos</button>
        </div>

        <!-- Grid de Produtos -->
        <div class="produtos-grid" id="produtos-grid">
            <!-- Sorvete 1 -->
            <div class="produto-card" data-categoria="classicos" data-id="1">
                <div class="produto-imagem">
                <img src="img/Chocobelga.jpg" alt="Chocolate Belga">
                </div>
                <div class="produto-info">
                    <h3>Chocolate Belga</h3>
                    <p>Chocolate 70% cacau com creme fresco</p>
                    <p class="preco">R$ 14,90</p>
                    <button class="btn-detalhes" onclick="abrirDetalhes(1)">
                         Ver Receita
                    </button>
                </div>
            </div>

            <!-- Sorvete 2 -->
            <div class="produto-card" data-categoria="classicos" data-id="2">
                <div class="produto-imagem">
                    <img src="img/Morango.png" alt="Morango Silvestre">
                </div>
                <div class="produto-info">
                    <h3>Morango Silvestre</h3>
                    <p>Morangos orgânicos com baunilha natural</p>
                    <p class="preco">R$ 13,90</p>
                    <button class="btn-detalhes" onclick="abrirDetalhes(2)">
                         Ver Receita
                    </button>
                </div>
            </div>

            <!-- Sorvete 3 -->
            <div class="produto-card" data-categoria="especiais" data-id="3">
                <div class="produto-imagem">
                <img src="img/Pistache.jpg" alt="Pistache Italiano">
                </div>
                <div class="produto-info">
                    <h3>Pistache Italiano</h3>
                    <p>Pistache siciliano torrado com sal marinho</p>
                    <p class="preco">R$ 16,90</p>
                    <button class="btn-detalhes" onclick="abrirDetalhes(3)">
                         Ver Receita
                    </button>
                </div>
            </div>

            <!-- Sorvete 4 -->
            <div class="produto-card" data-categoria="especiais" data-id="4">
                <div class="produto-imagem">
                <img src="img/MelLavanda.webp" alt="Lavanda & Mel">
                </div>
                <div class="produto-info">
                    <h3>Lavanda & Mel</h3>
                    <p>Flor de lavanda com mel silvestre</p>
                    <p class="preco">R$ 17,90</p>
                    <button class="btn-detalhes" onclick="abrirDetalhes(4)">
                         Ver Receita
                    </button>
                </div>
            </div>

            <!-- Sorvete 5 -->
            <div class="produto-card" data-categoria="veganos" data-id="5">
               <div class="produto-imagem">
                    <img src="img/Coco.jpg" alt="Coco Cremoso">
                </div>
                <div class="produto-info">
                    <h3>Coco Cremoso</h3>
                    <p>Leite de coco com coco ralado natural</p>
                    <p class="preco">R$ 15,90</p>
                    <button class="btn-detalhes" onclick="abrirDetalhes(5)">
                         Ver Receita
                    </button>
                </div>
            </div>

            <!-- Sorvete 6 -->
            <div class="produto-card" data-categoria="veganos" data-id="6">
                <div class="produto-imagem">
                    <img src="img/Limao.webp" alt="Limão Siciliano">
                </div>
                <div class="produto-info">
                    <h3>Limão Siciliano</h3>
                    <p>Sorbet de limão com raspas frescas</p>
                    <p class="preco">R$ 12,90</p>
                    <button class="btn-detalhes" onclick="abrirDetalhes(6)">
                         Ver Receita
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal de Detalhes do Sorvete -->
<div id="modal-sorvete" class="modal">
    <div class="modal-content">
        <span class="fechar-modal">&times;</span>

        <div class="modal-body" style="grid-template-columns: 1fr; max-width: 600px;">
            <div class="modal-info" style="padding: 3rem;">
                <h2 id="modal-titulo">Nome do Sorvete</h2>
                <p id="modal-descricao">Descrição do sorvete</p>
                <p class="modal-preco" id="modal-preco">R$ 0,00</p>

                <div class="receita-container">
                    <h3>Receita & Ingredientes</h3>
                    <div id="modal-receita">
                        <p>Carregando receita...</p>
                    </div>
                </div>

                <button class="btn-fechar" onclick="fecharModal()">
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>