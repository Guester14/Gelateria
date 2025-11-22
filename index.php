<?php include 'includes/header.php'; ?>

<section class="hero" style="background: linear-gradient(135deg, #3EB489, #3EB489); color: white; padding: 8rem 0 4rem 0; text-align: center; position: relative; overflow: hidden; z-index: 1; margin-top: 70px;">
    <div class="container" style="width: 90%; max-width: 1200px; margin: 0 auto;">
        <div class="hero-content" style="position: relative; z-index: 2;">
            <h2 style="color: white; background: transparent; border: none; font-size: 3rem; margin-bottom: 1.5rem; font-weight: 300;">Bem-vindo à Dolce Velluto!</h2>
            <p style="font-size: 1.2rem; margin-bottom: 2.5rem; opacity: 0.9;">Os sabores mais sofisticados de gelato artesanal em São Paulo</p>
            <a href="produtos.php" style="background: #FF6B6B; color: white; padding: 1rem 2.5rem; border: none; border-radius: 5px; text-decoration: none; font-weight: 600; display: inline-block; transition: all 0.3s ease;">Veja as receitas</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title" style="color: #3EB489;">Sabores Mais Pedidos</h2>
        <div class="produtos-grid">
            <!-- Sorvete 1 - COM ESPAÇO PARA IMAGEM -->
            <div class="produto-card">
                <div class="produto-imagem">
                    <img src="img/Chocobelga.jpg" alt="Gelato de Chocolate Belga">
                </div>
                <div class="produto-info">
                    <h3>Gelato de Chocolate Belga</h3>
                </div>
            </div>
            
           
            <div class="produto-card">
                <div class="produto-imagem">
                    <img src="img/Morango.png" alt="Gelato de Morango Silvestre">
                </div>
                <div class="produto-info">
                    <h3>Gelato de Morango Silvestre</h3>
                </div>
            </div>
            
            <!-- Sorvete 3 - COM ESPAÇO PARA IMAGEM -->
            <div class="produto-card">
                <div class="produto-imagem">
                    <img src="img/Pistache.jpg" alt="Gelato de Pistache Italiano">
                </div>
                <div class="produto-info">
                    <h3>Gelato de Pistache Italiano</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>