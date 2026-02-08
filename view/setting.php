<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres | Nexus Chat</title>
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
            --online: #00ff88;
            --away: #ffaa00;
            --offline: #ff5555;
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
            position: sticky;
            top: 0;
            z-index: 100;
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
            gap: 30px;
        }

        .nav-links a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            padding: 8px 0;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-links a.active {
            color: var(--accent);
        }

        .nav-links a.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--accent);
        }

        .user-profile-header {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #0099cc);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .username-small {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .main-container {
            display: flex;
            flex: 1;
            padding: 30px 5%;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
            gap: 30px;
        }

        .settings-sidebar {
            width: 280px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-shrink: 0;
        }

        .settings-nav {
            background: var(--card-bg);
            border-radius: 15px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .settings-nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px 20px;
            color: var(--text);
            text-decoration: none;
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(0, 217, 255, 0.05);
            cursor: pointer;
        }

        .settings-nav-item:last-child {
            border-bottom: none;
        }

        .settings-nav-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--accent);
        }

        .settings-nav-item.active {
            background: rgba(0, 217, 255, 0.1);
            color: var(--accent);
            border-left: 4px solid var(--accent);
        }

        .settings-nav-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .settings-nav-item span {
            font-weight: 500;
            font-size: 0.95rem;
        }

        .settings-preview {
            background: var(--card-bg);
            border-radius: 15px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .settings-preview h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .settings-preview h3 i {
            color: var(--accent);
        }

        .theme-preview {
            width: 100%;
            height: 150px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
            border: 2px solid rgba(0, 217, 255, 0.2);
            position: relative;
        }

        .theme-preview-content {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .theme-header {
            height: 30px;
            background: var(--secondary);
            display: flex;
            align-items: center;
            padding: 0 10px;
            gap: 8px;
        }

        .theme-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .theme-dot.red { background: #ff5555; }
        .theme-dot.yellow { background: #ffaa00; }
        .theme-dot.green { background: #00ff88; }

        .theme-body {
            flex: 1;
            background: var(--primary);
            display: flex;
            padding: 15px;
            gap: 10px;
        }

        .theme-sidebar {
            width: 30%;
            background: var(--secondary);
            border-radius: 6px;
        }

        .theme-main {
            flex: 1;
            background: var(--card-bg);
            border-radius: 6px;
            display: flex;
            flex-direction: column;
            padding: 10px;
            gap: 8px;
        }

        .theme-message {
            height: 10px;
            background: rgba(0, 217, 255, 0.2);
            border-radius: 4px;
        }

        .theme-message:nth-child(2) {
            width: 80%;
            align-self: flex-end;
        }

        .settings-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .settings-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .settings-header h2 {
            font-size: 2rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .settings-header h2 i {
            color: var(--accent);
        }

        .settings-section {
            background: var(--card-bg);
            border-radius: 15px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: none;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .settings-section.active {
            display: block;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-header h3 {
            font-size: 1.5rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header h3 i {
            color: var(--accent);
        }

        .section-description {
            color: var(--text-dim);
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        @media (max-width: 1024px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--accent);
            font-size: 0.9rem;
        }

        .form-input, .form-select, .form-textarea {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 217, 255, 0.1);
            border-radius: 8px;
            padding: 12px 15px;
            color: var(--text);
            font-size: 0.95rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
            font-family: inherit;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 10px var(--accent-glow);
        }

        .form-hint {
            font-size: 0.85rem;
            color: var(--text-dim);
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-hint i {
            font-size: 0.8rem;
        }

        .checkbox-group, .radio-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 10px;
        }

        .checkbox-item, .radio-item {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .custom-checkbox, .custom-radio {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(0, 217, 255, 0.3);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            flex-shrink: 0;
        }

        .custom-radio {
            border-radius: 50%;
        }

        .custom-checkbox.checked, .custom-radio.checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .custom-checkbox.checked::after {
            content: '✓';
            color: var(--primary);
            font-weight: bold;
            font-size: 0.9rem;
        }

        .custom-radio.checked::after {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
        }

        .checkbox-label, .radio-label {
            color: var(--text);
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .theme-options {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .theme-option {
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(0, 217, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .theme-option:hover {
            border-color: rgba(0, 217, 255, 0.3);
            transform: translateY(-5px);
        }

        .theme-option.selected {
            border-color: var(--accent);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .theme-option.selected::after {
            content: '✓';
            position: absolute;
            top: 10px;
            right: 10px;
            width: 25px;
            height: 25px;
            background: var(--accent);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .theme-preview-small {
            width: 100%;
            height: 80px;
            border-radius: 8px;
            margin-bottom: 15px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .theme-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .theme-description {
            font-size: 0.85rem;
            color: var(--text-dim);
        }

        .range-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .range-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .range-value {
            font-weight: 600;
            color: var(--accent);
            background: rgba(0, 217, 255, 0.1);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .range-slider {
            width: 100%;
            height: 8px;
            -webkit-appearance: none;
            appearance: none;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
            outline: none;
        }

        .range-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--accent);
            cursor: pointer;
            box-shadow: 0 0 10px var(--accent-glow);
            border: 2px solid var(--primary);
        }

        .range-slider::-moz-range-thumb {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--accent);
            cursor: pointer;
            box-shadow: 0 0 10px var(--accent-glow);
            border: 2px solid var(--primary);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .settings-button {
            padding: 12px 24px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .settings-button.primary {
            background: linear-gradient(90deg, var(--accent), #0099cc);
            color: var(--primary);
            box-shadow: 0 0 15px var(--accent-glow);
        }

        .settings-button.primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .settings-button.secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 217, 255, 0.3);
            color: var(--accent);
        }

        .settings-button.secondary:hover {
            background: rgba(0, 217, 255, 0.1);
        }

        .settings-button.danger {
            background: rgba(255, 85, 85, 0.1);
            border: 1px solid rgba(255, 85, 85, 0.3);
            color: #ff5555;
        }

        .settings-button.danger:hover {
            background: rgba(255, 85, 85, 0.2);
        }

        .danger-zone {
            border: 2px solid rgba(255, 85, 85, 0.3);
            background: rgba(255, 85, 85, 0.05);
            border-radius: 12px;
            padding: 25px;
            margin-top: 40px;
        }

        .danger-zone-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: #ff5555;
        }

        .danger-zone-header i {
            font-size: 1.3rem;
        }

        .danger-zone-header h4 {
            font-size: 1.3rem;
        }

        .danger-zone-description {
            color: var(--text-dim);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .language-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .language-option {
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(0, 217, 255, 0.1);
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .language-option:hover {
            border-color: rgba(0, 217, 255, 0.3);
        }

        .language-option.selected {
            border-color: var(--accent);
            background: rgba(0, 217, 255, 0.1);
        }

        .language-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .language-code {
            font-size: 0.85rem;
            color: var(--text-dim);
        }

        .connected-accounts {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .account-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            border: 1px solid rgba(0, 217, 255, 0.1);
        }

        .account-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .account-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .account-icon.google { background: #DB4437; color: white; }
        .account-icon.github { background: #333; color: white; }
        .account-icon.facebook { background: #4267B2; color: white; }
        .account-icon.twitter { background: #1DA1F2; color: white; }

        .account-details {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .account-name {
            font-weight: 600;
        }

        .account-status {
            font-size: 0.85rem;
            color: var(--text-dim);
        }

        .account-status.connected {
            color: var(--success);
        }

        .account-actions {
            display: flex;
            gap: 10px;
        }

        .account-btn {
            padding: 8px 15px;
            border-radius: 6px;
            border: none;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .account-btn.connect {
            background: rgba(0, 217, 255, 0.1);
            color: var(--accent);
            border: 1px solid rgba(0, 217, 255, 0.3);
        }

        .account-btn.connect:hover {
            background: rgba(0, 217, 255, 0.2);
        }

        .account-btn.disconnect {
            background: rgba(255, 85, 85, 0.1);
            color: #ff5555;
            border: 1px solid rgba(255, 85, 85, 0.3);
        }

        .account-btn.disconnect:hover {
            background: rgba(255, 85, 85, 0.2);
        }

        /* Modal de confirmation */
        .confirmation-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .confirmation-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: var(--card-bg);
            border-radius: 15px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            padding: 30px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            animation: modalAppear 0.3s ease;
        }

        @keyframes modalAppear {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .modal-header i {
            font-size: 2rem;
            color: var(--warning);
        }

        .modal-header h3 {
            font-size: 1.5rem;
            color: var(--text);
        }

        .modal-body {
            color: var(--text-dim);
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-container {
                flex-direction: column;
            }
            
            .settings-sidebar {
                width: 100%;
            }
            
            .settings-nav {
                display: flex;
                overflow-x: auto;
            }
            
            .settings-nav-item {
                flex-shrink: 0;
                border-bottom: none;
                border-right: 1px solid rgba(0, 217, 255, 0.05);
            }
            
            .settings-nav-item:last-child {
                border-right: none;
            }
            
            .settings-nav-item.active {
                border-left: none;
                border-bottom: 4px solid var(--accent);
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 15px;
                padding: 15px 5%;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }
            
            .settings-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .floating-element {
                display: none;
            }
            
            .theme-options {
                grid-template-columns: 1fr;
            }
            
            .modal-actions {
                flex-direction: column;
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
    
    <!-- Modal de confirmation -->
    <div class="confirmation-modal" id="confirmationModal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-exclamation-triangle"></i>
                <h3 id="modalTitle">Confirmation requise</h3>
            </div>
            <div class="modal-body" id="modalMessage">
                Êtes-vous sûr de vouloir effectuer cette action ? Cette opération est irréversible.
            </div>
            <div class="modal-actions">
                <button class="settings-button secondary" id="modalCancel">
                    Annuler
                </button>
                <button class="settings-button danger" id="modalConfirm">
                    Confirmer
                </button>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <a href="index.html" class="logo">
            <i class="fas fa-comments"></i>
            <span>NEXUS CHAT</span>
        </a>
        
        <nav class="nav-links">
            <a href="chat.html">
                <i class="fas fa-comment-dots"></i>
                <span>Chat</span>
            </a>
            <a href="publications.html">
                <i class="fas fa-newspaper"></i>
                <span>Publications</span>
            </a>
            <a href="profil.html">
                <i class="fas fa-user-circle"></i>
                <span>Profil</span>
            </a>
            <a href="parametres.html" class="active">
                <i class="fas fa-cog"></i>
                <span>Paramètres</span>
            </a>
        </nav>
        
        <div class="user-profile-header">
            <div class="avatar-small">JD</div>
            <div class="username-small">John Doe</div>
        </div>
    </header>

    <!-- Contenu principal -->
    <div class="main-container">
        <!-- Sidebar -->
        <div class="settings-sidebar">
            <div class="settings-nav">
                <a href="#" class="settings-nav-item active" data-section="compte">
                    <i class="fas fa-user-cog"></i>
                    <span>Compte</span>
                </a>
                <a href="#" class="settings-nav-item" data-section="apparence">
                    <i class="fas fa-palette"></i>
                    <span>Apparence</span>
                </a>
                <a href="#" class="settings-nav-item" data-section="notifications">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                </a>
                <a href="#" class="settings-nav-item" data-section="confidentialite">
                    <i class="fas fa-shield-alt"></i>
                    <span>Confidentialité</span>
                </a>
                <a href="#" class="settings-nav-item" data-section="securite">
                    <i class="fas fa-lock"></i>
                    <span>Sécurité</span>
                </a>
                <a href="#" class="settings-nav-item" data-section="accessibilite">
                    <i class="fas fa-universal-access"></i>
                    <span>Accessibilité</span>
                </a>
                <a href="#" class="settings-nav-item" data-section="avance">
                    <i class="fas fa-sliders-h"></i>
                    <span>Avancé</span>
                </a>
            </div>
            
            <div class="settings-preview">
                <h3>
                    <i class="fas fa-eye"></i>
                    Aperçu du thème
                </h3>
                <div class="theme-preview">
                    <div class="theme-preview-content">
                        <div class="theme-header">
                            <div class="theme-dot red"></div>
                            <div class="theme-dot yellow"></div>
                            <div class="theme-dot green"></div>
                        </div>
                        <div class="theme-body">
                            <div class="theme-sidebar"></div>
                            <div class="theme-main">
                                <div class="theme-message"></div>
                                <div class="theme-message"></div>
                                <div class="theme-message"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-hint">
                    <i class="fas fa-info-circle"></i>
                    Aperçu du thème actuel
                </div>
            </div>
        </div>
        
        <!-- Contenu des paramètres -->
        <div class="settings-content">
            <div class="settings-header">
                <h2>
                    <i class="fas fa-cog"></i>
                    Paramètres
                </h2>
                <div class="button-group">
                    <button class="settings-button secondary" id="resetSettings">
                        <i class="fas fa-undo"></i>
                        Réinitialiser
                    </button>
                    <button class="settings-button primary" id="saveSettings">
                        <i class="fas fa-save"></i>
                        Enregistrer
                    </button>
                </div>
            </div>
            
            <!-- Section Compte -->
            <div class="settings-section active" id="compte-section">
                <div class="section-header">
                    <h3>
                        <i class="fas fa-user-cog"></i>
                        Paramètres du compte
                    </h3>
                </div>
                
                <p class="section-description">
                    Gérez les informations de votre compte Nexus Chat, y compris vos coordonnées, vos préférences de communication et vos paramètres de langue.
                </p>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Nom
                        </label>
                        <input type="text" class="form-input" id="accountLastName" value="Doe">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Prénom
                        </label>
                        <input type="text" class="form-input" id="accountFirstName" value="John">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            Adresse email
                        </label>
                        <input type="email" class="form-input" id="accountEmail" value="john.doe@nexus.chat">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone"></i>
                            Téléphone
                        </label>
                        <input type="tel" class="form-input" id="accountPhone" value="+33 1 23 45 67 89">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt"></i>
                            Localisation
                        </label>
                        <input type="text" class="form-input" id="accountLocation" value="Paris, France">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-language"></i>
                            Langue
                        </label>
                        <select class="form-select" id="accountLanguage">
                            <option value="fr" selected>Français</option>
                            <option value="en">English</option>
                            <option value="es">Español</option>
                            <option value="de">Deutsch</option>
                            <option value="it">Italiano</option>
                            <option value="ja">日本語</option>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label">
                            <i class="fas fa-file-alt"></i>
                            Bio
                        </label>
                        <textarea class="form-textarea" id="accountBio" rows="4">Passionné par les technologies émergentes, l'IA et le développement web. J'aime créer des expériences utilisateur innovantes et partager mes connaissances avec la communauté Nexus.</textarea>
                    </div>
                </div>
                
                <h4 style="margin: 30px 0 20px; font-size: 1.2rem; color: var(--text);">
                    <i class="fas fa-link"></i>
                    Comptes connectés
                </h4>
                
                <div class="connected-accounts">
                    <div class="account-item">
                        <div class="account-info">
                            <div class="account-icon google">
                                <i class="fab fa-google"></i>
                            </div>
                            <div class="account-details">
                                <div class="account-name">Google</div>
                                <div class="account-status connected">Connecté</div>
                            </div>
                        </div>
                        <div class="account-actions">
                            <button class="account-btn disconnect">
                                <i class="fas fa-unlink"></i>
                                Déconnecter
                            </button>
                        </div>
                    </div>
                    
                    <div class="account-item">
                        <div class="account-info">
                            <div class="account-icon github">
                                <i class="fab fa-github"></i>
                            </div>
                            <div class="account-details">
                                <div class="account-name">GitHub</div>
                                <div class="account-status connected">Connecté</div>
                            </div>
                        </div>
                        <div class="account-actions">
                            <button class="account-btn disconnect">
                                <i class="fas fa-unlink"></i>
                                Déconnecter
                            </button>
                        </div>
                    </div>
                    
                    <div class="account-item">
                        <div class="account-info">
                            <div class="account-icon facebook">
                                <i class="fab fa-facebook"></i>
                            </div>
                            <div class="account-details">
                                <div class="account-name">Facebook</div>
                                <div class="account-status">Non connecté</div>
                            </div>
                        </div>
                        <div class="account-actions">
                            <button class="account-btn connect">
                                <i class="fas fa-link"></i>
                                Connecter
                            </button>
                        </div>
                    </div>
                    
                    <div class="account-item">
                        <div class="account-info">
                            <div class="account-icon twitter">
                                <i class="fab fa-twitter"></i>
                            </div>
                            <div class="account-details">
                                <div class="account-name">Twitter</div>
                                <div class="account-status">Non connecté</div>
                            </div>
                        </div>
                        <div class="account-actions">
                            <button class="account-btn connect">
                                <i class="fas fa-link"></i>
                                Connecter
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="danger-zone">
                    <div class="danger-zone-header">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h4>Zone de danger</h4>
                    </div>
                    <p class="danger-zone-description">
                        Ces actions sont irréversibles. Veuillez les utiliser avec précaution.
                    </p>
                    <div class="button-group">
                        <button class="settings-button danger" id="deleteAccountBtn">
                            <i class="fas fa-user-slash"></i>
                            Supprimer le compte
                        </button>
                        <button class="settings-button danger" id="exportDataBtn">
                            <i class="fas fa-file-export"></i>
                            Exporter mes données
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Section Apparence -->
            <div class="settings-section" id="apparence-section">
                <div class="section-header">
                    <h3>
                        <i class="fas fa-palette"></i>
                        Apparence
                    </h3>
                </div>
                
                <p class="section-description">
                    Personnalisez l'apparence de Nexus Chat selon vos préférences. Choisissez un thème, ajustez la taille de police et modifiez d'autres aspects visuels.
                </p>
                
                <h4 style="margin: 30px 0 20px; font-size: 1.2rem; color: var(--text);">
                    <i class="fas fa-fill-drip"></i>
                    Thème
                </h4>
                
                <div class="theme-options">
                    <div class="theme-option selected" data-theme="futuriste">
                        <div class="theme-preview-small" style="background: linear-gradient(135deg, #0a0e17, #1a1f2e);"></div>
                        <div class="theme-name">Futuriste</div>
                        <div class="theme-description">Thème par défaut de Nexus</div>
                    </div>
                    
                    <div class="theme-option" data-theme="sombre">
                        <div class="theme-preview-small" style="background: linear-gradient(135deg, #121212, #1e1e1e);"></div>
                        <div class="theme-name">Sombre</div>
                        <div class="theme-description">Noir profond et gris</div>
                    </div>
                    
                    <div class="theme-option" data-theme="clair">
                        <div class="theme-preview-small" style="background: linear-gradient(135deg, #f8f9fa, #e9ecef);"></div>
                        <div class="theme-name">Clair</div>
                        <div class="theme-description">Mode clair élégant</div>
                    </div>
                    
                    <div class="theme-option" data-theme="bleu">
                        <div class="theme-preview-small" style="background: linear-gradient(135deg, #0c2461, #1e3799);"></div>
                        <div class="theme-name">Bleu nocturne</div>
                        <div class="theme-description">Bleu profond et violet</div>
                    </div>
                    
                    <div class="theme-option" data-theme="violet">
                        <div class="theme-preview-small" style="background: linear-gradient(135deg, #2c3e50, #8e44ad);"></div>
                        <div class="theme-name">Violet</div>
                        <div class="theme-description">Gradient violet et bleu</div>
                    </div>
                    
                    <div class="theme-option" data-theme="vert">
                        <div class="theme-preview-small" style="background: linear-gradient(135deg, #004d40, #00796b);"></div>
                        <div class="theme-name">Vert</div>
                        <div class="theme-description">Thème naturel et apaisant</div>
                    </div>
                </div>
                
                <div class="form-grid" style="margin-top: 40px;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-font"></i>
                            Taille de police
                        </label>
                        <div class="range-group">
                            <div class="range-header">
                                <span>Taille</span>
                                <span class="range-value" id="fontSizeValue">Moyen</span>
                            </div>
                            <input type="range" min="1" max="5" value="3" class="range-slider" id="fontSizeSlider">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-image"></i>
                            Transparence des cartes
                        </label>
                        <div class="range-group">
                            <div class="range-header">
                                <span>Opacité</span>
                                <span class="range-value" id="opacityValue">70%</span>
                            </div>
                            <input type="range" min="10" max="100" value="70" class="range-slider" id="opacitySlider">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-border-style"></i>
                            Bordures
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item" id="bordersEnabled">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Afficher les bordures des cartes</span>
                            </div>
                            <div class="checkbox-item" id="borderGlow">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Effet de lueur sur les bordures</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-sun"></i>
                            Mode sombre
                        </label>
                        <div class="radio-group">
                            <div class="radio-item" id="darkModeAuto">
                                <div class="custom-radio checked"></div>
                                <span class="radio-label">Automatique (selon l'heure)</span>
                            </div>
                            <div class="radio-item" id="darkModeOn">
                                <div class="custom-radio"></div>
                                <span class="radio-label">Toujours activé</span>
                            </div>
                            <div class="radio-item" id="darkModeOff">
                                <div class="custom-radio"></div>
                                <span class="radio-label">Toujours désactivé</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section Notifications -->
            <div class="settings-section" id="notifications-section">
                <div class="section-header">
                    <h3>
                        <i class="fas fa-bell"></i>
                        Notifications
                    </h3>
                </div>
                
                <p class="section-description">
                    Contrôlez comment et quand vous recevez des notifications de Nexus Chat. Personnalisez les alertes pour différents types d'activités.
                </p>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-volume-up"></i>
                            Sons de notification
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item" id="soundEnabled">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Activer les sons</span>
                            </div>
                            <div class="checkbox-item" id="soundMentions">
                                <div class="custom-checkbox"></div>
                                <span class="checkbox-label">Son spécial pour les mentions</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-vibrate"></i>
                            Vibration
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item" id="vibrationEnabled">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Activer la vibration</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-desktop"></i>
                            Notifications de bureau
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item" id="desktopEnabled">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Activer les notifications de bureau</span>
                            </div>
                            <div class="checkbox-item" id="desktopPreview">
                                <div class="custom-checkbox"></div>
                                <span class="checkbox-label">Aperçu du contenu</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-mobile-alt"></i>
                            Notifications mobiles
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item" id="mobileEnabled">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Activer les notifications mobiles</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h4 style="margin: 40px 0 20px; font-size: 1.2rem; color: var(--text);">
                    <i class="fas fa-filter"></i>
                    Types de notifications
                </h4>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment"></i>
                            Messages
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item" id="notifNewMessage">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Nouveaux messages</span>
                            </div>
                            <div class="checkbox-item" id="notifGroupMessage">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Messages de groupe</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-users"></i>
                            Social
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item" id="notifFriendRequest">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Demandes d'amis</span>
                            </div>
                            <div class="checkbox-item" id="notifFriendOnline">
                                <div class="custom-checkbox"></div>
                                <span class="checkbox-label">Amis en ligne</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-newspaper"></i>
                            Publications
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item" id="notifPostLikes">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">J'aime sur mes publications</span>
                            </div>
                            <div class="checkbox-item" id="notifPostComments">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Commentaires sur mes publications</span>
                            </div>
                            <div class="checkbox-item" id="notifPostMentions">
                                <div class="custom-checkbox"></div>
                                <span class="checkbox-label">Mentions dans les publications</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-broadcast-tower"></i>
                            Système
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item" id="notifSystemUpdates">
                                <div class="custom-checkbox checked"></div>
                                <span class="checkbox-label">Mises à jour système</span>
                            </div>
                            <div class="checkbox-item" id="notifMaintenance">
                                <div class="custom-checkbox"></div>
                                <span class="checkbox-label">Maintenance planifiée</span>
                            </div>
                            <div class="checkbox-item" id="notifNewsletter">
                                <div class="custom-checkbox"></div>
                                <span class="checkbox-label">Newsletter Nexus</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sections supplémentaires (Confidentialité, Sécurité, Accessibilité, Avancé) -->
            <div class="settings-section" id="confidentialite-section">
                <div class="section-header">
                    <h3>
                        <i class="fas fa-shield-alt"></i>
                        Confidentialité
                    </h3>
                </div>
                <p class="section-description">
                    Contrôlez qui peut voir vos informations et comment vos données sont utilisées.
                </p>
                <!-- Contenu à développer -->
            </div>
            
            <div class="settings-section" id="securite-section">
                <div class="section-header">
                    <h3>
                        <i class="fas fa-lock"></i>
                        Sécurité
                    </h3>
                </div>
                <p class="section-description">
                    Gérez la sécurité de votre compte et vos paramètres d'authentification.
                </p>
                <!-- Contenu à développer -->
            </div>
            
            <div class="settings-section" id="accessibilite-section">
                <div class="section-header">
                    <h3>
                        <i class="fas fa-universal-access"></i>
                        Accessibilité
                    </h3>
                </div>
                <p class="section-description">
                    Personnalisez l'interface pour une meilleure accessibilité.
                </p>
                <!-- Contenu à développer -->
            </div>
            
            <div class="settings-section" id="avance-section">
                <div class="section-header">
                    <h3>
                        <i class="fas fa-sliders-h"></i>
                        Avancé
                    </h3>
                </div>
                <p class="section-description">
                    Paramètres avancés pour les utilisateurs expérimentés.
                </p>
                <!-- Contenu à développer -->
            </div>
        </div>
    </div>

    <script>
        // Données de démonstration
        const settingsData = {
            account: {
                firstName: "John",
                lastName: "Doe",
                email: "john.doe@nexus.chat",
                phone: "+33 1 23 45 67 89",
                location: "Paris, France",
                language: "fr",
                bio: "Passionné par les technologies émergentes, l'IA et le développement web. J'aime créer des expériences utilisateur innovantes et partager mes connaissances avec la communauté Nexus."
            },
            appearance: {
                theme: "futuriste",
                fontSize: 3,
                opacity: 70,
                bordersEnabled: true,
                borderGlow: true,
                darkMode: "auto"
            },
            notifications: {
                sounds: {
                    enabled: true,
                    mentions: false
                },
                vibration: true,
                desktop: {
                    enabled: true,
                    preview: false
                },
                mobile: true,
                types: {
                    newMessage: true,
                    groupMessage: true,
                    friendRequest: true,
                    friendOnline: false,
                    postLikes: true,
                    postComments: true,
                    postMentions: false,
                    systemUpdates: true,
                    maintenance: false,
                    newsletter: false
                }
            }
        };

        // Création des particules animées
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 15;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                const size = Math.random() * 4 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                particle.style.left = `${Math.random() * 100}vw`;
                particle.style.top = `${Math.random() * 100}vh`;
                
                particle.style.animationDelay = `${Math.random() * 15}s`;
                
                particlesContainer.appendChild(particle);
            }
            
            // Navigation dans les paramètres
            const navItems = document.querySelectorAll('.settings-nav-item');
            const sections = document.querySelectorAll('.settings-section');
            
            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const sectionId = this.dataset.section;
                    
                    // Mettre à jour la navigation
                    navItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Afficher la section correspondante
                    sections.forEach(section => {
                        section.classList.remove('active');
                        if (section.id === `${sectionId}-section`) {
                            section.classList.add('active');
                        }
                    });
                });
            });
            
            // Initialiser les données
            loadSettingsData();
            
            // Gestion des thèmes
            const themeOptions = document.querySelectorAll('.theme-option');
            
            themeOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const theme = this.dataset.theme;
                    
                    // Mettre à jour la sélection
                    themeOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    
                    // Mettre à jour les données
                    settingsData.appearance.theme = theme;
                    
                    // Mettre à jour l'aperçu
                    updateThemePreview(theme);
                });
            });
            
            // Gestion des curseurs
            const fontSizeSlider = document.getElementById('fontSizeSlider');
            const fontSizeValue = document.getElementById('fontSizeValue');
            const opacitySlider = document.getElementById('opacitySlider');
            const opacityValue = document.getElementById('opacityValue');
            
            const fontSizeLabels = ['Très petit', 'Petit', 'Moyen', 'Grand', 'Très grand'];
            
            fontSizeSlider.addEventListener('input', function() {
                const value = parseInt(this.value);
                fontSizeValue.textContent = fontSizeLabels[value - 1];
                settingsData.appearance.fontSize = value;
            });
            
            opacitySlider.addEventListener('input', function() {
                const value = parseInt(this.value);
                opacityValue.textContent = `${value}%`;
                settingsData.appearance.opacity = value;
            });
            
            // Gestion des cases à cocher
            const checkboxes = document.querySelectorAll('.checkbox-item');
            
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('click', function() {
                    const checkmark = this.querySelector('.custom-checkbox');
                    checkmark.classList.toggle('checked');
                    
                    // Mettre à jour les données
                    const id = this.id;
                    updateCheckboxData(id, checkmark.classList.contains('checked'));
                });
            });
            
            // Gestion des boutons radio
            const radioItems = document.querySelectorAll('.radio-item');
            
            radioItems.forEach(radio => {
                radio.addEventListener('click', function() {
                    const radioGroup = this.parentElement;
                    const radioName = radioGroup.id.replace('darkMode', '').toLowerCase();
                    
                    // Désélectionner tous les boutons du groupe
                    radioGroup.querySelectorAll('.custom-radio').forEach(r => {
                        r.classList.remove('checked');
                    });
                    
                    // Sélectionner ce bouton
                    const checkmark = this.querySelector('.custom-radio');
                    checkmark.classList.add('checked');
                    
                    // Mettre à jour les données
                    settingsData.appearance.darkMode = radioName === 'auto' ? 'auto' : 
                                                      radioName === 'on' ? 'on' : 'off';
                });
            });
            
            // Gestion des boutons de compte
            const accountButtons = document.querySelectorAll('.account-btn');
            
            accountButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const action = this.classList.contains('connect') ? 'connect' : 'disconnect';
                    const accountType = this.closest('.account-item').querySelector('.account-name').textContent;
                    
                    if (action === 'connect') {
                        showNotification(`Connexion à ${accountType} en cours...`);
                        // Dans une vraie app, on lancerait le flux OAuth
                    } else {
                        openConfirmationModal(
                            `Déconnexion de ${accountType}`,
                            `Êtes-vous sûr de vouloir déconnecter votre compte ${accountType} ? Vous devrez vous reconnecter pour utiliser à nouveau cette fonctionnalité.`,
                            () => {
                                showNotification(`Compte ${accountType} déconnecté`);
                            }
                        );
                    }
                });
            });
            
            // Gestion des boutons de danger
            const deleteAccountBtn = document.getElementById('deleteAccountBtn');
            const exportDataBtn = document.getElementById('exportDataBtn');
            const resetSettingsBtn = document.getElementById('resetSettings');
            const saveSettingsBtn = document.getElementById('saveSettings');
            
            deleteAccountBtn.addEventListener('click', function() {
                openConfirmationModal(
                    "Supprimer le compte",
                    "Cette action est irréversible. Toutes vos données, publications, messages et amis seront définitivement supprimés. Êtes-vous absolument sûr ?",
                    () => {
                        showNotification("Compte supprimé (démonstration)");
                    }
                );
            });
            
            exportDataBtn.addEventListener('click', function() {
                showNotification("Exportation de vos données en cours...");
                // Dans une vraie app, on générerait et téléchargerait un fichier
                setTimeout(() => {
                    showNotification("Vos données ont été exportées avec succès !");
                }, 2000);
            });
            
            resetSettingsBtn.addEventListener('click', function() {
                openConfirmationModal(
                    "Réinitialiser les paramètres",
                    "Tous vos paramètres personnalisés seront réinitialisés aux valeurs par défaut. Cette action est irréversible.",
                    () => {
                        resetSettingsToDefault();
                        showNotification("Paramètres réinitialisés avec succès !");
                    }
                );
            });
            
            saveSettingsBtn.addEventListener('click', function() {
                // Sauvegarder les données du formulaire
                saveFormData();
                
                // Afficher une confirmation
                showNotification("Paramètres enregistrés avec succès !");
                
                // Animation du bouton
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Enregistré !';
                this.style.background = 'linear-gradient(90deg, var(--success), #00cc77)';
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.background = '';
                }, 2000);
            });
            
            // Gestion du modal de confirmation
            const confirmationModal = document.getElementById('confirmationModal');
            const modalCancel = document.getElementById('modalCancel');
            const modalConfirm = document.getElementById('modalConfirm');
            
            let currentConfirmationCallback = null;
            
            function openConfirmationModal(title, message, callback) {
                document.getElementById('modalTitle').textContent = title;
                document.getElementById('modalMessage').textContent = message;
                currentConfirmationCallback = callback;
                confirmationModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            
            function closeConfirmationModal() {
                confirmationModal.classList.remove('active');
                document.body.style.overflow = 'auto';
                currentConfirmationCallback = null;
            }
            
            modalCancel.addEventListener('click', closeConfirmationModal);
            
            modalConfirm.addEventListener('click', function() {
                if (currentConfirmationCallback) {
                    currentConfirmationCallback();
                }
                closeConfirmationModal();
            });
            
            // Fonctions d'aide
            function loadSettingsData() {
                // Remplir le formulaire de compte
                document.getElementById('accountFirstName').value = settingsData.account.firstName;
                document.getElementById('accountLastName').value = settingsData.account.lastName;
                document.getElementById('accountEmail').value = settingsData.account.email;
                document.getElementById('accountPhone').value = settingsData.account.phone;
                document.getElementById('accountLocation').value = settingsData.account.location;
                document.getElementById('accountLanguage').value = settingsData.account.language;
                document.getElementById('accountBio').value = settingsData.account.bio;
                
                // Remplir les paramètres d'apparence
                document.querySelector(`[data-theme="${settingsData.appearance.theme}"]`).classList.add('selected');
                fontSizeSlider.value = settingsData.appearance.fontSize;
                fontSizeValue.textContent = fontSizeLabels[settingsData.appearance.fontSize - 1];
                opacitySlider.value = settingsData.appearance.opacity;
                opacityValue.textContent = `${settingsData.appearance.opacity}%`;
                
                // Remplir les cases à cocher d'apparence
                setCheckboxState('bordersEnabled', settingsData.appearance.bordersEnabled);
                setCheckboxState('borderGlow', settingsData.appearance.borderGlow);
                
                // Remplir les boutons radio du mode sombre
                const darkModeRadio = settingsData.appearance.darkMode === 'auto' ? 'darkModeAuto' :
                                    settingsData.appearance.darkMode === 'on' ? 'darkModeOn' : 'darkModeOff';
                document.getElementById(darkModeRadio).querySelector('.custom-radio').classList.add('checked');
                
                // Remplir les paramètres de notifications
                setCheckboxState('soundEnabled', settingsData.notifications.sounds.enabled);
                setCheckboxState('soundMentions', settingsData.notifications.sounds.mentions);
                setCheckboxState('vibrationEnabled', settingsData.notifications.vibration);
                setCheckboxState('desktopEnabled', settingsData.notifications.desktop.enabled);
                setCheckboxState('desktopPreview', settingsData.notifications.desktop.preview);
                setCheckboxState('mobileEnabled', settingsData.notifications.mobile);
                
                // Remplir les types de notifications
                setCheckboxState('notifNewMessage', settingsData.notifications.types.newMessage);
                setCheckboxState('notifGroupMessage', settingsData.notifications.types.groupMessage);
                setCheckboxState('notifFriendRequest', settingsData.notifications.types.friendRequest);
                setCheckboxState('notifFriendOnline', settingsData.notifications.types.friendOnline);
                setCheckboxState('notifPostLikes', settingsData.notifications.types.postLikes);
                setCheckboxState('notifPostComments', settingsData.notifications.types.postComments);
                setCheckboxState('notifPostMentions', settingsData.notifications.types.postMentions);
                setCheckboxState('notifSystemUpdates', settingsData.notifications.types.systemUpdates);
                setCheckboxState('notifMaintenance', settingsData.notifications.types.maintenance);
                setCheckboxState('notifNewsletter', settingsData.notifications.types.newsletter);
                
                // Mettre à jour l'aperçu du thème
                updateThemePreview(settingsData.appearance.theme);
            }
            
            function setCheckboxState(id, isChecked) {
                const checkbox = document.getElementById(id);
                if (checkbox) {
                    const checkmark = checkbox.querySelector('.custom-checkbox');
                    if (isChecked) {
                        checkmark.classList.add('checked');
                    } else {
                        checkmark.classList.remove('checked');
                    }
                }
            }
            
            function updateCheckboxData(id, isChecked) {
                // Mapper les IDs aux données
                const dataMap = {
                    'bordersEnabled': ['appearance', 'bordersEnabled'],
                    'borderGlow': ['appearance', 'borderGlow'],
                    'soundEnabled': ['notifications', 'sounds', 'enabled'],
                    'soundMentions': ['notifications', 'sounds', 'mentions'],
                    'vibrationEnabled': ['notifications', 'vibration'],
                    'desktopEnabled': ['notifications', 'desktop', 'enabled'],
                    'desktopPreview': ['notifications', 'desktop', 'preview'],
                    'mobileEnabled': ['notifications', 'mobile'],
                    'notifNewMessage': ['notifications', 'types', 'newMessage'],
                    'notifGroupMessage': ['notifications', 'types', 'groupMessage'],
                    'notifFriendRequest': ['notifications', 'types', 'friendRequest'],
                    'notifFriendOnline': ['notifications', 'types', 'friendOnline'],
                    'notifPostLikes': ['notifications', 'types', 'postLikes'],
                    'notifPostComments': ['notifications', 'types', 'postComments'],
                    'notifPostMentions': ['notifications', 'types', 'postMentions'],
                    'notifSystemUpdates': ['notifications', 'types', 'systemUpdates'],
                    'notifMaintenance': ['notifications', 'types', 'maintenance'],
                    'notifNewsletter': ['notifications', 'types', 'newsletter']
                };
                
                if (dataMap[id]) {
                    const path = dataMap[id];
                    let obj = settingsData;
                    
                    // Naviguer dans l'objet
                    for (let i = 0; i < path.length - 1; i++) {
                        obj = obj[path[i]];
                    }
                    
                    // Définir la valeur
                    obj[path[path.length - 1]] = isChecked;
                }
            }
            
            function updateThemePreview(theme) {
                const preview = document.querySelector('.theme-preview-content');
                
                // Définir les couleurs selon le thème
                const themes = {
                    'futuriste': {
                        primary: '#0a0e17',
                        secondary: '#1a1f2e',
                        accent: '#00d9ff'
                    },
                    'sombre': {
                        primary: '#121212',
                        secondary: '#1e1e1e',
                        accent: '#00d9ff'
                    },
                    'clair': {
                        primary: '#f8f9fa',
                        secondary: '#e9ecef',
                        accent: '#007bff'
                    },
                    'bleu': {
                        primary: '#0c2461',
                        secondary: '#1e3799',
                        accent: '#4a69bd'
                    },
                    'violet': {
                        primary: '#2c3e50',
                        secondary: '#8e44ad',
                        accent: '#9b59b6'
                    },
                    'vert': {
                        primary: '#004d40',
                        secondary: '#00796b',
                        accent: '#4db6ac'
                    }
                };
                
                const colors = themes[theme] || themes['futuriste'];
                
                // Mettre à jour les couleurs CSS
                preview.style.setProperty('--preview-primary', colors.primary);
                preview.style.setProperty('--preview-secondary', colors.secondary);
                preview.style.setProperty('--preview-accent', colors.accent);
                
                // Mettre à jour l'arrière-plan
                const themeHeader = preview.querySelector('.theme-header');
                const themeSidebar = preview.querySelector('.theme-sidebar');
                const themeMain = preview.querySelector('.theme-main');
                const themeBody = preview.querySelector('.theme-body');
                
                themeHeader.style.background = colors.secondary;
                themeSidebar.style.background = colors.secondary;
                themeMain.style.background = 'rgba(255, 255, 255, 0.1)';
                themeBody.style.background = colors.primary;
            }
            
            function saveFormData() {
                // Sauvegarder les données du compte
                settingsData.account.firstName = document.getElementById('accountFirstName').value;
                settingsData.account.lastName = document.getElementById('accountLastName').value;
                settingsData.account.email = document.getElementById('accountEmail').value;
                settingsData.account.phone = document.getElementById('accountPhone').value;
                settingsData.account.location = document.getElementById('accountLocation').value;
                settingsData.account.language = document.getElementById('accountLanguage').value;
                settingsData.account.bio = document.getElementById('accountBio').value;
                
                // Sauvegarder les données d'apparence
                settingsData.appearance.theme = document.querySelector('.theme-option.selected').dataset.theme;
                settingsData.appearance.fontSize = parseInt(fontSizeSlider.value);
                settingsData.appearance.opacity = parseInt(opacitySlider.value);
                
                // Dans une vraie application, on enverrait ces données au serveur
                console.log('Paramètres sauvegardés:', settingsData);
            }
            
            function resetSettingsToDefault() {
                // Réinitialiser aux valeurs par défaut
                const defaultSettings = {
                    account: {
                        firstName: "John",
                        lastName: "Doe",
                        email: "john.doe@nexus.chat",
                        phone: "+33 1 23 45 67 89",
                        location: "Paris, France",
                        language: "fr",
                        bio: "Passionné par les technologies émergentes, l'IA et le développement web. J'aime créer des expériences utilisateur innovantes et partager mes connaissances avec la communauté Nexus."
                    },
                    appearance: {
                        theme: "futuriste",
                        fontSize: 3,
                        opacity: 70,
                        bordersEnabled: true,
                        borderGlow: true,
                        darkMode: "auto"
                    },
                    notifications: {
                        sounds: {
                            enabled: true,
                            mentions: false
                        },
                        vibration: true,
                        desktop: {
                            enabled: true,
                            preview: false
                        },
                        mobile: true,
                        types: {
                            newMessage: true,
                            groupMessage: true,
                            friendRequest: true,
                            friendOnline: false,
                            postLikes: true,
                            postComments: true,
                            postMentions: false,
                            systemUpdates: true,
                            maintenance: false,
                            newsletter: false
                        }
                    }
                };
                
                // Copier les valeurs par défaut
                Object.assign(settingsData, JSON.parse(JSON.stringify(defaultSettings)));
                
                // Recharger l'interface
                loadSettingsData();
            }
            
            function showNotification(message) {
                // Créer une notification
                const notification = document.createElement('div');
                notification.style.position = 'fixed';
                notification.style.bottom = '20px';
                notification.style.right = '20px';
                notification.style.background = 'var(--success)';
                notification.style.color = 'var(--primary)';
                notification.style.padding = '15px 20px';
                notification.style.borderRadius = '10px';
                notification.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.3)';
                notification.style.zIndex = '1000';
                notification.style.display = 'flex';
                notification.style.alignItems = 'center';
                notification.style.gap = '10px';
                notification.style.fontWeight = '600';
                notification.innerHTML = `
                    <i class="fas fa-check-circle"></i>
                    ${message}
                `;
                
                document.body.appendChild(notification);
                
                // Animation d'apparition
                notification.style.transform = 'translateY(100px)';
                notification.style.opacity = '0';
                
                setTimeout(() => {
                    notification.style.transition = 'all 0.5s ease';
                    notification.style.transform = 'translateY(0)';
                    notification.style.opacity = '1';
                }, 10);
                
                // Disparition après 3 secondes
                setTimeout(() => {
                    notification.style.transform = 'translateY(100px)';
                    notification.style.opacity = '0';
                    
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 500);
                }, 3000);
            }
        });
    </script>
</body>
</html>