// =========================================
// GELATO DELÍCIA - JavaScript Principal
// =========================================

// Funções principais organizadas por categoria

// ========== ACESSIBILIDADE ==========
function initAccessibility() {
    // Atalhos de teclado
    document.addEventListener('keydown', function(e) {
        // Alt+M - conteúdo principal
        if ((e.key === 'm' || e.key === 'M') && e.altKey) {
            e.preventDefault();
            document.getElementById('main-content').focus();
        }

        // Alt+1 - início
        if (e.key === '1' && e.altKey) {
            window.location.href = 'index.php';
        }

        // Alt+2 - empresa
        if (e.key === '2' && e.altKey) {
            window.location.href = 'empresa.php';
        }

        // Alt+3 - contato
        if (e.key === '3' && e.altKey) {
            window.location.href = 'contato.php';
        }
    });

    // Melhorar foco para elementos interativos
    const interactiveElements = document.querySelectorAll('a, button, input, select, textarea');
    interactiveElements.forEach(el => {
        el.addEventListener('focus', function() {
            this.style.outline = '2px solid #3EB489';
            this.style.outlineOffset = '2px';
        });

        el.addEventListener('blur', function() {
            this.style.outline = '';
            this.style.outlineOffset = '';
        });
    });
}

// ========== FORMULÁRIO ==========
function initFormValidation() {
    const formContato = document.querySelector('form');
    if(formContato) {
        formContato.addEventListener('submit', function(e) {
            const nome = document.getElementById('nome');
            const email = document.getElementById('email');
            const assunto = document.getElementById('assunto');
            const mensagem = document.getElementById('mensagem');

            let valid = true;

            // Reset erros anteriores
            document.querySelectorAll('.error').forEach(el => el.remove());
            document.querySelectorAll('input, select, textarea').forEach(el => {
                el.style.borderColor = '';
            });

            if(!nome.value.trim()) {
                showError(nome, 'Por favor, digite seu nome');
                valid = false;
            }

            if(!email.value.trim() || !isValidEmail(email.value)) {
                showError(email, 'Por favor, digite um e-mail válido');
                valid = false;
            }

            if(!assunto.value) {
                showError(assunto, 'Por favor, selecione um assunto');
                valid = false;
            }

            if(!mensagem.value.trim()) {
                showError(mensagem, 'Por favor, digite sua mensagem');
                valid = false;
            }

            if(!valid) {
                e.preventDefault();

                // Scroll para o primeiro erro
                const primeiroErro = document.querySelector('.error');
                if(primeiroErro) {
                    primeiroErro.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    }
}

function showError(input, message) {
    const errorElement = document.createElement('div');
    errorElement.className = 'error';
    errorElement.style.color = '#dc3545';
    errorElement.style.fontSize = '0.875rem';
    errorElement.style.marginTop = '0.5rem';
    errorElement.style.fontWeight = '500';
    errorElement.innerHTML = `⚠️ ${message}`;

    input.parentNode.appendChild(errorElement);
    input.style.borderColor = '#dc3545';
    input.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.1)';
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Máscara para telefone
function initPhoneMask() {
    const telefoneInput = document.getElementById('telefone');
    if(telefoneInput) {
        telefoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');

            if(value.length <= 11) {
                if(value.length <= 2) {
                    value = value.replace(/^(\d{0,2})/, '($1');
                } else if(value.length <= 6) {
                    value = value.replace(/^(\d{2})(\d{0,4})/, '($1) $2');
                } else if(value.length <= 10) {
                    value = value.replace(/^(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
                } else {
                    value = value.replace(/^(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
                }

                e.target.value = value;
            }
        });
    }
}

// ========== RECEITAS ==========
function initRecipes() {
    const carregarReceitasBtn = document.getElementById('carregar-receitas');
    const receitasContainer = document.getElementById('receitas-container');

    if(carregarReceitasBtn) {
        carregarReceitasBtn.addEventListener('click', async function() {
            try {
                carregarReceitasBtn.innerHTML = '⏳ Carregando...';
                carregarReceitasBtn.disabled = true;

                const novasReceitas = await simularAPIDeReceitas();

                novasReceitas.forEach(receita => {
                    const receitaCard = document.createElement('div');
                    receitaCard.className = 'receita-card';
                    receitaCard.style.opacity = '0';
                    receitaCard.style.transform = 'translateY(20px)';

                    receitaCard.innerHTML = `
                        <h4>${receita.icone} ${receita.titulo}</h4>
                        <p><strong>Ingredientes:</strong> ${receita.ingredientes}</p>
                        <p><strong>Modo de Preparo:</strong> ${receita.preparo}</p>
                    `;

                    receitasContainer.appendChild(receitaCard);

                    // Animação de entrada
                    setTimeout(() => {
                        receitaCard.style.transition = 'all 0.5s ease';
                        receitaCard.style.opacity = '1';
                        receitaCard.style.transform = 'translateY(0)';
                    }, 100);
                });

                carregarReceitasBtn.innerHTML = '✅ Receitas Carregadas!';
                setTimeout(() => {
                    carregarReceitasBtn.innerHTML = '🔄 Carregar Mais Receitas';
                    carregarReceitasBtn.disabled = false;
                }, 2000);

            } catch (error) {
                console.error('Erro ao carregar receitas:', error);
                carregarReceitasBtn.innerHTML = '❌ Erro ao Carregar';
                carregarReceitasBtn.disabled = false;
            }
        });
    }
}

async function simularAPIDeReceitas() {
    // Simula delay de rede
    await new Promise(resolve => setTimeout(resolve, 1500));

    return [
        {
            icone: '🍓',
            titulo: 'Sorvete de Morango com Iogurte',
            ingredientes: '2 xícaras de morangos frescos, 1 xícara de iogurte grego, 1/2 xícara de mel, 1 colher de chá de essência de baunilha',
            preparo: 'Bata todos os ingredientes no liquidificador até ficar homogêneo. Leve ao congelador por 2 horas, mexa bem e volte ao congelador por mais 4 horas.'
        },
        {
            icone: '🥥',
            titulo: 'Gelato de Coco Cremoso',
            ingredientes: '400ml de leite de coco, 200ml de creme de leite, 3/4 xícara de açúcar de coco, 1 xícara de coco ralado sem açúcar',
            preparo: 'Misture todos os ingredientes em uma panela e aqueça em fogo baixo até dissolver o açúcar. Deixe esfriar e bata na sorveteira por 25 minutos.'
        },
        {
            icone: '🍋',
            titulo: 'Sorbet de Limão Siciliano',
            ingredientes: '1 xícara de suco de limão fresco, 3/4 xícara de açúcar, 1 xícara de água, raspas de 2 limões',
            preparo: 'Ferva a água com o açúcar para fazer uma calda. Espere esfriar e misture com o suco e raspas de limão. Leve ao congelador e mexa a cada 30 minutos por 3 horas.'
        }
    ];
}

// ========== SCROLL E ANIMAÇÕES ==========
function initScrollEffects() {
    // Scroll suave para links internos
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Intersection Observer para animações na rolagem
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observar elementos para animação
    document.querySelectorAll('.produto-card, .receita-card, .form-container').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
}

// ========== HEADER SCROLL EFFECT ==========
function initHeaderScroll() {
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const header = document.querySelector('header');

        // Header mantém o mesmo background - SEM FADE
        if(header) {
            header.style.background = 'linear-gradient(135deg, #98FF98, #3EB489)';
            header.style.boxShadow = '0 4px 20px var(--sombra)';
        }
    });
}

// ========== MODAL E PRODUTOS ==========
function initModal() {
    // Fechar modal ao clicar no X
    document.querySelector('.fechar-modal').addEventListener('click', fecharModal);

    // Fechar modal ao clicar fora
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('modal-sorvete');
        if (event.target === modal) {
            fecharModal();
        }
    });

    // Fechar modal com ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            fecharModal();
        }
    });
}

