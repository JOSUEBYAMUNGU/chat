<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Nexus Chat</title>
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

        .registration-card {
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            width: 100%;
            max-width: 800px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .registration-header {
            padding: 40px 40px 20px;
            text-align: center;
            background: rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
        }

        .registration-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            background: linear-gradient(to right, #ffffff, var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 15px rgba(0, 217, 255, 0.2);
        }

        .registration-header p {
            color: var(--text-dim);
            font-size: 1.1rem;
        }

        .registration-form {
            padding: 40px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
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

        .required::after {
            content: '*';
            color: var(--error);
            margin-left: 4px;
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

        textarea.form-input {
            min-height: 120px;
            resize: vertical;
            font-family: inherit;
        }

        .form-hint {
            font-size: 0.85rem;
            color: var(--text-dim);
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-hint i {
            font-size: 0.8rem;
        }

        .gender-selection {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .gender-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .gender-checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(0, 217, 255, 0.3);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .gender-checkbox.checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .gender-checkbox.checked::after {
            content: '✓';
            color: var(--primary);
            font-weight: bold;
            font-size: 0.9rem;
        }

        .gender-label {
            color: var(--text);
            cursor: pointer;
        }

        .password-strength {
            margin-top: 10px;
            height: 5px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 3px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            background: var(--error);
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .password-strength-bar.weak {
            width: 30%;
            background: var(--error);
        }

        .password-strength-bar.medium {
            width: 60%;
            background: var(--warning);
        }

        .password-strength-bar.strong {
            width: 100%;
            background: var(--success);
        }

        .password-match {
            margin-top: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .password-match.valid {
            opacity: 1;
            color: var(--success);
        }

        .password-match.invalid {
            opacity: 1;
            color: var(--error);
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(0, 217, 255, 0.1);
        }

        .terms-agreement {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-dim);
            font-size: 0.9rem;
        }

        .terms-checkbox {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(0, 217, 255, 0.3);
            border-radius: 4px;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
        }

        .terms-checkbox.checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .terms-checkbox.checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: var(--primary);
            font-weight: bold;
            font-size: 0.8rem;
        }

        .terms-link {
            color: var(--accent);
            text-decoration: none;
        }

        .terms-link:hover {
            text-decoration: underline;
        }

        .submit-button {
            background: linear-gradient(90deg, var(--accent), #0099cc);
            color: var(--primary);
            border: none;
            padding: 15px 40px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px var(--accent-glow);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* .submit-button:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .submit-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        } */

        .login-redirect {
            text-align: center;
            margin-top: 30px;
            color: var(--text-dim);
        }

        .login-link {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        /* .form-error {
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
        } */

        .success-message {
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

        .success-message.show {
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

        .success-message h2 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--text);
        }

        .success-message p {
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

        /* Responsive */
        @media (max-width: 768px) {
            .registration-header {
                padding: 30px 20px 15px;
            }
            
            .registration-header h1 {
                font-size: 2rem;
            }
            
            .registration-form {
                padding: 30px 20px;
            }
            
            .form-footer {
                flex-direction: column;
                gap: 20px;
                align-items: stretch;
            }
            
            .submit-button {
                justify-content: center;
            }
            
            .gender-selection {
                flex-direction: column;
                gap: 10px;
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
        <div class="registration-card">
            <div class="registration-header">
                <h1>Créer un compte</h1>
                <p>Rejoignez la communauté Nexus Chat et découvrez l'avenir de la communication</p>
            </div>
            
            <form method="post" class="registration-form" id="registrationForm">
                <div class="form-grid">
                    <!-- Nom -->
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-user"></i>
                            Nom
                        </label>
                        <input type="text" class="form-input" id="lastName" name="name" placeholder="Entrez votre nom" value="<?= @$name?>">
                        <div class="form-error" id="lastNameError">
                            <i class="fas fa-exclamation-circle"></i>
                            <?= @$error['name']; ?>
                        </div>
                    </div>
                    
                    <!-- Prénom -->
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-user"></i>
                            Prénom
                        </label>
                        <input type="text" class="form-input" id="firstName" name="prenom" placeholder="Entrez votre prénom">
                        <div class="form-error" id="firstNameError">
                            <i class="fas fa-exclamation-circle"></i>
                            <?= @$error['prenom'];?>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-envelope"></i>
                            Adresse email
                        </label>
                        <input type="email" class="form-input" id="email" name="email" placeholder="exemple@nexus.chat">
                        <div class="form-error" id="emailError">
                            <i class="fas fa-exclamation-circle"></i>
                            <?= @$error["email"];?>
                        </div>
                    </div>
                    
                    <!-- Téléphone -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone"></i>
                            Numéro de téléphone
                        </label>
                        <input type="tel" class="form-input" id="phone" name="phone" placeholder="+33 1 23 45 67 89">
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            <?= @$error["phone"];?>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="form-group full-width">
                        <label class="form-label">
                            <i class="fas fa-file-alt"></i>
                            Description / Bio
                        </label>
                        <textarea class="form-input" id="description" name="description" placeholder="Parlez-nous un peu de vous... (max 500 caractères)" maxlength="500"></textarea>
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            <span id="charCount">0</span>/500 caractères
                        </div>
                    </div>
                    
                    <!-- Genre -->
                    <!-- <div class="form-group full-width">
                        <label class="form-label">
                            <i class="fas fa-venus-mars"></i>
                            Genre
                        </label>
                        <div class="gender-selection">
                            <div class="gender-option" id="maleOption">
                                <div class="gender-checkbox" id="maleCheckbox"></div>
                                <span class="gender-label">Masculin</span>
                            </div>
                            <div class="gender-option" id="femaleOption">
                                <div class="gender-checkbox" id="femaleCheckbox"></div>
                                <span class="gender-label">Féminin</span>
                            </div>
                        </div>
                    </div> -->
                    <div class="form-group full-width">
                        <select name="genre" id="">
                            <option value="">Selectionner votre genre</option>
                            <option value="masculin">Masculin</option>
                            <option value="féminin">Féminin</option>
                        </select>
                    </div>
                    <!-- Mot de passe -->
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-lock"></i>
                            Mot de passe
                        </label>
                        <input type="password" class="form-input" id="password" name="password" placeholder="Créez un mot de passe sécurisé">
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            Minimum 8 caractères avec majuscule, minuscule et chiffre
                        </div>
                        <div class="form-error" id="passwordError">
                            <i class="fas fa-exclamation-circle"></i>
                            <?= @$error["password"];?>
                        </div>
                    </div>
                    
                    <!-- Confirmation mot de passe -->
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-lock"></i>
                            Confirmation mot de passe
                        </label>
                        <input type="password" class="form-input" id="confirmPassword" name="confirmpass" placeholder="Confirmez votre mot de passe">
                        <div class="form-error" id="confirmPasswordError">
                            <i class="fas fa-exclamation-circle"></i>
                            <?= @$error["password"];?>
                        </div>
                    </div>
                </div>
                
                <div class="form-footer">
                    <div class="terms-agreement">
                        <div class="terms-checkbox" id="termsCheckbox"></div>
                        <span>
                            J'accepte les 
                            <a href="#" class="terms-link">conditions d'utilisation</a> 
                            et la 
                            <a href="#" class="terms-link">politique de confidentialité</a>
                        </span>
                    </div>
                    
                    <button type="submit" class="submit-button" name="submit" id="submitButton">
                        <i class="fas fa-user-plus"></i>
                        Créer mon compte
                    </button>
                </div>
                
                <div class="login-redirect">
                    Déjà un compte ? 
                    <a href="index.php?route=login" class="login-link">Connectez-vous ici</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Message de succès (caché par défaut) -->
    <div class="success-message" id="successMessage">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h2>Compte créé avec succès !</h2>
        <p>Bienvenue dans la communauté Nexus Chat, <span id="successUserName"></span> ! Votre compte a été créé avec succès. Un email de confirmation vous a été envoyé.</p>
        <button class="continue-button" id="continueButton">Accéder à mon compte</button>
    </div>

    <script>
    //     // Création des particules animées
    //     document.addEventListener('DOMContentLoaded', function() {
    //         const particlesContainer = document.getElementById('particles');
    //         const particleCount = 15;
            
    //         for (let i = 0; i < particleCount; i++) {
    //             const particle = document.createElement('div');
    //             particle.classList.add('particle');
                
    //             const size = Math.random() * 4 + 2;
    //             particle.style.width = `${size}px`;
    //             particle.style.height = `${size}px`;
                
    //             particle.style.left = `${Math.random() * 100}vw`;
    //             particle.style.top = `${Math.random() * 100}vh`;
                
    //             particle.style.animationDelay = `${Math.random() * 15}s`;
                
    //             particlesContainer.appendChild(particle);
    //         }
            
    //         // Références aux éléments du formulaire
    //         const form = document.getElementById('registrationForm');
    //         const lastNameInput = document.getElementById('lastName');
    //         const firstNameInput = document.getElementById('firstName');
    //         const emailInput = document.getElementById('email');
    //         const phoneInput = document.getElementById('phone');
    //         const descriptionInput = document.getElementById('description');
    //         const passwordInput = document.getElementById('password');
    //         const confirmPasswordInput = document.getElementById('confirmPassword');
    //         const submitButton = document.getElementById('submitButton');
    //         const termsCheckbox = document.getElementById('termsCheckbox');
    //         const charCount = document.getElementById('charCount');
            
    //         // Références aux messages d'erreur
    //         const lastNameError = document.getElementById('lastNameError');
    //         const firstNameError = document.getElementById('firstNameError');
    //         const emailError = document.getElementById('emailError');
    //         const passwordError = document.getElementById('passwordError');
    //         const confirmPasswordError = document.getElementById('confirmPasswordError');
            
    //         // Références aux indicateurs
    //         const passwordStrengthBar = document.getElementById('passwordStrengthBar');
    //         const passwordMatch = document.getElementById('passwordMatch');
            
    //         // // Gestion du genre
    //         // const maleOption = document.getElementById('maleOption');
    //         // const femaleOption = document.getElementById('femaleOption');
    //         // const maleCheckbox = document.getElementById('maleCheckbox');
    //         // const femaleCheckbox = document.getElementById('femaleCheckbox');
            
    //         // let selectedGender = null;
            
    //         // maleOption.addEventListener('click', function() {
    //         //     selectedGender = 'male';
    //         //     maleCheckbox.classList.add('checked');
    //         //     femaleCheckbox.classList.remove('checked');
    //         // });
            
    //         // femaleOption.addEventListener('click', function() {
    //         //     selectedGender = 'female';
    //         //     femaleCheckbox.classList.add('checked');
    //         //     maleCheckbox.classList.remove('checked');
    //         // });
            
    //         // Compteur de caractères pour la description
    //         descriptionInput.addEventListener('input', function() {
    //             const count = this.value.length;
    //             charCount.textContent = count;
                
    //             if (count > 500) {
    //                 this.value = this.value.substring(0, 500);
    //                 charCount.textContent = 500;
    //             }
    //         });
            
    //         // Validation en temps réel du mot de passe
    //         passwordInput.addEventListener('input', function() {
    //             validatePassword(this.value);
    //             validatePasswordMatch();
    //             validateForm();
    //         });
            
    //         confirmPasswordInput.addEventListener('input', function() {
    //             validatePasswordMatch();
    //             validateForm();
    //         });
            
    //         // Validation des champs requis
    //         [lastNameInput, firstNameInput, emailInput].forEach(input => {
    //             input.addEventListener('input', function() {
    //                 validateField(this);
    //                 validateForm();
    //             });
                
    //             input.addEventListener('blur', function() {
    //                 validateField(this);
    //             });
    //         });
            
    //         // Validation du téléphone (optionnel)
    //         phoneInput.addEventListener('input', function() {
    //             const phoneRegex = /^[\+]?[0-9\s\-\(\)]{8,}$/;
    //             const value = this.value.trim();
                
    //             if (value && !phoneRegex.test(value)) {
    //                 this.style.borderColor = 'var(--error)';
    //             } else {
    //                 this.style.borderColor = 'rgba(0, 217, 255, 0.1)';
    //             }
    //         });
            
    //         // Accepter les conditions
    //         termsCheckbox.addEventListener('click', function() {
    //             this.classList.toggle('checked');
    //             validateForm();
    //         });
            
    //         // Fonctions de validation
    //         function validateField(field) {
    //             const value = field.value.trim();
    //             let isValid = true;
    //             let errorElement = null;
                
    //             switch(field.id) {
    //                 case 'lastName':
    //                     errorElement = lastNameError;
    //                     isValid = value.length >= 2;
    //                     break;
    //                 case 'firstName':
    //                     errorElement = firstNameError;
    //                     isValid = value.length >= 2;
    //                     break;
    //                 case 'email':
    //                     errorElement = emailError;
    //                     const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    //                     isValid = emailRegex.test(value);
    //                     break;
    //             }
                
    //             if (isValid) {
    //                 field.style.borderColor = 'var(--success)';
    //                 errorElement.classList.remove('show');
    //             } else {
    //                 field.style.borderColor = 'var(--error)';
    //                 errorElement.classList.add('show');
    //             }
                
    //             return isValid;
    //         }
            
    //         function validatePassword(password) {
    //             // Vérifier la force du mot de passe
    //             let strength = 0;
                
    //             // Longueur minimale
    //             if (password.length >= 8) strength += 1;
                
    //             // Contient une majuscule
    //             if (/[A-Z]/.test(password)) strength += 1;
                
    //             // Contient une minuscule
    //             if (/[a-z]/.test(password)) strength += 1;
                
    //             // Contient un chiffre
    //             if (/[0-9]/.test(password)) strength += 1;
                
    //             // Contient un caractère spécial
    //             if (/[^A-Za-z0-9]/.test(password)) strength += 1;
                
    //             // Mettre à jour la barre de force
    //             passwordStrengthBar.className = 'password-strength-bar';
                
    //             if (password.length === 0) {
    //                 passwordError.classList.remove('show');
    //                 return false;
    //             } else if (strength < 3) {
    //                 passwordStrengthBar.classList.add('weak');
    //                 passwordError.classList.add('show');
    //                 return false;
    //             } else if (strength < 4) {
    //                 passwordStrengthBar.classList.add('medium');
    //                 passwordError.classList.remove('show');
    //                 return true;
    //             } else {
    //                 passwordStrengthBar.classList.add('strong');
    //                 passwordError.classList.remove('show');
    //                 return true;
    //             }
    //         }
            
    //         function validatePasswordMatch() {
    //             const password = passwordInput.value;
    //             const confirmPassword = confirmPasswordInput.value;
                
    //             if (confirmPassword.length === 0) {
    //                 passwordMatch.className = 'password-match';
    //                 confirmPasswordError.classList.remove('show');
    //                 confirmPasswordInput.style.borderColor = 'rgba(0, 217, 255, 0.1)';
    //                 return false;
    //             } else if (password === confirmPassword && password.length > 0) {
    //                 passwordMatch.classList.add('valid');
    //                 passwordMatch.classList.remove('invalid');
    //                 confirmPasswordError.classList.remove('show');
    //                 confirmPasswordInput.style.borderColor = 'var(--success)';
    //                 return true;
    //             } else {
    //                 passwordMatch.classList.add('invalid');
    //                 passwordMatch.classList.remove('valid');
    //                 confirmPasswordError.classList.add('show');
    //                 confirmPasswordInput.style.borderColor = 'var(--error)';
    //                 return false;
    //             }
    //         }
            
    //         function validateForm() {
    //             // Vérifier tous les champs requis
    //             const isLastNameValid = validateField(lastNameInput);
    //             const isFirstNameValid = validateField(firstNameInput);
    //             const isEmailValid = validateField(emailInput);
    //             const isPasswordValid = validatePassword(passwordInput.value);
    //             const isPasswordMatchValid = validatePasswordMatch();
    //             const isTermsAccepted = termsCheckbox.classList.contains('checked');
                
    //             // Activer/désactiver le bouton d'envoi
    //            // if (isLastNameValid && isFirstNameValid && isEmailValid && 
    //             //    isPasswordValid && isPasswordMatchValid && isTermsAccepted) {
    //            //     submitButton.disabled = false;
    //             //} else {
    //            //     submitButton.disabled = true;
    //            // }
    //        // }
            
    //         // Gestion de la soumission du formulaire
    //         form.addEventListener('submit', function(event) {
    //             event.preventDefault();
                
    //             // Valider une dernière fois
    //             validateForm();
                
    //             if (!submitButton.disabled) {
    //                 // Récupérer les données
    //                 const userData = {
    //                     lastName: lastNameInput.value.trim(),
    //                     firstName: firstNameInput.value.trim(),
    //                     email: emailInput.value.trim(),
    //                     phone: phoneInput.value.trim() || null,
    //                     description: descriptionInput.value.trim() || null,
    //                     gender: selectedGender,
    //                     password: passwordInput.value
    //                 };
                    
    //                 // Simuler l'envoi des données au serveur
    //                 console.log('Données du formulaire:', userData);
                    
    //                 // Afficher le message de succès
    //                 const successMessage = document.getElementById('successMessage');
    //                 const successUserName = document.getElementById('successUserName');
                    
    //                 successUserName.textContent = userData.firstName;
    //                 successMessage.classList.add('show');
                    
    //                 // Masquer le formulaire
    //                 form.style.opacity = '0.3';
    //                 form.style.pointerEvents = 'none';
                    
    //                 // Animation de particules de célébration
    //                 createCelebrationParticles();
    //             }
    //         });
            
    //         // Gestion du bouton continuer
    //         const continueButton = document.getElementById('continueButton');
    //         continueButton.addEventListener('click', function() {
    //             alert('Redirection vers l\'interface de chat...');
    //             // Dans une vraie application, on redirigerait vers le dashboard
    //             // window.location.href = "chat.html";
    //         });
            
    //         // Créer des particules de célébration
    //         function createCelebrationParticles() {
    //             const celebrationContainer = document.createElement('div');
    //             celebrationContainer.style.position = 'fixed';
    //             celebrationContainer.style.top = '0';
    //             celebrationContainer.style.left = '0';
    //             celebrationContainer.style.width = '100%';
    //             celebrationContainer.style.height = '100%';
    //             celebrationContainer.style.pointerEvents = 'none';
    //             celebrationContainer.style.zIndex = '999';
    //             document.body.appendChild(celebrationContainer);
                
    //             for (let i = 0; i < 50; i++) {
    //                 const particle = document.createElement('div');
    //                 particle.style.position = 'absolute';
    //                 particle.style.width = '10px';
    //                 particle.style.height = '10px';
    //                 particle.style.borderRadius = '50%';
    //                 particle.style.backgroundColor = ['var(--accent)', 'var(--success)', 'var(--warning)'][Math.floor(Math.random() * 3)];
    //                 particle.style.left = `${Math.random() * 100}vw`;
    //                 particle.style.top = `${Math.random() * 100}vh`;
    //                 particle.style.opacity = '0.8';
                    
    //                 celebrationContainer.appendChild(particle);
                    
    //                 // Animation
    //                 const animation = particle.animate([
    //                     { transform: 'translateY(0) scale(1)', opacity: 0.8 },
    //                     { transform: `translateY(${Math.random() * -100 - 50}px) scale(0.5)`, opacity: 0 }
    //                 ], {
    //                     duration: 1000 + Math.random() * 1000,
    //                     easing: 'cubic-bezier(0.215, 0.610, 0.355, 1)'
    //                 });
                    
    //                 // Supprimer après l'animation
    //                 animation.onfinish = () => {
    //                     particle.remove();
    //                 };
    //             }
                
    //             // Supprimer le conteneur après la fin des animations
    //             setTimeout(() => {
    //                 celebrationContainer.remove();
    //             }, 2000);
    //         }
            
    //         // Initialiser la validation
    //         validateForm();
    //     });
    // </script>
</body>
</html>