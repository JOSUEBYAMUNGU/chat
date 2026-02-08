<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Chat | La communication réinventée</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #0a0e17;
            --secondary: #1a1f2e;
            --accent: #00d9ff;
            --accent-glow: rgba(0, 217, 255, 0.4);
            --text: #e0e0e0;
            --text-dim: #8a8fa3;
            --card-bg: rgba(26, 31, 46, 0.7);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--primary);
            color: var(--text);
            overflow-x: hidden;
            min-height: 100vh;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(0, 217, 255, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 80% 70%, rgba(0, 217, 255, 0.05) 0%, transparent 20%);
        }

        .grid-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(var(--secondary) 1px, transparent 1px),
                linear-gradient(90deg, var(--secondary) 1px, transparent 1px);
            background-size: 50px 50px;
            opacity: 0.1;
            z-index: -2;
        }

        .particles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background-color: var(--accent);
            border-radius: 50%;
            opacity: 0.3;
            animation: float 15s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-100px) translateX(100px); }
            50% { transform: translateY(0) translateX(200px); }
            75% { transform: translateY(100px) translateX(100px); }
            100% { transform: translateY(0) translateX(0); }
        }

        .floating-element {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, var(--accent) 0%, transparent 70%);
            opacity: 0.1;
            border-radius: 50%;
            position: fixed;
            top: 10%;
            right: 5%;
            filter: blur(40px);
            z-index: -1;
        }

        .floating-element:nth-child(2) {
            top: 70%;
            left: 5%;
            width: 200px;
            height: 200px;
            opacity: 0.05;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            background-color: rgba(10, 14, 23, 0.9);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent);
            text-shadow: 0 0 10px var(--accent-glow);
            text-decoration: none;
        }

        .logo i {
            font-size: 2.2rem;
            filter: drop-shadow(0 0 5px var(--accent));
        }

        .nav-links {
            display: flex;
            gap: 35px;
        }

        .nav-links a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            position: relative;
            padding: 8px 0;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .header-buttons {
            display: flex;
            gap: 15px;
        }

        .login-btn {
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
            padding: 10px 24px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .login-btn:hover {
            background: rgba(0, 217, 255, 0.1);
        }

        .cta-button {
            background: linear-gradient(90deg, var(--accent), #0099cc);
            color: var(--primary);
            border: none;
            padding: 10px 24px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px var(--accent-glow);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        /* Hero Section */
        .hero {
            display: flex;
            align-items: center;
            padding: 100px 5%;
            max-width: 1400px;
            margin: 0 auto;
            gap: 60px;
        }

        .hero-content {
            flex: 1;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 25px;
            line-height: 1.2;
            background: linear-gradient(to right, #ffffff, var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 15px rgba(0, 217, 255, 0.2);
        }

        .hero p {
            font-size: 1.2rem;
            color: var(--text-dim);
            margin-bottom: 40px;
            line-height: 1.6;
            max-width: 600px;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .hero-preview {
            flex: 1;
            position: relative;
        }

        .chat-preview {
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 2;
        }

        .chat-header-preview {
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chat-header-preview .logo {
            font-size: 1.2rem;
        }

        .chat-messages-preview {
            padding: 20px;
            height: 300px;
            overflow-y: hidden;
        }

        .preview-message {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            opacity: 0;
            animation: messageSlide 0.5s forwards;
        }

        .preview-message:nth-child(1) { animation-delay: 0.5s; }
        .preview-message:nth-child(2) { animation-delay: 1.5s; }
        .preview-message:nth-child(3) { animation-delay: 2.5s; }
        .preview-message:nth-child(4) { animation-delay: 3.5s; }

        @keyframes messageSlide {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .preview-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #0099cc);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .preview-bubble {
            background: rgba(255, 255, 255, 0.05);
            padding: 10px 15px;
            border-radius: 15px;
            max-width: 80%;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .preview-bubble.user {
            background: rgba(0, 217, 255, 0.15);
            border-color: rgba(0, 217, 255, 0.2);
        }

        .chat-input-preview {
            padding: 15px 20px;
            border-top: 1px solid rgba(0, 217, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .input-preview {
            flex: 1;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 217, 255, 0.1);
            border-radius: 20px;
            padding: 10px 15px;
            color: var(--text);
            font-size: 0.9rem;
        }

        .send-preview {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #0099cc);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
        }

        /* Features Section */
        .features {
            padding: 100px 5%;
            background-color: rgba(26, 31, 46, 0.5);
            border-top: 1px solid rgba(0, 217, 255, 0.1);
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--text);
        }

        .section-title span {
            color: var(--accent);
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-dim);
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto 60px;
            line-height: 1.6;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 40px 30px;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 217, 255, 0.05);
            position: relative;
            overflow: hidden;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent);
            box-shadow: 0 10px 30px rgba(0, 217, 255, 0.1);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--accent), transparent);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: rgba(0, 217, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
            color: var(--accent);
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--text);
        }

        .feature-card p {
            color: var(--text-dim);
            line-height: 1.6;
        }

        /* Demo Section */
        .demo {
            padding: 100px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .demo-content {
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .demo-text {
            flex: 1;
        }

        .demo-visual {
            flex: 1;
            position: relative;
        }

        .demo-visual img {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(0, 217, 255, 0.1);
        }

        /* Stats Section */
        .stats {
            padding: 80px 5%;
            background-color: rgba(26, 31, 46, 0.5);
            border-top: 1px solid rgba(0, 217, 255, 0.1);
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 10px;
            text-shadow: 0 0 10px var(--accent-glow);
        }

        .stat-label {
            color: var(--text-dim);
            font-size: 1.1rem;
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 5%;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--text);
        }

        .cta-section p {
            color: var(--text-dim);
            font-size: 1.2rem;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        /* Footer */
        footer {
            padding: 60px 5% 40px;
            background-color: rgba(10, 14, 23, 0.9);
            border-top: 1px solid rgba(0, 217, 255, 0.1);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--accent);
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: var(--text-dim);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--accent);
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--accent);
            color: var(--primary);
            transform: translateY(-5px);
        }

        .copyright {
            text-align: center;
            color: var(--text-dim);
            font-size: 0.9rem;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            width: 100%;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }
            
            .hero p {
                margin: 0 auto 40px;
            }
            
            .demo-content {
                flex-direction: column;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px 5%;
            }

            .nav-links {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-buttons {
                flex-direction: column;
                width: 100%;
                max-width: 300px;
                margin: 30px auto 0;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .floating-element {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Arrière-plan -->
    <div class="grid-background"></div>
    <div class="particles-container" id="particles"></div>
    
    <!-- Éléments flottants -->
    <div class="floating-element"></div>
    <div class="floating-element"></div>

    <!-- Header -->
    <header>
        <a href="#" class="logo">
            <i class="fas fa-comments"></i>
            <span>NEXUS CHAT</span>
        </a>
        
        <nav class="nav-links">
            <a href="#features">Fonctionnalités</a>
            <a href="#demo">Démonstration</a>
            <a href="#stats">Statistiques</a>
            <a href="#pricing">Tarifs</a>
            <a href="#contact">Contact</a>
        </nav>
        
        <div class="header-buttons">
            <a href="index.php?route=login" class="login-btn" id="">
                <i class="fas fa-sign-in-alt"></i>Connexion 
            </a>
            <a href="index.php?route=signup" class="cta-button" id="">
                <i class="fas fa-user-plus"></i> S'inscrire gratuitement
            </a>
        </div>
    </header>

    <!-- Section Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>La communication réinventée pour l'ère numérique</h1>
            <p>Nexus Chat combine technologies de pointe et design futuriste pour créer l'expérience de communication la plus avancée. Rejoignez une nouvelle génération de messagerie intelligente.</p>
            
            <div class="hero-buttons">
                <button class="cta-button" id="heroCta">
                    <i class="fas fa-rocket"></i> Essayer gratuitement
                </button>
                <button class="login-btn" id="videoDemo">
                    <i class="fas fa-play-circle"></i> Voir la démo
                </button>
            </div>
        </div>
        
        <div class="hero-preview">
            <div class="chat-preview">
                <div class="chat-header-preview">
                    <div class="logo">
                        <i class="fas fa-comments"></i>
                        <span>NEXUS</span>
                    </div>
                </div>
                
                <div class="chat-messages-preview">
                    <div class="preview-message">
                        <div class="preview-avatar">AJ</div>
                        <div class="preview-bubble">
                            Salut ! As-tu testé la nouvelle interface ?
                        </div>
                    </div>
                    
                    <div class="preview-message">
                        <div class="preview-avatar">SC</div>
                        <div class="preview-bubble">
                            Oui, les animations sont incroyables !
                        </div>
                    </div>
                    
                    <div class="preview-message">
                        <div class="preview-avatar user">JD</div>
                        <div class="preview-bubble user">
                            Absolument ! L'IA de suggestions est géniale.
                        </div>
                    </div>
                    
                    <div class="preview-message">
                        <div class="preview-avatar">KT</div>
                        <div class="preview-bubble">
                            On se rejoint sur le canal #technologie ?
                        </div>
                    </div>
                </div>
                
                <div class="chat-input-preview">
                    <div class="input-preview">Écrivez votre message...</div>
                    <div class="send-preview">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Features -->
    <section class="features" id="features">
        <h2 class="section-title">Fonctionnalités <span>Révolutionnaires</span></h2>
        <p class="section-subtitle">Découvrez les technologies de pointe qui font de Nexus Chat la plateforme de communication la plus avancée au monde.</p>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <h3>IA Conversationnelle</h3>
                <p>Notre intelligence artificielle analyse le contexte pour suggérer des réponses pertinentes et vous aider à communiquer plus efficacement.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3>Messages en Temps Réel</h3>
                <p>Technologie WebSocket avancée pour une transmission instantanée des messages sans délai perceptible.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Chiffrement Quantique</h3>
                <p>Sécurité de niveau militaire avec chiffrement de bout en bout utilisant des algorithmes post-quantiques.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <h3>Interface Modulaire</h3>
                <p>Personnalisez votre espace de travail avec des modules déplaçables et des thèmes dynamiques.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-vr-cardboard"></i>
                </div>
                <h3>Réalité Virtuelle</h3>
                <p>Discutez dans des espaces virtuels immersifs avec nos salons de discussion en réalité augmentée.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-infinity"></i>
                </div>
                <h3>Intégration Universelle</h3>
                <p>Connectez tous vos outils de travail et réseaux sociaux dans une interface unifiée.</p>
            </div>
        </div>
    </section>

    <!-- Section Demo -->
    <section class="demo" id="demo">
        <h2 class="section-title">Découvrez <span>Nexus Chat</span> en action</h2>
        <p class="section-subtitle">Voyez comment notre plateforme transforme la façon dont les équipes collaborent et communiquent.</p>
        
        <div class="demo-content">
            <div class="demo-text">
                <h3 style="font-size: 1.8rem; margin-bottom: 20px;">Une expérience utilisateur incomparable</h3>
                <p style="margin-bottom: 20px; color: var(--text-dim); line-height: 1.6;">
                    Avec Nexus Chat, chaque interaction est conçue pour être intuitive, fluide et productive. Notre interface s'adapte à votre style de communication.
                </p>
                <ul style="list-style: none; margin-top: 30px;">
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;">
                        <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                        <span>Organisez vos conversations avec nos canaux intelligents</span>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;">
                        <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                        <span>Partagez des fichiers en toute sécurité avec chiffrement de bout en bout</span>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;">
                        <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                        <span>Personnalisez votre interface avec des thèmes dynamiques</span>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 10px;">
                        <i class="fas fa-check-circle" style="color: var(--accent); margin-top: 3px;"></i>
                        <span>Profitez d'appels vidéo HD intégrés avec effets de réalité augmentée</span>
                    </li>
                </ul>
            </div>
            
            <div class="demo-visual">
                <div class="chat-preview" style="height: 400px;">
                    <div class="chat-header-preview">
                        <div class="logo">
                            <i class="fas fa-comments"></i>
                            <span>CANAL #TECHNOLOGIE</span>
                        </div>
                    </div>
                    
                    <div class="chat-messages-preview">
                        <div class="preview-message">
                            <div class="preview-avatar">AJ</div>
                            <div class="preview-bubble">
                                J'ai déployé la nouvelle mise à jour IA. Les performances ont augmenté de 40% !
                            </div>
                        </div>
                        
                        <div class="preview-message">
                            <div class="preview-avatar">SC</div>
                            <div class="preview-bubble">
                                Impressionnant ! L'interface est tellement plus réactive maintenant.
                            </div>
                        </div>
                        
                        <div class="preview-message">
                            <div class="preview-avatar user">JD</div>
                            <div class="preview-bubble user">
                                J'ai remarqué ça aussi. Les suggestions de messages sont incroyablement précises.
                            </div>
                        </div>
                        
                        <div class="preview-message">
                            <div class="preview-avatar">KT</div>
                            <div class="preview-bubble">
                                L'analyse de sentiment fonctionne parfaitement. On peut désormais détecter le ton des conversations.
                            </div>
                        </div>
                    </div>
                    
                    <div class="chat-input-preview">
                        <div class="input-preview">Discutez de la nouvelle mise à jour IA...</div>
                        <div class="send-preview">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Stats -->
    <section class="stats" id="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number" id="stat1">0</div>
                <div class="stat-label">Utilisateurs actifs</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number" id="stat2">0</div>
                <div class="stat-label">Messages par jour</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number" id="stat3">0</div>
                <div class="stat-label">Pays desservis</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number" id="stat4">99.9%</div>
                <div class="stat-label">Temps de fonctionnement</div>
            </div>
        </div>
    </section>

    <!-- Section CTA -->
    <section class="cta-section" id="pricing">
        <h2>Prêt à rejoindre l'avenir de la communication ?</h2>
        <p>Inscrivez-vous gratuitement et découvrez pourquoi des milliers d'équipes font déjà confiance à Nexus Chat pour leurs communications quotidiennes.</p>
        
        <div style="display: flex; gap: 20px; justify-content: center; margin-top: 40px; flex-wrap: wrap;">
            <button class="cta-button" style="padding: 15px 30px; font-size: 1.1rem;" id="finalCta">
                <i class="fas fa-rocket"></i> Commencer gratuitement
            </button>
            <button class="login-btn" style="padding: 15px 30px; font-size: 1.1rem;" id="contactSales">
                <i class="fas fa-headset"></i> Contacter les ventes
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-content">
            <div class="footer-column">
                <h3>Nexus Chat</h3>
                <p style="color: var(--text-dim); margin-bottom: 20px; line-height: 1.6;">
                    La plateforme de communication la plus avancée, conçue pour l'ère numérique.
                </p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                    <a href="#"><i class="fab fa-discord"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Produit</h3>
                <div class="footer-links">
                    <a href="#features">Fonctionnalités</a>
                    <a href="#demo">Démonstration</a>
                    <a href="#pricing">Tarifs</a>
                    <a href="#">Téléchargements</a>
                    <a href="#">Status</a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Entreprise</h3>
                <div class="footer-links">
                    <a href="#">À propos</a>
                    <a href="#">Carrières</a>
                    <a href="#">Blog</a>
                    <a href="#">Presse</a>
                    <a href="#">Partenaires</a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Support</h3>
                <div class="footer-links">
                    <a href="#">Centre d'aide</a>
                    <a href="#">Communauté</a>
                    <a href="#">Contact</a>
                    <a href="#">Confidentialité</a>
                    <a href="#">Conditions</a>
                </div>
            </div>
        </div>
        
        <div class="copyright">
            &copy; 2023 Nexus Chat Technologies. Tous droits réservés.
        </div>
    </footer>

    <script>
        // // Création des particules animées
        // document.addEventListener('DOMContentLoaded', function() {
        //     const particlesContainer = document.getElementById('particles');
        //     const particleCount = 20;
            
        //     for (let i = 0; i < particleCount; i++) {
        //         const particle = document.createElement('div');
        //         particle.classList.add('particle');
                
        //         const size = Math.random() * 4 + 2;
        //         particle.style.width = `${size}px`;
        //         particle.style.height = `${size}px`;
                
        //         particle.style.left = `${Math.random() * 100}vw`;
        //         particle.style.top = `${Math.random() * 100}vh`;
                
        //         particle.style.animationDelay = `${Math.random() * 15}s`;
                
        //         particlesContainer.appendChild(particle);
        //     }
            
        //     // Animation des statistiques
        //     function animateCounter(elementId, finalValue, suffix = '') {
        //         const element = document.getElementById(elementId);
        //         let currentValue = 0;
        //         const increment = finalValue / 100;
        //         const interval = setInterval(() => {
        //             currentValue += increment;
        //             if (currentValue >= finalValue) {
        //                 currentValue = finalValue;
        //                 clearInterval(interval);
        //             }
        //             element.textContent = Math.floor(currentValue) + suffix;
        //         }, 20);
        //     }
            
        //     // Déclencher l'animation des statistiques quand elles deviennent visibles
        //     const statsSection = document.querySelector('.stats');
        //     const observer = new IntersectionObserver((entries) => {
        //         entries.forEach(entry => {
        //             if (entry.isIntersecting) {
        //                 animateCounter('stat1', 25000, '+');
        //                 animateCounter('stat2', 1200000, '+');
        //                 animateCounter('stat3', 150);
        //                 observer.unobserve(entry.target);
        //             }
        //         });
        //     }, { threshold: 0.5 });
            
        //     observer.observe(statsSection);
            
        //     // Gestion des boutons CTA
        //     const ctaButtons = ['heroCta', 'signupBtn', 'finalCta'];
        //     ctaButtons.forEach(btnId => {
        //         const button = document.getElementById(btnId);
        //         if (button) {
        //             button.addEventListener('click', function() {
        //                 // Simulation d'inscription
        //                 const userEmail = prompt("Entrez votre adresse email pour commencer l'essai gratuit:");
        //                 if (userEmail) {
        //                     alert(`Merci ${userEmail}! Votre compte d'essai gratuit a été créé. Vous allez être redirigé vers l'interface de chat.`);
        //                     // Redirection vers l'interface de chat (simulée)
        //                     // window.location.href = "chat-interface.html";
        //                 }
        //             });
        //         }
        //     });
            
        //     // Gestion du bouton de connexion
        //     const loginButtons = ['loginBtn'];
        //     loginButtons.forEach(btnId => {
        //         const button = document.getElementById(btnId);
        //         if (button) {
        //             button.addEventListener('click', function() {
        //                 alert("Fonctionnalité de connexion. Dans une version complète, vous seriez redirigé vers la page de connexion.");
        //             });
        //         }
        //     });
            
        //     // Gestion du bouton de démo vidéo
        //     const videoDemoBtn = document.getElementById('videoDemo');
        //     if (videoDemoBtn) {
        //         videoDemoBtn.addEventListener('click', function() {
        //             alert("🎥 Lancement de la démo vidéo de Nexus Chat...");
        //         });
        //     }
            
        //     // Gestion du bouton contact sales
        //     const contactSalesBtn = document.getElementById('contactSales');
        //     if (contactSalesBtn) {
        //         contactSalesBtn.addEventListener('click', function() {
        //             alert("📞 Vous allez être mis en relation avec notre équipe commerciale. Merci pour votre intérêt!");
        //         });
        //     }
            
        //     // Animation des messages dans le preview
        //     const previewMessages = document.querySelectorAll('.preview-message');
        //     previewMessages.forEach((msg, index) => {
        //         // L'animation CSS s'occupe déjà du délai
        //     });
            
        //     // Simulation de messages en temps réel dans le preview
        //     setInterval(() => {
        //         const messagesContainer = document.querySelector('.chat-messages-preview');
        //         const newMessage = document.createElement('div');
        //         newMessage.className = 'preview-message';
                
        //         const avatars = ['AJ', 'SC', 'KT', 'MR'];
        //         const messages = [
        //             "Quelqu'un a testé la nouvelle fonctionnalité de traduction?",
        //             "La réunion est à 15h dans le salon virtuel #3",
        //             "J'ai partagé les derniers rapports d'analyse",
        //             "L'API est maintenant disponible en version beta"
        //         ];
                
        //         const randomAvatar = avatars[Math.floor(Math.random() * avatars.length)];
        //         const randomMessage = messages[Math.floor(Math.random() * messages.length)];
                
        //         newMessage.innerHTML = `
        //             <div class="preview-avatar">${randomAvatar}</div>
        //             <div class="preview-bubble">${randomMessage}</div>
        //         `;
                
        //         newMessage.style.opacity = '0';
        //         newMessage.style.transform = 'translateY(20px)';
                
        //         messagesContainer.appendChild(newMessage);
                
        //         // Animation d'apparition
        //         setTimeout(() => {
        //             newMessage.style.transition = 'opacity 0.5s, transform 0.5s';
        //             newMessage.style.opacity = '1';
        //             newMessage.style.transform = 'translateY(0)';
        //         }, 10);
                
        //         // Limiter le nombre de messages affichés
        //         const allMessages = messagesContainer.querySelectorAll('.preview-message');
        //         if (allMessages.length > 6) {
        //             messagesContainer.removeChild(allMessages[0]);
        //         }
        //     }, 8000);
        // });
    </script>
</body>
</html>