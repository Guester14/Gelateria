<?php include 'includes/header.php'; ?>

<section class="section">
    <div class="container">
        <h2 style="text-align: center; color: #000000; margin-bottom: 2rem;"> Fale Conosco</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 4rem;">
            <!-- Formulário de Contato -->
            <div class="form-container">
                <h3 style="text-align: center; color: #000000; margin-bottom: 2rem;">Envie sua mensagem</h3>
                
                <?php
                if(isset($_GET['sucesso']) && $_GET['sucesso'] == '1') {
                    echo '<div class="mensagem sucesso" style="display: flex; align-items: center; gap: 0.5rem;">Mensagem enviada com sucesso!</div>';
                } elseif(isset($_GET['erro']) && $_GET['erro'] == '1') {
                    echo '<div class="mensagem erro" style="display: flex; align-items: center; gap: 0.5rem;">Erro ao enviar mensagem. Tente novamente.</div>';
                }
                ?>
                
                <form action="processa_contato.php" method="POST">
                    <div class="form-group">
                        <label for="nome"> Nome completo *</label>
                        <input type="text" id="nome" name="nome" required placeholder="Seu nome completo">
                    </div>
                    
                    <div class="form-group">
                        <label for="email"> E-mail *</label>
                        <input type="email" id="email" name="email" required placeholder="seu@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="telefone"> Telefone</label>
                        <input type="tel" id="telefone" name="telefone" placeholder="(11) 99999-9999">
                    </div>
                    
                    <div class="form-group">
                        <label for="assunto"> Assunto *</label>
                        <select id="assunto" name="assunto" required>
                            <option value="">Selecione o assunto...</option>
                            <option value="Sugestão"> Sugestão</option>
                            <option value="Reclamação"> Reclamação</option>
                            <option value="Informação"> Informação</option>
                            <option value="Elogio"> Elogio</option>
                            <option value="Orçamento"> Orçamento</option>
                            <option value="Outro"> Outro</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="mensagem"> Mensagem *</label>
                        <textarea id="mensagem" name="mensagem" placeholder="Digite sua mensagem aqui..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-detalhes" style="width: 100%;">
                        <span></span>
                        Enviar Mensagem
                    </button>
                </form>
            </div>
            
            <!-- Informações de Contato e Mapa -->
            <div>
                <div style="background: var(--creme); padding: 2.5rem; border-radius: 20px; box-shadow: 0 4px 16px var(--sombra); margin-bottom: 2rem; border: 2px solid var(--bordo);">
                    <h3 style="color: #000000; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;"> Informações</h3>
                    <div style="display: grid; gap: 1rem;">
                        <p style="display: flex; align-items: center; gap: 0.5rem;">
                            <span></span>
                            <strong>Endereço:</strong> 637 R. São João Clímaco - São Paulo/SP
                        </p>
                        <p style="display: flex; align-items: center; gap: 0.5rem;">
                            <span></span>
                            <strong>Telefone:</strong> (11) 91295-3111 
                        </p>
                        <p style="display: flex; align-items: center; gap: 0.5rem;">
                            <span></span>
                            <strong>E-mail:</strong> dolcevelluto@gmail.com.br
                        </p>
                        <p style="display: flex; align-items: start; gap: 0.5rem;">
                            <span></span>
                            <span>
                                <strong>Horário de Funcionamento:</strong><br>
                                Segunda a Sábado: 10h às 22h<br>
                                Domingo: 14h às 20h
                            </span>
                        </p>
                    </div>
                </div>
                
                <div class="mapa-container">
                    <div class="mapa">
                        <!-- Mapa do Google Maps -->
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3656.112230987188!2d-46.61358892468703!3d-23.598178378769337!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce5bd4664b59e7%3A0x6f44fa2e0b43271!2sR.%20S%C3%A3o%20Jo%C3%A3o%20Cl%C3%ADmaco%2C%20637%20-%20Vila%20Prudente%2C%20S%C3%A3o%20Paulo%20-%20SP%2C%2003155-000!5e0!3m2!1spt-BR!2sbr!4v1700000000000!5m2!1spt-BR!2sbr" 
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>