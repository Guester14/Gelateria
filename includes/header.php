<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="css/style.css" />
    <script src="js/script-new.js" defer></script>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        body {
            background: #FDFBD4;
            min-height: 100vh;
            padding-top: 140px; /* Compensa a altura da navbar aumentada */
        }

        /* NAVBAR */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: #FDFBD4;
            padding: 2rem 4rem;
            box-shadow: 0 6px 30px rgba(0,0,0,0.25);
            z-index: 1000;
            height: 140px;
            overflow: visible; /* permite o SVG "sair" para baixo */
        }

        /* SVG derretido posicionado abaixo da navbar */
        .navbar .melt-svg {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            height: 30px; /* controla a altura do efeito derretido */
            display: block;
            pointer-events: none;
            z-index: 999; /* abaixo do conteúdo da navbar, mas acima do resto da página */
            filter: drop-shadow(0 8px 18px rgba(0,0,0,0.12)); /* sombra sutil */
        }

        .nav-container {
            max-width: 1600px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 100%;
            position: relative; /* garante que o conteúdo fique acima do SVG */
            z-index: 1001;
        }

        .logo-container { display:flex; align-items:center; gap:2rem; }

        .logo-img {
            width:300px; height:250px; object-fit:contain;
            border-radius:50%; padding:8px;
            background: #fff0;
        }

        .brand {
            font-size:2.8rem; font-weight:bold; color:#3EB489;
            text-shadow:2px 2px 4px rgba(0,0,0,0.1);
        }

        .nav-links { display:flex; list-style:none; gap:3rem; }

        .nav-links a {
            color:#3EB489; text-decoration:none; font-weight:700;
            font-size:1.4rem; padding:1rem 1.8rem; border-radius:30px;
            transition: all 0.25s ease; position:relative; border:2px solid transparent;
            background: transparent;
        }

        .nav-links a:hover {
            background: #3EB489; color: #FDFBD4; transform: translateY(-4px);
            box-shadow: 0 8px 25px #98FF98; border: 2px solid #98FF98;
        }

        .nav-links a::after {
            content: ""; position:absolute; bottom:-12px; left:15%; width:70%; height:4px;
            background:#FF6B6B; transform: scaleX(0); transition: transform .25s ease; border-radius:2px;
        }

        .nav-links a:hover::after { transform: scaleX(1); }

        /* brilho sutil */
        .navbar::before {
            content: ""; position:absolute; top:0; left:0; width:100%; height:100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.35), transparent);
            pointer-events:none; z-index:1002;
        }

        .content { padding:2rem; color:white; text-align:center; }
        .content h1 { font-size:3rem; margin-bottom:2rem; }

        /* RESPONSIVO */
        @media (max-width:1024px) {
            .navbar { padding:1.5rem 2rem; height:120px; }
            .logo-img { width:70px; height:70px; }
            .brand { font-size:2.2rem; }
            .nav-links a { font-size:1.2rem; padding:.8rem 1.4rem; }
            .navbar .melt-svg { height:100px; }
            body { padding-top:120px; }
        }

        @media (max-width:768px) {
            .navbar { padding:1rem 1.5rem; height:100px; }
            .nav-links { gap:1.5rem; }
            .nav-links a { font-size:1.1rem; padding:.6rem 1rem; }
            .brand { font-size:1.8rem; }
            .logo-img { width:60px; height:60px; }
            .logo-container { gap:1rem; }
            .navbar .melt-svg { height:80px; }
            body { padding-top:100px; }
        }
    </style>
</head>
<body>
    <nav class="navbar" aria-label="Barra de navegação">
        <div class="nav-container">
            <div class="logo-container">
                <img src="Empresa/img/dpng.png" alt="Logo" class="logo-img" />
            </div>

            <ul class="nav-links" role="menubar" aria-label="Navegação principal">
                <li role="none"><a role="menuitem" href="index.php">Início</a></li>
                <li role="none"><a role="menuitem" href="Empresa/Empresa.html">Empresa</a></li>
                <li role="none"><a role="menuitem" href="produtos.php">Produtos</a></li>
                <li role="none"><a role="menuitem" href="contato.php">Contato</a></li>
            </ul>
        </div>

        <!-- SVG que cria a borda derretida. Edite o "d" do path para ajustar as curvas -->
       <svg class="melt-svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
    <path d="M0,120 
             C150,40 250,160 350,70 
             C450,-10 550,130 650,50 
             C750,-20 850,140 950,60 
             C1050,0 1120,100 1200,20 
             L1200,0 L0,0 Z" 
          fill="#FDFBD4"/>
</svg>

    </nav>

</body>
</html>
