<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Nexus Chat</title>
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
            --success: #00ff88;
            --error: #ff5555;
            --warning: #ffaa00;
        }

        body {
            background-color: var(--primary);
            color: var(--text);
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        .back-home {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .back-home:hover {
            color: var(--accent);
        }

        .main-container {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
            padding: 40px 5%;
        }

        .login-card {
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .login-header {
            padding: 40px 40px 20px;
            text-align: center;
            background: rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
        }

        .login-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            background: linear-gradient(to right, #ffffff, var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 15px rgba(0, 217, 255, 0.2);
        }

        .login-header p {
            color: var(--text-dim);
            font-size: 1.1rem;
        }

        .login-form {
            padding: 40px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--accent);
            font-size: 0.9rem;
        }

        .form-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 217, 255, 0.1);
            border-radius: 8px;
            padding: 15px;
            color: var(--text);
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 10px var(--accent-glow);
        }

        .form-input::placeholder {
            color: var(--text-dim);
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-dim);
            cursor: pointer;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .toggle-password:hover {
            color: var(--accent);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-checkbox {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(0, 217, 255, 0.3);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .remember-checkbox.checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .remember-checkbox.checked::after {
            content: '✓';
            color: var(--primary);
            font-weight: bold;
            font-size: 0.8rem;
        }

        .remember-label {
            color: var(--text-dim);
            font-size: 0.9rem;
            cursor: pointer;
        }

        .forgot-password {
            color: var(--accent);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .submit-button {
            background: linear-gradient(90deg, var(--accent), #0099cc);
            color: var(--primary);
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px var(--accent-glow);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .submit-button:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .submit-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
            color: var(--text-dim);
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(0, 217, 255, 0.1);
        }

        .divider span {
            padding: 0 15px;
            font-size: 0.9rem;
        }

        .social-login {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }

        .social-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px;
            border-radius: 8px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .social-button:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .social-button.google {
            color: #fff;
        }

        .social-button.github {
            color: #fff;
        }

        .register-redirect {
            text-align: center;
            margin-top: 20px;
            color: var(--text-dim);
        }

        .register-link {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        .form-error {
            color: var(--error);
            font-size: 0.9rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
            opacity: 0;
            height: 0;
            transition: all 0.3s ease;
        }

        .form-error.show {
            opacity: 1;
            height: auto;
        }

        .login-success {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--card-bg);
            border: 1px solid var(--success);
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            z-index: 1000;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            display: none;
        }

        .login-success.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translate(-50%, -60%); }
            to { opacity: 1; transform: translate(-50%, -50%); }
        }

        .success-icon {
            font-size: 4rem;
            color: var(--success);
            margin-bottom: 20px;
        }

        .login-success h2 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--text);
        }

        .login-success p {
            color: var(--text-dim);
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .continue-button {
            background: linear-gradient(90deg, var(--accent), #0099cc);
            color: var(--primary);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px var(--accent-glow);
        }

        .continue-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .demo-accounts {
            margin-top: 25px;
            padding: 20px;
            background: rgba(0, 217, 255, 0.05);
            border-radius: 10px;
            border: 1px solid rgba(0, 217, 255, 0.1);
        }

        .demo-accounts h3 {
            font-size: 1rem;
            color: var(--accent);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .demo-accounts h3 i {
            font-size: 0.9rem;
        }

        .demo-account {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .demo-account:last-child {
            border-bottom: none;
        }

        .demo-info {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .demo-email {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .demo-password {
            font-size: 0.8rem;
            color: var(--text-dim);
            font-family: monospace;
        }

        .demo-copy {
            background: rgba(0, 217, 255, 0.1);
            border: none;
            color: var(--accent);
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .demo-copy:hover {
            background: rgba(0, 217, 255, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-header {
                padding: 30px 20px 15px;
            }
            
            .login-header h1 {
                font-size: 2rem;
            }
            
            .login-form {
                padding: 30px 20px;
            }
            
            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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
        <a href="index.html" class="logo">
            <i class="fas fa-comments"></i>
            <span>NEXUS CHAT</span>
        </a>
        
        <a href="index.php?route=home" class="back-home">
            <i class="fas fa-arrow-left"></i>
            <span>Retour à l'accueil</span>
        </a>
    </header>

    <!-- Contenu principal -->
    <div class="main-container">
        <div class="login-card">
            <div class="login-header">
                <h1>Connexion</h1>
                <p>Accédez à votre compte Nexus Chat</p>
            </div>
            
            <form class="login-form" id="loginForm" method="post">
                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i>
                        Adresse email
                    </label>
                    <input type="email" class="form-input" id="email" name="email" placeholder="exemple@nexus.chat">
                    <div class="form-error" id="emailError">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= @$error?>
                    </div>
                </div>
                
                <!-- Mot de passe -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Mot de passe
                    </label>
                    <div class="password-container">
                        <input type="password" class="form-input" id="password" name="password" placeholder="Votre mot de passe">
                        <button type="button" class="toggle-password" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="form-error" id="passwordError">
                        <i class="fas fa-exclamation-circle"></i>
                        Le mot de passe doit contenir au moins 6 caractères
                    </div>
                </div>
                
                <!-- Options -->
                <div class="form-options">
                    <div class="remember-me" id="rememberMe">
                        <div class="remember-checkbox" id="rememberCheckbox"></div>
                        <span class="remember-label">Se souvenir de moi</span>
                    </div>
                    
                    <a href="forgot-password.html" class="forgot-password">
                        Mot de passe oublié ?
                    </a>
                </div>
                
                <!-- Bouton de connexion -->
                <button type="submit" class="submit-button" id="" name="submit">
                    <i class="fas fa-sign-in-alt"></i>
                    Se connecter
                </button>
                
                <!-- Séparateur -->
                <div class="divider">
                    <span>Ou continuer avec</span>
                </div>
                
                <!-- Connexion sociale -->
                <div class="social-login">
                    <button type="button" class="social-button google" id="googleLogin">
                        <i class="fab fa-google"></i>
                        Continuer avec Google
                    </button>
                    
                    <button type="button" class="social-button github" id="githubLogin">
                        <i class="fab fa-github"></i>
                        Continuer avec GitHub
                    </button>
                </div>
                
                <!-- Comptes de démonstration -->
                <div class="demo-accounts">
                    <h3>
                        <i class="fas fa-vial"></i>
                        Comptes de démonstration
                    </h3>
                    
                    <div class="demo-account">
                        <div class="demo-info">
                            <span class="demo-email">demo.user@nexus.chat</span>
                            <span class="demo-password">Demo123!</span>
                        </div>
                        <button type="button" class="demo-copy" data-email="demo.user@nexus.chat" data-password="Demo123!">
                            <i class="fas fa-copy"></i> Utiliser
                        </button>
                    </div>
                    
                    <div class="demo-account">
                        <div class="demo-info">
                            <span class="demo-email">test.account@nexus.chat</span>
                            <span class="demo-password">Test456!</span>
                        </div>
                        <button type="button" class="demo-copy" data-email="test.account@nexus.chat" data-password="Test456!">
                            <i class="fas fa-copy"></i> Utiliser
                        </button>
                    </div>
                </div>
                
                <!-- Lien d'inscription -->
                <div class="register-redirect">
                    Pas encore de compte ? 
                    <a href="index.php?route=signup" class="register-link">Créer un compte</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Message de succès (caché par défaut) -->
    <div class="login-success" id="loginSuccess">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h2>Connexion réussie !</h2>
        <p>Bienvenue de retour sur Nexus Chat, <span id="welcomeUserName"></span> ! Vous allez être redirigé vers votre espace personnel.</p>
        <button class="continue-button" id="continueButton">Accéder à mon compte</button>
    </div>

    <script>
        // // Création des particules animées
        // document.addEventListener('DOMContentLoaded', function() {
        //     const particlesContainer = document.getElementById('particles');
        //     const particleCount = 15;
            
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
            
        //     // Références aux éléments du formulaire
        //     const form = document.getElementById('loginForm');
        //     const emailInput = document.getElementById('email');
        //     const passwordInput = document.getElementById('password');
        //     const togglePassword = document.getElementById('togglePassword');
        //     const rememberCheckbox = document.getElementById('rememberCheckbox');
        //     const rememberMe = document.getElementById('rememberMe');
        //     const submitButton = document.getElementById('submitButton');
            
        //     // Références aux messages d'erreur
        //     const emailError = document.getElementById('emailError');
        //     const passwordError = document.getElementById('passwordError');
            
        //     // Gestion de l'affichage du mot de passe
        //     let passwordVisible = false;
            
        //     togglePassword.addEventListener('click', function() {
        //         passwordVisible = !passwordVisible;
                
        //         if (passwordVisible) {
        //             passwordInput.type = 'text';
        //             this.innerHTML = '<i class="fas fa-eye-slash"></i>';
        //         } else {
        //             passwordInput.type = 'password';
        //             this.innerHTML = '<i class="fas fa-eye"></i>';
        //         }
        //     });
            
        //     // Gestion du "Se souvenir de moi"
        //     rememberMe.addEventListener('click', function() {
        //         rememberCheckbox.classList.toggle('checked');
                
        //         // Sauvegarder la préférence
        //         if (rememberCheckbox.classList.contains('checked')) {
        //             localStorage.setItem('rememberMe', 'true');
        //         } else {
        //             localStorage.setItem('rememberMe', 'false');
        //         }
        //     });
            
        //     // Charger la préférence "Se souvenir de moi"
        //     const savedRememberMe = localStorage.getItem('rememberMe');
        //     if (savedRememberMe === 'true') {
        //         rememberCheckbox.classList.add('checked');
        //     }
            
        //     // Charger les informations de connexion sauvegardées
        //     const savedEmail = localStorage.getItem('savedEmail');
        //     if (savedEmail && savedRememberMe === 'true') {
        //         emailInput.value = savedEmail;
        //     }
            
        //     // Validation en temps réel
        //     emailInput.addEventListener('input', function() {
        //         validateEmail();
        //         validateForm();
        //     });
            
        //     passwordInput.addEventListener('input', function() {
        //         validatePassword();
        //         validateForm();
        //     });
            
        //     // Fonctions de validation
        //     function validateEmail() {
        //         const value = emailInput.value.trim();
        //         const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        //         const isValid = emailRegex.test(value);
                
        //         if (isValid || value.length === 0) {
        //             emailInput.style.borderColor = 'rgba(0, 217, 255, 0.1)';
        //             emailError.classList.remove('show');
        //         } else {
        //             emailInput.style.borderColor = 'var(--error)';
        //             emailError.classList.add('show');
        //         }
                
        //         return isValid;
        //     }
            
        //     function validatePassword() {
        //         const value = passwordInput.value;
        //         const isValid = value.length >= 6;
                
        //         if (isValid || value.length === 0) {
        //             passwordInput.style.borderColor = 'rgba(0, 217, 255, 0.1)';
        //             passwordError.classList.remove('show');
        //         } else {
        //             passwordInput.style.borderColor = 'var(--error)';
        //             passwordError.classList.add('show');
        //         }
                
        //         return isValid;
        //     }
            
        //     function validateForm() {
        //         const isEmailValid = validateEmail();
        //         const isPasswordValid = validatePassword();
                
        //         // Activer/désactiver le bouton de connexion
        //         if (isEmailValid && isPasswordValid && 
        //             emailInput.value.trim().length > 0 && 
        //             passwordInput.value.length > 0) {
        //             submitButton.disabled = false;
        //         } else {
        //             submitButton.disabled = true;
        //         }
        //     }
            
        //     // Gestion de la soumission du formulaire
        //     form.addEventListener('submit', function(event) {
        //         event.preventDefault();
                
        //         // Valider une dernière fois
        //         validateForm();
                
        //         if (!submitButton.disabled) {
        //             // Récupérer les données
        //             const email = emailInput.value.trim();
        //             const password = passwordInput.value;
        //             const rememberUser = rememberCheckbox.classList.contains('checked');
                    
        //             // Simuler l'envoi des données au serveur
        //             console.log('Tentative de connexion:', { email, rememberUser });
                    
        //             // Simuler une réponse du serveur
        //             const loginSuccess = simulateLogin(email, password);
                    
        //             if (loginSuccess) {
        //                 // Sauvegarder l'email si "Se souvenir de moi" est coché
        //                 if (rememberUser) {
        //                     localStorage.setItem('savedEmail', email);
        //                 } else {
        //                     localStorage.removeItem('savedEmail');
        //                 }
                        
        //                 // Afficher le message de succès
        //                 const loginSuccessMessage = document.getElementById('loginSuccess');
        //                 const welcomeUserName = document.getElementById('welcomeUserName');
                        
        //                 // Extraire le nom d'utilisateur de l'email
        //                 const userName = email.split('@')[0];
        //                 welcomeUserName.textContent = userName;
                        
        //                 loginSuccessMessage.classList.add('show');
                        
        //                 // Masquer le formulaire
        //                 form.style.opacity = '0.3';
        //                 form.style.pointerEvents = 'none';
                        
        //                 // Animation de particules de célébration
        //                 createLoginParticles();
        //             } else {
        //                 // Afficher une erreur d'authentification
        //                 alert('Erreur de connexion : email ou mot de passe incorrect.');
        //             }
        //         }
        //     });
            
        //     // Simuler la connexion
        //     function simulateLogin(email, password) {
        //         // Dans une vraie application, cela serait géré par le serveur
        //         // Pour cette démo, on accepte certains emails/mots de passe
                
        //         const demoAccounts = [
        //             { email: 'demo.user@nexus.chat', password: 'Demo123!' },
        //             { email: 'test.account@nexus.chat', password: 'Test456!' }
        //         ];
                
        //         // Accepter aussi n'importe quel email se terminant par @nexus.chat
        //         // avec un mot de passe d'au moins 6 caractères
        //         if (email.endsWith('@nexus.chat') && password.length >= 6) {
        //             return true;
        //         }
                
        //         // Vérifier les comptes de démonstration
        //         for (const account of demoAccounts) {
        //             if (account.email === email && account.password === password) {
        //                 return true;
        //             }
        //         }
                
        //         return false;
        //     }
            
        //     // Gestion des comptes de démonstration
        //     const demoCopyButtons = document.querySelectorAll('.demo-copy');
            
        //     demoCopyButtons.forEach(button => {
        //         button.addEventListener('click', function() {
        //             const email = this.getAttribute('data-email');
        //             const password = this.getAttribute('data-password');
                    
        //             // Remplir automatiquement le formulaire
        //             emailInput.value = email;
        //             passwordInput.value = password;
                    
        //             // Cocher "Se souvenir de moi"
        //             rememberCheckbox.classList.add('checked');
        //             localStorage.setItem('rememberMe', 'true');
                    
        //             // Valider le formulaire
        //             validateEmail();
        //             validatePassword();
        //             validateForm();
                    
        //             // Afficher un feedback visuel
        //             const originalText = this.innerHTML;
        //             this.innerHTML = '<i class="fas fa-check"></i> Rempli';
        //             this.style.background = 'var(--success)';
        //             this.style.color = 'var(--primary)';
                    
        //             setTimeout(() => {
        //                 this.innerHTML = originalText;
        //                 this.style.background = '';
        //                 this.style.color = '';
        //             }, 1500);
        //         });
        //     });
            
        //     // Gestion des connexions sociales
        //     const googleLogin = document.getElementById('googleLogin');
        //     const githubLogin = document.getElementById('githubLogin');
            
        //     googleLogin.addEventListener('click', function() {
        //         alert('Connexion avec Google - Cette fonctionnalité serait implémentée avec OAuth2 dans une application réelle.');
        //     });
            
        //     githubLogin.addEventListener('click', function() {
        //         alert('Connexion avec GitHub - Cette fonctionnalité serait implémentée avec OAuth2 dans une application réelle.');
        //     });
            
        //     // Gestion du bouton continuer après connexion
        //     const continueButton = document.getElementById('continueButton');
        //     continueButton.addEventListener('click', function() {
        //         // Dans une vraie application, on redirigerait vers le dashboard
        //         // window.location.href = "chat.html";
                
        //         // Pour cette démo, on affiche un message
        //         alert('Redirection vers l\'interface de chat Nexus...');
                
        //         // Animation de transition
        //         document.body.style.opacity = '0.7';
        //         document.body.style.transition = 'opacity 0.5s';
                
        //         setTimeout(() => {
        //             // Simuler une redirection
        //             // window.location.href = "chat.html";
        //         }, 500);
        //     });
            
        //     // Créer des particules de célébration pour la connexion
        //     function createLoginParticles() {
        //         const celebrationContainer = document.createElement('div');
        //         celebrationContainer.style.position = 'fixed';
        //         celebrationContainer.style.top = '0';
        //         celebrationContainer.style.left = '0';
        //         celebrationContainer.style.width = '100%';
        //         celebrationContainer.style.height = '100%';
        //         celebrationContainer.style.pointerEvents = 'none';
        //         celebrationContainer.style.zIndex = '999';
        //         document.body.appendChild(celebrationContainer);
                
        //         for (let i = 0; i < 30; i++) {
        //             const particle = document.createElement('div');
        //             particle.style.position = 'absolute';
        //             particle.style.width = '8px';
        //             particle.style.height = '8px';
        //             particle.style.borderRadius = '50%';
        //             particle.style.backgroundColor = ['var(--accent)', 'var(--success)', '#ffffff'][Math.floor(Math.random() * 3)];
        //             particle.style.left = '50%';
        //             particle.style.top = '50%';
        //             particle.style.opacity = '0.8';
                    
        //             celebrationContainer.appendChild(particle);
                    
        //             // Animation depuis le centre vers l'extérieur
        //             const angle = Math.random() * Math.PI * 2;
        //             const distance = 100 + Math.random() * 200;
        //             const targetX = Math.cos(angle) * distance;
        //             const targetY = Math.sin(angle) * distance;
                    
        //             const animation = particle.animate([
        //                 { transform: 'translate(-50%, -50%) scale(1)', opacity: 0.8 },
        //                 { transform: `translate(calc(-50% + ${targetX}px), calc(-50% + ${targetY}px)) scale(0)`, opacity: 0 }
        //             ], {
        //                 duration: 800 + Math.random() * 800,
        //                 easing: 'cubic-bezier(0.215, 0.610, 0.355, 1)'
        //             });
                    
        //             // Supprimer après l'animation
        //             animation.onfinish = () => {
        //                 particle.remove();
        //             };
        //         }
                
        //         // Supprimer le conteneur après la fin des animations
        //         setTimeout(() => {
        //             celebrationContainer.remove();
        //         }, 2000);
        //     }
            
        //     // Initialiser la validation
        //     validateForm();
        // });
    </script>
</body>
</html>