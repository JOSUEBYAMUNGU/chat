<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | Nexus Chat</title>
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
            --info: #00d9ff;
            --unread-bg: rgba(0, 217, 255, 0.1);
            --unread-border: rgba(0, 217, 255, 0.3);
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

         .chat-action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--text);
            font-size: 1.1rem;
            text-decoration: none;
        }

        .chat-action-btn:hover {
            background: rgba(0, 217, 255, 0.1);
            color: var(--accent);
            transform: translateY(-3px);
        }


        .notification-header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-count {
            position: relative;
            cursor: pointer;
        }

        .bell-icon {
            font-size: 1.5rem;
            color: var(--text);
            transition: all 0.3s ease;
        }

        .bell-icon:hover {
            color: var(--accent);
        }

        .unread-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--error);
            color: var(--primary);
            font-size: 0.7rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 8px var(--error);
        }

        .user-profile-header {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            text-decoration: none;
            color: azure;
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

        .photo_profil {

            width: 100%;
            height: 100%;
            border-radius: 50%;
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

        .notifications-sidebar {
            width: 300px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            flex-shrink: 0;
        }

        .stats-card {
            background: var(--card-bg);
            border-radius: 15px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .stats-card h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stats-card h3 i {
            color: var(--accent);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .stat-item:hover {
            background: rgba(255, 255, 255, 0.06);
            transform: translateY(-3px);
        }

        .stat-item.active {
            background: rgba(0, 217, 255, 0.1);
            border: 1px solid rgba(0, 217, 255, 0.3);
        }

        .stat-icon {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .stat-icon.message { color: var(--accent); }
        .stat-icon.friend { color: var(--success); }
        .stat-icon.like { color: var(--error); }
        .stat-icon.system { color: var(--warning); }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--text-dim);
        }

        .filter-card {
            background: var(--card-bg);
            border-radius: 15px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .filter-card h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-card h3 i {
            color: var(--accent);
        }

        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .filter-option {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .filter-option:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .filter-option.active {
            background: rgba(0, 217, 255, 0.1);
            border: 1px solid rgba(0, 217, 255, 0.3);
        }

        .filter-checkbox {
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

        .filter-checkbox.checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .filter-checkbox.checked::after {
            content: '✓';
            color: var(--primary);
            font-weight: bold;
            font-size: 0.9rem;
        }

        .filter-label {
            color: var(--text);
            font-size: 0.95rem;
            flex: 1;
        }

        .filter-badge {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text);
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .quick-actions-card {
            background: var(--card-bg);
            border-radius: 15px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .quick-actions-card h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quick-actions-card h3 i {
            color: var(--accent);
        }

        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .action-button {
            padding: 12px 15px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
        }

        .action-button:hover {
            background: rgba(0, 217, 255, 0.1);
            color: var(--accent);
            transform: translateY(-2px);
        }

        .action-button i {
            font-size: 1rem;
        }

        .notifications-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .notifications-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .notifications-header h2 {
            font-size: 2rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notifications-header h2 i {
            color: var(--accent);
        }

        .notifications-actions {
            display: flex;
            gap: 15px;
        }

        .header-button {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-button.primary {
            background: linear-gradient(90deg, var(--accent), #0099cc);
            color: var(--primary);
            box-shadow: 0 0 15px var(--accent-glow);
        }

        .header-button.primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .header-button.secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 217, 255, 0.3);
            color: var(--accent);
        }

        .header-button.secondary:hover {
            background: rgba(0, 217, 255, 0.1);
        }

        .time-filter {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .time-filter-btn {
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid rgba(0, 217, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .time-filter-btn.active {
            background: rgba(0, 217, 255, 0.2);
            border-color: var(--accent);
            color: var(--accent);
        }

        .time-filter-btn:hover:not(.active) {
            background: rgba(255, 255, 255, 0.08);
        }

        .notifications-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .notification-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .group-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 5px;
        }

        .group-date {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text);
        }

        .group-count {
            background: rgba(0, 217, 255, 0.1);
            color: var(--accent);
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .notification-item {
            background: var(--card-bg);
            border-radius: 12px;
            border: 1px solid rgba(0, 217, 255, 0.1);
            padding: 20px;
            display: flex;
            gap: 15px;
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
        }

        .notification-item:hover {
            border-color: rgba(0, 217, 255, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .notification-item.unread {
            background: var(--unread-bg);
            border-color: var(--unread-border);
            border-left: 4px solid var(--accent);
        }

        .notification-item.unread::before {
            content: '';
            position: absolute;
            top: 50%;
            left: -8px;
            transform: translateY(-50%);
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 10px var(--accent-glow);
        }

        .notification-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .notification-icon.message {
            background: rgba(0, 217, 255, 0.1);
            color: var(--accent);
        }

        .notification-icon.friend {
            background: rgba(0, 255, 136, 0.1);
            color: var(--success);
        }

        .notification-icon.like {
            background: rgba(255, 85, 85, 0.1);
            color: var(--error);
        }

        .notification-icon.comment {
            background: rgba(255, 170, 0, 0.1);
            color: var(--warning);
        }

        .notification-icon.system {
            background: rgba(138, 138, 255, 0.1);
            color: #8a8aff;
        }

        .notification-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .notification-title {
            font-weight: 600;
            font-size: 1rem;
            line-height: 1.4;
        }

        .notification-time {
            font-size: 0.85rem;
            color: var(--text-dim);
            flex-shrink: 0;
        }

        .notification-text {
            color: var(--text-dim);
            line-height: 1.5;
            font-size: 0.95rem;
        }

        .notification-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .notification-btn {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notification-btn.primary {
            background: rgba(0, 217, 255, 0.1);
            color: var(--accent);
            border: 1px solid rgba(0, 217, 255, 0.3);
        }

        .notification-btn.primary:hover {
            background: rgba(0, 217, 255, 0.2);
        }

        .notification-btn.secondary {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .notification-btn.secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .notification-btn.danger {
            background: rgba(255, 85, 85, 0.1);
            color: #ff5555;
            border: 1px solid rgba(255, 85, 85, 0.3);
        }

        .notification-btn.danger:hover {
            background: rgba(255, 85, 85, 0.2);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-dim);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: var(--text-dim);
        }

        .empty-state p {
            max-width: 400px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Modal de prévisualisation de notification */
        .notification-modal {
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

        .notification-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .notification-modal-content {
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

        .notification-modal-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .notification-modal-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .notification-modal-title {
            flex: 1;
        }

        .notification-modal-title h3 {
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .notification-modal-time {
            font-size: 0.9rem;
            color: var(--text-dim);
        }

        .close-modal {
            background: rgba(255, 255, 255, 0.05);
            border: none;
            color: var(--text);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-modal:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--accent);
        }

        .notification-modal-body {
            color: var(--text);
            line-height: 1.6;
            margin-bottom: 25px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
        }

        .notification-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-container {
                flex-direction: column;
            }
            
            .notifications-sidebar {
                width: 100%;
            }
            
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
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
            
            .notifications-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .notifications-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .notification-header {
                flex-direction: column;
                gap: 5px;
            }
            
            .notification-actions {
                flex-wrap: wrap;
            }
            
            .floating-element {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .notification-item {
                flex-direction: column;
            }
            
            .notification-icon {
                align-self: flex-start;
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
    
    <!-- Modal de prévisualisation -->
    <div class="notification-modal" id="notificationModal">
        <div class="notification-modal-content">
            <div class="notification-modal-header">
                <div class="notification-modal-icon message" id="modalIcon">
                    <i class="fas fa-comment"></i>
                </div>
                <div class="notification-modal-title">
                    <h3 id="modalTitle">Nouveau message</h3>
                    <div class="notification-modal-time" id="modalTime">Il y a 5 minutes</div>
                </div>
                <button class="close-modal" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="notification-modal-body" id="modalBody">
                Alex Johnson vous a envoyé un nouveau message dans la conversation "Projet Nexus".
            </div>
            
            <div class="notification-modal-actions">
                <button class="notification-btn secondary" id="modalMarkAsRead">
                    <i class="fas fa-check"></i>
                    Marquer comme lu
                </button>
                <button class="notification-btn primary" id="modalAction">
                    <i class="fas fa-external-link-alt"></i>
                    Voir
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
            <a href="index.php?route=message">
                <i class="fas fa-comment-dots"></i>
                <span>Chat</span>
            </a>
            <a href="index.php?route=publication">
                <i class="fas fa-newspaper"></i>
                <span>Publications</span>
            </a>
            <a href="index.php?route=notification" class="active">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
            </a>
            <a href="index.php?route=profile">
                <i class="fas fa-user-circle"></i>
                <span>Profil</span>
            </a>
            <a href="index.php?route=deconnexion">
                <i class="fas fa-compass"></i>
            <span>Se deconnecter</span>
            </a>
        </nav>
        
        <div class="notification-header-actions">
            
           
        <a href="index.php?route=profile" class="user-profile-header">
            <?php
                if (empty($utilisateur["photo_profile"])) {?>
            <div class="avatar-small"><?=strtoupper( substr($utilisateur["nom"], 0, 1));
                ?><?=strtoupper(  substr($utilisateur["prenom"], 0, 1) )?>
            </div>
            <?php }else{?>
            <div class="user-profile-header">
                <div class="avatar-small">

                    <img src="<?= $utilisateur["photo_profile"]  ?>" alt="" class="photo_profil">
                </div>
            <?php } ?>
                <div class="username-small"><?= $utilisateur["nom"]; ?> <?= $utilisateur["prenom"]?></div>
            </div>
        </a>

        <a href="index.php?route=parametre" class="chat-action-btn" title="Paramètres">
            <i class="fas fa-cog"></i>
        </a>
    </header>

    <!-- Contenu principal -->
    <div class="main-container">
        <!-- Sidebar -->
        <div class="notifications-sidebar">
            <!-- Statistiques -->
            <div class="stats-card">
                <h3>
                    <i class="fas fa-chart-bar"></i>
                    Statistiques
                </h3>
                
                <div class="stats-grid">
                    <div class="stat-item active" data-type="all">
                        <div class="stat-icon message">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="stat-number" id="totalCount">42</div>
                        <div class="stat-label">Toutes</div>
                    </div>
                    
                    <div class="stat-item" data-type="message">
                        <div class="stat-icon message">
                            <i class="fas fa-comment"></i>
                        </div>
                        <div class="stat-number" id="messageCount">18</div>
                        <div class="stat-label">Messages</div>
                    </div>
                    
                    <div class="stat-item" data-type="friend">
                        <div class="stat-icon friend">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div class="stat-number" id="friendCount">7</div>
                        <div class="stat-label">Amis</div>
                    </div>
                    
                    <div class="stat-item" data-type="like">
                        <div class="stat-icon like">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="stat-number" id="likeCount">15</div>
                        <div class="stat-label">J'aime</div>
                    </div>
                </div>
            </div>
            
            <!-- Filtres -->
            <div class="filter-card">
                <h3>
                    <i class="fas fa-filter"></i>
                    Filtres
                </h3>
                
                <div class="filter-options">
                    <div class="filter-option active" data-filter="all">
                        <div class="filter-checkbox checked"></div>
                        <span class="filter-label">Toutes les notifications</span>
                        <span class="filter-badge" id="filterAllCount">42</span>
                    </div>
                    
                    <div class="filter-option" data-filter="unread">
                        <div class="filter-checkbox"></div>
                        <span class="filter-label">Non lues</span>
                        <span class="filter-badge" id="filterUnreadCount">12</span>
                    </div>
                    
                    <div class="filter-option" data-filter="messages">
                        <div class="filter-checkbox"></div>
                        <span class="filter-label">Messages</span>
                        <span class="filter-badge" id="filterMessagesCount">18</span>
                    </div>
                    
                    <div class="filter-option" data-filter="social">
                        <div class="filter-checkbox"></div>
                        <span class="filter-label">Social</span>
                        <span class="filter-badge" id="filterSocialCount">22</span>
                    </div>
                    
                    <div class="filter-option" data-filter="system">
                        <div class="filter-checkbox"></div>
                        <span class="filter-label">Système</span>
                        <span class="filter-badge" id="filterSystemCount">2</span>
                    </div>
                </div>
            </div>
            
            <!-- Actions rapides -->
            <div class="quick-actions-card">
                <h3>
                    <i class="fas fa-bolt"></i>
                    Actions rapides
                </h3>
                
                <div class="quick-actions">
                    <button class="action-button" id="markAllReadBtn">
                        <i class="fas fa-check-double"></i>
                        Tout marquer comme lu
                    </button>
                    
                    <button class="action-button" id="clearAllBtn">
                        <i class="fas fa-trash"></i>
                        Tout effacer
                    </button>
                    
                    <button class="action-button" id="settingsBtn">
                        <i class="fas fa-cog"></i>
                        Paramètres de notification
                    </button>
                    
                    <button class="action-button" id="pauseBtn">
                        <i class="fas fa-pause"></i>
                        Pause notifications (1h)
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Contenu des notifications -->
        <div class="notifications-content">
            <div class="notifications-header">
                <h2>
                    <i class="fas fa-bell"></i>
                    Notifications
                </h2>
                
                <div class="notifications-actions">
                    <button class="header-button secondary" id="refreshBtn">
                        <i class="fas fa-sync-alt"></i>
                        Actualiser
                    </button>
                    <button class="header-button primary" id="newNotificationBtn">
                        <i class="fas fa-plus"></i>
                        Nouvelle notification
                    </button>
                </div>
            </div>
            
            <div class="time-filter">
                <button class="time-filter-btn active" data-time="all">Tout</button>
                <button class="time-filter-btn" data-time="today">Aujourd'hui</button>
                <button class="time-filter-btn" data-time="week">Cette semaine</button>
                <button class="time-filter-btn" data-time="month">Ce mois</button>
                <button class="time-filter-btn" data-time="older">Plus ancien</button>
            </div>
            
            <div class="notifications-list" id="notificationsList">
                <!-- Les notifications seront ajoutées ici dynamiquement -->
                  <div class="${iconClass}">
                        <i class="${notification.icon}"></i>
                    </div>
                    
                    <?php if(empty($select_notifs)){?>

                <div class="empty-state" id="emptyState">
                    <i class="fas fa-bell-slash"></i>
                    <h3>Aucune notification</h3>
                    <p>Vous n'avez aucune notification pour le moment. Lorsque vous recevrez des notifications, elles apparaîtront ici.</p>
                </div>

                    <?php }else{?>
                    <div class="notification-content">
                        <div class="notification-header">
                            <?php foreach($select_notifs as $select_notification):?>
                            <div class="notification-title"><?=$select_notification["notif_title"]?></div>
                            <div class="notification-time"><?=$select_notification["notif_date"]?></div>
                        </div>
                        
                        <div class="notification-text"><?=$select_notification["notif_content"]?></div>
                        
                              <?php endforeach;?>
                    </div>
                    <?php }?>
                  
            </div>
                            <!-- <div class="notification-actions">
                                ${notification.actions.map((action, index) => `
                                    <button class="notification-btn ${index === 0 ? 'primary' : 'secondary'}" data-action="${action}">
                                        ${action}
                                    </button>
                                `).join('')}
                                <button class="notification-btn secondary" data-action="delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        ` : ''} -->
                  
            
            
        </div>
    </div>

    <script>
        // // Données de démonstration pour les notifications
        // const demoNotifications = [
        //     {
        //         id: 1,
        //         type: "message",
        //         icon: "fas fa-comment",
        //         title: "Nouveau message d'Alex Johnson",
        //         text: "Alex vous a envoyé un message dans la conversation 'Projet Nexus' : 'As-tu terminé le design de l\'interface ?'",
        //         time: "Il y a 5 minutes",
        //         timestamp: new Date(Date.now() - 5 * 60 * 1000),
        //         unread: true,
        //         actions: ["Voir", "Répondre"]
        //     },
        //     {
        //         id: 2,
        //         type: "friend",
        //         icon: "fas fa-user-plus",
        //         title: "Nouvelle demande d'ami",
        //         text: "Sarah Chen vous a envoyé une demande d'ami. Acceptez pour commencer à discuter.",
        //         time: "Il y a 15 minutes",
        //         timestamp: new Date(Date.now() - 15 * 60 * 1000),
        //         unread: true,
        //         actions: ["Accepter", "Refuser"]
        //     },
        //     {
        //         id: 3,
        //         type: "like",
        //         icon: "fas fa-heart",
        //         title: "Votre publication a été aimée",
        //         text: "Kai Tanaka a aimé votre publication 'L'avenir de l'IA conversationnelle'.",
        //         time: "Il y a 1 heure",
        //         timestamp: new Date(Date.now() - 60 * 60 * 1000),
        //         unread: true,
        //         actions: ["Voir", "Remercier"]
        //     },
        //     {
        //         id: 4,
        //         type: "comment",
        //         icon: "fas fa-comment-dots",
        //         title: "Nouveau commentaire",
        //         text: "Marcus Rivera a commenté votre publication : 'Excellent article ! Les perspectives sont passionnantes.'",
        //         time: "Il y a 2 heures",
        //         timestamp: new Date(Date.now() - 2 * 60 * 60 * 1000),
        //         unread: false,
        //         actions: ["Voir", "Répondre"]
        //     },
        //     {
        //         id: 5,
        //         type: "system",
        //         icon: "fas fa-broadcast-tower",
        //         title: "Mise à jour système disponible",
        //         text: "Une nouvelle version de Nexus Chat (v2.5.0) est disponible. Mettez à jour pour bénéficier des nouvelles fonctionnalités.",
        //         time: "Il y a 3 heures",
        //         timestamp: new Date(Date.now() - 3 * 60 * 60 * 1000),
        //         unread: false,
        //         actions: ["Mettre à jour", "Plus tard"]
        //     },
        //     {
        //         id: 6,
        //         type: "message",
        //         icon: "fas fa-comments",
        //         title: "Nouveau message de groupe",
        //         text: "Nouveau message dans 'Équipe Dev' de Lena Kowalski : 'La réunion est reportée à demain 14h.'",
        //         time: "Il y a 5 heures",
        //         timestamp: new Date(Date.now() - 5 * 60 * 60 * 1000),
        //         unread: false,
        //         actions: ["Voir", "Répondre"]
        //     },
        //     {
        //         id: 7,
        //         type: "friend",
        //         icon: "fas fa-user-check",
        //         title: "Demande d'ami acceptée",
        //         text: "Emma Wilson a accepté votre demande d'ami. Vous pouvez maintenant discuter ensemble.",
        //         time: "Il y a 1 jour",
        //         timestamp: new Date(Date.now() - 24 * 60 * 60 * 1000),
        //         unread: false,
        //         actions: ["Dire bonjour", "Voir le profil"]
        //     },
        //     {
        //         id: 8,
        //         type: "like",
        //         icon: "fas fa-star",
        //         title: "Votre commentaire a été aimé",
        //         text: "Alex Johnson et 3 autres personnes ont aimé votre commentaire sur la publication 'Design d'interfaces 2024'.",
        //         time: "Il y a 2 jours",
        //         timestamp: new Date(Date.now() - 2 * 24 * 60 * 60 * 1000),
        //         unread: false,
        //         actions: ["Voir", "Répondre"]
        //     },
        //     {
        //         id: 9,
        //         type: "system",
        //         icon: "fas fa-shield-alt",
        //         title: "Vérification de sécurité recommandée",
        //         text: "Il est temps de mettre à jour votre mot de passe pour maintenir la sécurité de votre compte.",
        //         time: "Il y a 3 jours",
        //         timestamp: new Date(Date.now() - 3 * 24 * 60 * 60 * 1000),
        //         unread: false,
        //         actions: ["Mettre à jour", "Ignorer"]
        //     },
        //     {
        //         id: 10,
        //         type: "message",
        //         icon: "fas fa-envelope",
        //         title: "Message de bienvenue",
        //         text: "Bienvenue sur Nexus Chat ! Découvrez toutes les fonctionnalités de notre plateforme de communication futuriste.",
        //         time: "Il y a 1 semaine",
        //         timestamp: new Date(Date.now() - 7 * 24 * 60 * 60 * 1000),
        //         unread: false,
        //         actions: ["Découvrir", "Fermer"]
        //     }
        // ];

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
            
        //     // Données et état
        //     let notifications = [...demoNotifications];
        //     let currentFilter = 'all';
        //     let currentTimeFilter = 'all';
        //     let currentTypeFilter = 'all';
            
        //     // Références aux éléments
        //     const notificationsList = document.getElementById('notificationsList');
        //     const emptyState = document.getElementById('emptyState');
        //     const unreadBadge = document.getElementById('unreadBadge');
        //     const totalCount = document.getElementById('totalCount');
        //     const messageCount = document.getElementById('messageCount');
        //     const friendCount = document.getElementById('friendCount');
        //     const likeCount = document.getElementById('likeCount');
            
        //     // Initialiser les statistiques
        //     updateStats();
            
        //     // Afficher les notifications
        //     displayNotifications();
            
        //     // Navigation par type de statistiques
        //     const statItems = document.querySelectorAll('.stat-item');
            
        //     statItems.forEach(item => {
        //         item.addEventListener('click', function() {
        //             const type = this.dataset.type;
                    
        //             // Mettre à jour la sélection
        //             statItems.forEach(stat => stat.classList.remove('active'));
        //             this.classList.add('active');
                    
        //             // Filtrer par type
        //             currentTypeFilter = type;
        //             displayNotifications();
                    
        //             // Mettre à jour les filtres
        //             updateFilterCheckboxes();
        //         });
        //     });
            
        //     // Filtres
        //     const filterOptions = document.querySelectorAll('.filter-option');
            
        //     filterOptions.forEach(option => {
        //         option.addEventListener('click', function() {
        //             const filter = this.dataset.filter;
                    
        //             // Mettre à jour la sélection
        //             filterOptions.forEach(opt => {
        //                 const checkbox = opt.querySelector('.filter-checkbox');
        //                 checkbox.classList.remove('checked');
        //                 opt.classList.remove('active');
        //             });
                    
        //             this.querySelector('.filter-checkbox').classList.add('checked');
        //             this.classList.add('active');
                    
        //             // Appliquer le filtre
        //             currentFilter = filter;
        //             displayNotifications();
                    
        //             // Mettre à jour les statistiques
        //             updateStats();
        //         });
        //     });
            
        //     // Filtres temporels
        //     const timeFilterBtns = document.querySelectorAll('.time-filter-btn');
            
        //     timeFilterBtns.forEach(btn => {
        //         btn.addEventListener('click', function() {
        //             const time = this.dataset.time;
                    
        //             // Mettre à jour la sélection
        //             timeFilterBtns.forEach(b => b.classList.remove('active'));
        //             this.classList.add('active');
                    
        //             // Appliquer le filtre temporel
        //             currentTimeFilter = time;
        //             displayNotifications();
        //         });
        //     });
            
        //     // Actions rapides
        //     const markAllReadBtn = document.getElementById('markAllReadBtn');
        //     const clearAllBtn = document.getElementById('clearAllBtn');
        //     const settingsBtn = document.getElementById('settingsBtn');
        //     const pauseBtn = document.getElementById('pauseBtn');
        //     const refreshBtn = document.getElementById('refreshBtn');
        //     const newNotificationBtn = document.getElementById('newNotificationBtn');
            
        //     markAllReadBtn.addEventListener('click', function() {
        //         // Marquer toutes les notifications comme lues
        //         notifications.forEach(notification => {
        //             notification.unread = false;
        //         });
                
        //         // Mettre à jour l'affichage
        //         displayNotifications();
        //         updateStats();
                
        //         // Afficher une confirmation
        //         showNotification("Toutes les notifications ont été marquées comme lues");
        //     });
            
        //     clearAllBtn.addEventListener('click', function() {
        //         if (notifications.length === 0) {
        //             showNotification("Aucune notification à effacer");
        //             return;
        //         }
                
        //         if (confirm("Êtes-vous sûr de vouloir effacer toutes les notifications ? Cette action est irréversible.")) {
        //             notifications = [];
        //             displayNotifications();
        //             updateStats();
        //             showNotification("Toutes les notifications ont été effacées");
        //         }
        //     });
            
        //     settingsBtn.addEventListener('click', function() {
        //         alert("Ouverture des paramètres de notification...");
        //         // Dans une vraie application, on redirigerait vers la page des paramètres
        //     });
            
        //     pauseBtn.addEventListener('click', function() {
        //         const originalText = this.innerHTML;
        //         this.innerHTML = '<i class="fas fa-check"></i> Notifications en pause (1h)';
        //         this.style.background = 'rgba(255, 170, 0, 0.1)';
        //         this.style.color = 'var(--warning)';
                
        //         showNotification("Notifications en pause pour 1 heure");
                
        //         setTimeout(() => {
        //             this.innerHTML = originalText;
        //             this.style.background = '';
        //             this.style.color = '';
        //             showNotification("Notifications réactivées");
        //         }, 5000); // 5 secondes pour la démo (au lieu de 1 heure)
        //     });
            
        //     refreshBtn.addEventListener('click', function() {
        //         // Animation de rotation
        //         this.style.transition = 'transform 0.5s ease';
        //         this.style.transform = 'rotate(360deg)';
                
        //         // Simuler un rechargement
        //         setTimeout(() => {
        //             this.style.transform = 'rotate(0deg)';
        //             showNotification("Notifications actualisées");
        //         }, 500);
        //     });
            
        //     newNotificationBtn.addEventListener('click', function() {
        //         // Ajouter une nouvelle notification de démonstration
        //         const newId = notifications.length > 0 ? Math.max(...notifications.map(n => n.id)) + 1 : 1;
                
        //         const newNotification = {
        //             id: newId,
        //             type: "message",
        //             icon: "fas fa-comment",
        //             title: "Notification de test",
        //             text: "Ceci est une notification de test générée pour démonstration.",
        //             time: "À l'instant",
        //             timestamp: new Date(),
        //             unread: true,
        //             actions: ["Voir", "Fermer"]
        //         };
                
        //         notifications.unshift(newNotification);
        //         displayNotifications();
        //         updateStats();
                
        //         showNotification("Nouvelle notification ajoutée");
        //     });
            
        //     // Gestion du modal
        //     const notificationModal = document.getElementById('notificationModal');
        //     const closeModal = document.getElementById('closeModal');
        //     const modalMarkAsRead = document.getElementById('modalMarkAsRead');
        //     const modalAction = document.getElementById('modalAction');
            
        //     let currentModalNotification = null;
            
        //     function openNotificationModal(notification) {
        //         currentModalNotification = notification;
                
        //         // Remplir le modal
        //         document.getElementById('modalTitle').textContent = notification.title;
        //         document.getElementById('modalTime').textContent = notification.time;
        //         document.getElementById('modalBody').textContent = notification.text;
                
        //         // Mettre à jour l'icône
        //         const modalIcon = document.getElementById('modalIcon');
        //         modalIcon.className = `notification-modal-icon ${notification.type}`;
        //         modalIcon.innerHTML = `<i class="${notification.icon}"></i>`;
                
        //         // Mettre à jour le bouton d'action
        //         if (notification.actions && notification.actions.length > 0) {
        //             modalAction.innerHTML = `<i class="fas fa-external-link-alt"></i> ${notification.actions[0]}`;
        //         }
                
        //         // Afficher le modal
        //         notificationModal.classList.add('active');
        //         document.body.style.overflow = 'hidden';
        //     }
            
        //     function closeNotificationModal() {
        //         notificationModal.classList.remove('active');
        //         document.body.style.overflow = 'auto';
        //         currentModalNotification = null;
        //     }
            
        //     closeModal.addEventListener('click', closeNotificationModal);
            
        //     modalMarkAsRead.addEventListener('click', function() {
        //         if (currentModalNotification) {
        //             // Marquer comme lu
        //             const notificationIndex = notifications.findIndex(n => n.id === currentModalNotification.id);
        //             if (notificationIndex !== -1) {
        //                 notifications[notificationIndex].unread = false;
        //                 displayNotifications();
        //                 updateStats();
        //                 showNotification("Notification marquée comme lue");
        //             }
        //         }
        //         closeNotificationModal();
        //     });
            
        //     modalAction.addEventListener('click', function() {
        //         if (currentModalNotification) {
        //             // Action selon le type de notification
        //             showNotification(`Action "${currentModalNotification.actions[0]}" exécutée`);
                    
        //             // Si c'est une notification non lue, la marquer comme lue
        //             if (currentModalNotification.unread) {
        //                 const notificationIndex = notifications.findIndex(n => n.id === currentModalNotification.id);
        //                 if (notificationIndex !== -1) {
        //                     notifications[notificationIndex].unread = false;
        //                     displayNotifications();
        //                     updateStats();
        //                 }
        //             }
        //         }
        //         closeNotificationModal();
        //     });
            
        //     // Fermer le modal en cliquant à l'extérieur
        //     notificationModal.addEventListener('click', function(event) {
        //         if (event.target === notificationModal) {
        //             closeNotificationModal();
        //         }
        //     });
            
        //     // Fonctions d'aide
        //     function displayNotifications() {
        //         // Filtrer les notifications
        //         let filteredNotifications = [...notifications];
                
        //         // Filtrer par type (statistiques)
        //         if (currentTypeFilter !== 'all') {
        //             filteredNotifications = filteredNotifications.filter(notification => {
        //                 if (currentTypeFilter === 'message') {
        //                     return notification.type === 'message';
        //                 } else if (currentTypeFilter === 'friend') {
        //                     return notification.type === 'friend';
        //                 } else if (currentTypeFilter === 'like') {
        //                     return notification.type === 'like' || notification.type === 'comment';
        //                 } else if (currentTypeFilter === 'system') {
        //                     return notification.type === 'system';
        //                 }
        //                 return true;
        //             });
        //         }
                
        //         // Filtrer par état (lu/non lu)
        //         if (currentFilter === 'unread') {
        //             filteredNotifications = filteredNotifications.filter(n => n.unread);
        //         } else if (currentFilter === 'messages') {
        //             filteredNotifications = filteredNotifications.filter(n => n.type === 'message');
        //         } else if (currentFilter === 'social') {
        //             filteredNotifications = filteredNotifications.filter(n => 
        //                 n.type === 'friend' || n.type === 'like' || n.type === 'comment'
        //             );
        //         } else if (currentFilter === 'system') {
        //             filteredNotifications = filteredNotifications.filter(n => n.type === 'system');
        //         }
                
        //         // Filtrer par temps
        //         const now = new Date();
        //         if (currentTimeFilter === 'today') {
        //             const startOfDay = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        //             filteredNotifications = filteredNotifications.filter(n => n.timestamp >= startOfDay);
        //         } else if (currentTimeFilter === 'week') {
        //             const startOfWeek = new Date(now.getFullYear(), now.getMonth(), now.getDate() - now.getDay());
        //             filteredNotifications = filteredNotifications.filter(n => n.timestamp >= startOfWeek);
        //         } else if (currentTimeFilter === 'month') {
        //             const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
        //             filteredNotifications = filteredNotifications.filter(n => n.timestamp >= startOfMonth);
        //         } else if (currentTimeFilter === 'older') {
        //             const oneMonthAgo = new Date(now.getFullYear(), now.getMonth() - 1, now.getDate());
        //             filteredNotifications = filteredNotifications.filter(n => n.timestamp < oneMonthAgo);
        //         }
                
        //         // Vider la liste
        //         notificationsList.innerHTML = '';
                
        //         // Grouper par date
        //         const groupedNotifications = groupNotificationsByDate(filteredNotifications);
                
        //         // Afficher les groupes
        //         if (Object.keys(groupedNotifications).length === 0) {
        //             emptyState.style.display = 'block';
        //         } else {
        //             emptyState.style.display = 'none';
                    
        //             Object.keys(groupedNotifications).forEach(dateKey => {
        //                 const group = groupedNotifications[dateKey];
                        
        //                 // Créer l'en-tête du groupe
        //                 const groupHeader = document.createElement('div');
        //                 groupHeader.className = 'group-header';
        //                 groupHeader.innerHTML = `
        //                     <div class="group-date">${dateKey}</div>
        //                     <div class="group-count">${group.length}</div>
        //                 `;
                        
        //                 notificationsList.appendChild(groupHeader);
                        
        //                 // Ajouter chaque notification du groupe
        //                 group.forEach(notification => {
        //                     const notificationElement = createNotificationElement(notification);
        //                     notificationsList.appendChild(notificationElement);
        //                 });
        //             });
        //         }
        //     }
            
        //     function groupNotificationsByDate(notifications) {
        //         const groups = {};
                
        //         notifications.forEach(notification => {
        //             const date = notification.timestamp;
        //             let dateKey;
                    
        //             // Déterminer le libellé de la date
        //             const now = new Date();
        //             const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        //             const yesterday = new Date(today);
        //             yesterday.setDate(yesterday.getDate() - 1);
                    
        //             if (date >= today) {
        //                 dateKey = "Aujourd'hui";
        //             } else if (date >= yesterday) {
        //                 dateKey = "Hier";
        //             } else {
        //                 // Formater la date en français
        //                 dateKey = date.toLocaleDateString('fr-FR', { 
        //                     weekday: 'long',
        //                     day: 'numeric',
        //                     month: 'long'
        //                 });
                        
        //                 // Capitaliser le premier caractère
        //                 dateKey = dateKey.charAt(0).toUpperCase() + dateKey.slice(1);
        //             }
                    
        //             // Ajouter au groupe
        //             if (!groups[dateKey]) {
        //                 groups[dateKey] = [];
        //             }
        //             groups[dateKey].push(notification);
        //         });
                
        //         return groups;
        //     }
            
        //     function createNotificationElement(notification) {
        //         const element = document.createElement('div');
        //         element.className = `notification-item ${notification.unread ? 'unread' : ''}`;
        //         element.dataset.id = notification.id;
                
        //         // Déterminer la classe CSS pour l'icône
        //         let iconClass = 'notification-icon ';
        //         if (notification.type === 'message') iconClass += 'message';
        //         else if (notification.type === 'friend') iconClass += 'friend';
        //         else if (notification.type === 'like') iconClass += 'like';
        //         else if (notification.type === 'comment') iconClass += 'comment';
        //         else if (notification.type === 'system') iconClass += 'system';
                
        //         element.innerHTML = `
        //             <div class="${iconClass}">
        //                 <i class="${notification.icon}"></i>
        //             </div>
                    
        //             <div class="notification-content">
        //                 <div class="notification-header">
        //                     <div class="notification-title">${notification.title}</div>
        //                     <div class="notification-time">${notification.time}</div>
        //                 </div>
                        
        //                 <div class="notification-text">${notification.text}</div>
                        
        //                 ${notification.actions && notification.actions.length > 0 ? `
        //                     <div class="notification-actions">
        //                         ${notification.actions.map((action, index) => `
        //                             <button class="notification-btn ${index === 0 ? 'primary' : 'secondary'}" data-action="${action}">
        //                                 ${action}
        //                             </button>
        //                         `).join('')}
        //                         <button class="notification-btn secondary" data-action="delete">
        //                             <i class="fas fa-trash"></i>
        //                         </button>
        //                     </div>
        //                 ` : ''}
        //             </div>
        //         `;
                
        //         // Ajouter les événements
        //         element.addEventListener('click', function(e) {
        //             // Ne pas ouvrir le modal si on a cliqué sur un bouton d'action
        //             if (!e.target.closest('.notification-btn')) {
        //                 openNotificationModal(notification);
        //             }
        //         });
                
        //         // Gestion des boutons d'action
        //         const actionButtons = element.querySelectorAll('.notification-btn');
        //         actionButtons.forEach(button => {
        //             button.addEventListener('click', function(e) {
        //                 e.stopPropagation(); // Empêcher l'ouverture du modal
                        
        //                 const action = this.dataset.action;
        //                 handleNotificationAction(notification.id, action);
        //             });
        //         });
                
        //         return element;
        //     }
            
        //     function handleNotificationAction(notificationId, action) {
        //         const notificationIndex = notifications.findIndex(n => n.id === notificationId);
        //         if (notificationIndex === -1) return;
                
        //         const notification = notifications[notificationIndex];
                
        //         switch(action) {
        //             case 'Voir':
        //             case 'Accepter':
        //             case 'Répondre':
        //             case 'Remercier':
        //             case 'Mettre à jour':
        //             case 'Dire bonjour':
        //             case 'Découvrir':
        //                 showNotification(`Action "${action}" exécutée pour "${notification.title}"`);
                        
        //                 // Marquer comme lu si c'était non lu
        //                 if (notification.unread) {
        //                     notifications[notificationIndex].unread = false;
        //                     displayNotifications();
        //                     updateStats();
        //                 }
        //                 break;
                        
        //             case 'Refuser':
        //             case 'Plus tard':
        //             case 'Ignorer':
        //             case 'Fermer':
        //                 showNotification(`Action "${action}" exécutée pour "${notification.title}"`);
                        
        //                 // Marquer comme lu si c'était non lu
        //                 if (notification.unread) {
        //                     notifications[notificationIndex].unread = false;
        //                     displayNotifications();
        //                     updateStats();
        //                 }
        //                 break;
                        
        //             case 'delete':
        //                 if (confirm("Supprimer cette notification ?")) {
        //                     notifications.splice(notificationIndex, 1);
        //                     displayNotifications();
        //                     updateStats();
        //                     showNotification("Notification supprimée");
        //                 }
        //                 break;
        //         }
        //     }
            
        //     function updateStats() {
        //         // Compter les notifications par type
        //         const total = notifications.length;
        //         const unread = notifications.filter(n => n.unread).length;
        //         const messages = notifications.filter(n => n.type === 'message').length;
        //         const friends = notifications.filter(n => n.type === 'friend').length;
        //         const likes = notifications.filter(n => n.type === 'like' || n.type === 'comment').length;
        //         const systems = notifications.filter(n => n.type === 'system').length;
                
        //         // Mettre à jour les compteurs
        //         totalCount.textContent = total;
        //         messageCount.textContent = messages;
        //         friendCount.textContent = friends;
        //         likeCount.textContent = likes;
                
        //         // Mettre à jour le badge dans le header
        //         unreadBadge.textContent = unread;
                
        //         // Mettre à jour les compteurs de filtres
        //         document.getElementById('filterAllCount').textContent = total;
        //         document.getElementById('filterUnreadCount').textContent = unread;
        //         document.getElementById('filterMessagesCount').textContent = messages;
        //         document.getElementById('filterSocialCount').textContent = friends + likes;
        //         document.getElementById('filterSystemCount').textContent = systems;
        //     }
            
        //     function updateFilterCheckboxes() {
        //         // Cette fonction met à jour les cases à cocher en fonction du filtre de type
        //         // Pour l'instant, nous gardons les filtres séparés
        //     }
            
        //     function showNotification(message) {
        //         // Créer une notification temporaire
        //         const notification = document.createElement('div');
        //         notification.style.position = 'fixed';
        //         notification.style.bottom = '20px';
        //         notification.style.right = '20px';
        //         notification.style.background = 'var(--success)';
        //         notification.style.color = 'var(--primary)';
        //         notification.style.padding = '15px 20px';
        //         notification.style.borderRadius = '10px';
        //         notification.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.3)';
        //         notification.style.zIndex = '1000';
        //         notification.style.display = 'flex';
        //         notification.style.alignItems = 'center';
        //         notification.style.gap = '10px';
        //         notification.style.fontWeight = '600';
        //         notification.innerHTML = `
        //             <i class="fas fa-check-circle"></i>
        //             ${message}
        //         `;
                
        //         document.body.appendChild(notification);
                
        //         // Animation d'apparition
        //         notification.style.transform = 'translateY(100px)';
        //         notification.style.opacity = '0';
                
        //         setTimeout(() => {
        //             notification.style.transition = 'all 0.5s ease';
        //             notification.style.transform = 'translateY(0)';
        //             notification.style.opacity = '1';
        //         }, 10);
                
        //         // Disparition après 3 secondes
        //         setTimeout(() => {
        //             notification.style.transform = 'translateY(100px)';
        //             notification.style.opacity = '0';
                    
        //             setTimeout(() => {
        //                 document.body.removeChild(notification);
        //             }, 500);
        //         }, 3000);
        //     }
        // });
    </script>
</body>
</html>