function fecharModal() {
    const modal = document.getElementById('modal-sorvete');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Dados dos sorvetes
const sorvetesData = {
    1: {
        nome: "Chocolate Belga",
        descricao: "Nosso clássico gelato de chocolate belga 70% cacau, cremoso e intenso.",
        preco: "R$ 14,90",
        categoria: "classicos",
        imagem: "img/chocobelga.jpg",
        receita: {
            ingredientes: "200g chocolate belga 70%, 2 xícaras de creme de leite fresco, 1 xícara de leite integral, 3/4 xícara de açúcar, 6 gemas, 1 colher de chá de essência de baunilha",
            preparo: "Derreta o chocolate em banho-maria. Aqueça o leite com a baunilha. Misture as gemas com açúcar e incorpore ao leite morno. Adicione o chocolate derretido e o creme de leite. Cozinhe em banho-maria até engrossar. Deixe esfriar completamente e bata na sorveteira por 25 minutos."
        }
    },
    2: {
        nome: "Morango Silvestre",
        descricao: "Gelato cremoso com morangos orgânicos selecionados e baunilha natural madagascar.",
        preco: "R$ 13,90",
        categoria: "classicos",
        imagem: "",
        receita: {
            ingredientes: "3 xícaras de morangos frescos, 1 xícara de creme de leite, 1/2 xícara de açúcar, 1 colher de sopa de suco de limão, 1 fava de baunilha",
            preparo: "Pure os morangos com o suco de limão. Raspe as sementes da fava de baunilha. Misture todos os ingredientes e leve à geladeira por 1 hora. Bata na sorveteira por 20 minutos até obter textura cremosa."
        }
    },
    3: {
        nome: "Pistache Italiano",
        descricao: "Pistache siciliano torrado com uma pitada de sal marinho, cremoso e aromático.",
        preco: "R$ 16,90",
        categoria: "especiais",
        imagem: "",
        receita: {
            ingredientes: "1 xícara de pistache siciliano descascado, 2 xícaras de leite, 1 xícara de creme de leite, 3/4 xícara de açúcar, 4 gemas, 1/2 colher de chá de sal marinho",
            preparo: "Toaste os pistaches no forno por 8 minutos. Bata no processador até formar uma pasta. Aqueça o leite com a pasta de pistache. Misture gemas e açúcar, incorpore ao leite morno. Adicione creme de leite e sal. Cozinhe até engrossar. Esfrie e bata na sorveteira."
        }
    },
    4: {
        nome: "Lavanda & Mel",
        descricao: "Combinação delicada de flor de lavanda orgânica com mel silvestre.",
        preco: "R$ 17,90",
        categoria: "especiais",
        imagem: "",
        receita: {
            ingredientes: "2 colheres de sopa de flores de lavanda secas, 1/2 xícara de mel silvestre, 2 xícaras de creme de leite, 1 xícara de leite, 4 gemas",
            preparo: "Infunda a lavanda no leite aquecido por 15 minutos. Coe. Misture as gemas com o mel. Incorpore ao leite aromatizado. Adicione o creme de leite. Cozinhe em fogo baixo até engrossar. Esfrie completamente e bata na sorveteira."
        }
    },
    5: {
        nome: "Coco Cremoso",
        descricao: "Gelato vegano de leite de coco com coco ralado fresco, cremoso e natural.",
        preco: "R$ 15,90",
        categoria: "veganos",
        imagem: "",
        receita: {
            ingredientes: "400ml leite de coco, 200ml creme de coco, 1/2 xícara de açúcar de coco, 1 xícara de coco ralado sem açúcar, 1 colher de chá de essência de baunilha",
            preparo: "Misture todos os ingredientes em uma panela e aqueça em fogo baixo até dissolver o açúcar. Deixe esfriar completamente. Bata na sorveteira por 25 minutos até ficar cremoso. Adicione o coco ralado nos últimos 5 minutos."
        }
    },
    6: {
        nome: "Limão Siciliano",
        descricao: "Sorbet refrescante de limão siciliano com raspas frescas, leve e cítrico.",
        preco: "R$ 12,90",
        categoria: "veganos",
        imagem: "",
        receita: {
            ingredientes: "1 xícara de suco de limão siciliano fresco, 3/4 xícara de açúcar orgânico, 1 xícara de água, raspas de 2 limões, 1 clara de ovo (opcional para mais cremosidade)",
            preparo: "Ferva a água com o açúcar para fazer uma calda. Espere esfriar completamente. Misture com o suco e raspas de limão. Se usar clara, bata em neve e incorpore delicadamente. Leve ao congelador e mexa a cada 30 minutos por 4 horas."
        }
    }
};

function abrirDetalhes(sorveteId) {
    const sorvete = sorvetesData[sorveteId];
    const modal = document.getElementById('modal-sorvete');

    if (sorvete) {
        // Preencher dados do modal
        document.getElementById('modal-titulo').textContent = sorvete.nome;
        document.getElementById('modal-descricao').textContent = sorvete.descricao;
        document.getElementById('modal-preco').textContent = sorvete.preco;

        // Preencher receita
        const receitaHtml = `
            <p><strong> Ingredientes:</strong> ${sorvete.receita.ingredientes}</p>
            <p><strong> Modo de Preparo:</strong> ${sorvete.receita.preparo}</p>
            <p style="margin-top: 1rem; font-style: italic; color: var(--bordo);">
                 Tempo de preparo: ~40 minutos + 4-6 horas de congelamento
            </p>
        `;
        document.getElementById('modal-receita').innerHTML = receitaHtml;

        // Mostrar modal
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
}

function getEmojiByCategoria(categoria) {
    const emojis = {
        'classicos': '🍫',
        'especiais': '🌟',
        'veganos': '🌱'
    };
    return emojis[categoria] || '🍦';
}

// ========== FILTROS ==========
function initFilters() {
    document.querySelectorAll('.btn-filtro').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remover active de todos
            document.querySelectorAll('.btn-filtro').forEach(b => b.classList.remove('active'));
            // Adicionar active no clicado
            this.classList.add('active');

            const categoria = this.dataset.categoria;
            filtrarProdutos(categoria);
        });
    });

    // Inicializar filtros
    filtrarProdutos('todos');
}

function filtrarProdutos(categoria) {
    const produtos = document.querySelectorAll('.produto-card');

    produtos.forEach(produto => {
        if (categoria === 'todos' || produto.dataset.categoria === categoria) {
            produto.style.display = 'block';
            setTimeout(() => {
                produto.style.opacity = '1';
                produto.style.transform = 'translateY(0)';
            }, 100);
        } else {
            produto.style.opacity = '0';
            produto.style.transform = 'translateY(20px)';
            setTimeout(() => {
                produto.style.display = 'none';
            }, 300);
        }
    });
}

// ========== UTILITÁRIOS ==========
function initVisitCounter() {
    if(localStorage.getItem('visitas')) {
        let visitas = parseInt(localStorage.getItem('visitas')) + 1;
        localStorage.setItem('visitas', visitas);
    } else {
        localStorage.setItem('visitas', '1');
    }

    console.log(`🎉 Bem-vindo à Gelato Delícia! Esta é sua visita número ${localStorage.getItem('visitas')}`);
}

function mostrarNotificacao(mensagem, tipo = 'sucesso') {
    const notificacao = document.createElement('div');
    notificacao.className = `notificacao ${tipo}`;
    notificacao.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    `;

    if(tipo === 'sucesso') {
        notificacao.style.background = 'var(--bordo)';
        notificacao.innerHTML = `✅ ${mensagem}`;
    } else {
        notificacao.style.background = '#dc3545';
        notificacao.innerHTML = `❌ ${mensagem}`;
    }

    document.body.appendChild(notificacao);

    // Animação de entrada
    setTimeout(() => {
        notificacao.style.transform = 'translateX(0)';
    }, 100);

    // Remover após 5 segundos
    setTimeout(() => {
        notificacao.style.transform = 'translateX(400px)';
        setTimeout(() => {
            if(notificacao.parentNode) {
                notificacao.parentNode.removeChild(notificacao);
            }
        }, 300);
    }, 5000);
}

// ========== INICIALIZAÇÃO ==========
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar todas as funcionalidades
    initAccessibility();
    initFormValidation();
    initPhoneMask();
    initRecipes();
    initScrollEffects();
    initModal();
    initFilters();
    initVisitCounter();

    // Inicializar header scroll (fora do DOMContentLoaded pois precisa do window)
    initHeaderScroll();
});
