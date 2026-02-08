<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Chat | Interface de communication futuriste</title>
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
            --user-msg: rgba(0, 217, 255, 0.15);
            --other-msg: rgba(255, 255, 255, 0.05);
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


        .header-controls {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .status-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .status-indicator:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--online);
            box-shadow: 0 0 8px var(--online);
        }

        .status-text {
            font-weight: 500;
            font-size: 0.9rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            text-decoration: none;
            color: azure;
        }

        .avatar {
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

        .username {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .main-container {
            display: flex;
            flex: 1;
            overflow: hidden;
            padding: 0;
        }

        .sidebar {
            width: 300px;
            background-color: rgba(26, 31, 46, 0.7);
            border-right: 1px solid rgba(0, 217, 255, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            backdrop-filter: blur(10px);
            flex-shrink: 0;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 10px 15px;
            gap: 10px;
        }

        .search-bar i {
            color: var(--text-dim);
        }

        .search-bar input {
            background: transparent;
            border: none;
            color: var(--text);
            width: 100%;
            font-size: 0.9rem;
            outline: none;
        }

        .search-bar input::placeholder {
            color: var(--text-dim);
        }

        .channels-list, .contacts-list {
            flex: 1;
            overflow-y: auto;
            padding: 15px 0;
        }

        .section-title {
            padding: 0 20px 10px;
            color: var(--text-dim);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .channel-item, .contact-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            gap: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: azure;
        }

        .channel-item:hover, .contact-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .channel-item.active, .contact-item.active {
            background: rgba(0, 217, 255, 0.1);
            border-left: 3px solid var(--accent);
        }

        .channel-icon, .contact-avatar {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 217, 255, 0.1);
            color: var(--accent);
            font-size: 1.2rem;
        }

        .contact-avatar {
            border-radius: 50%;
            position: relative;
        }

        .contact-status {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 2px solid var(--secondary);
        }

        .status-online {
            background-color: var(--online);
            box-shadow: 0 0 5px var(--online);
        }

        .status-away {
            background-color: var(--away);
            box-shadow: 0 0 5px var(--away);
        }

        .status-offline {
            background-color: var(--offline);
            box-shadow: 0 0 5px var(--offline);
        }

        .channel-info, .contact-info {
            flex: 1;
        }

        .channel-name, .contact-name {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .last-message, .contact-status-text {
            font-size: 0.8rem;
            color: var(--text-dim);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .message-time, .unread-count {
            font-size: 0.7rem;
            color: var(--text-dim);
        }

        .unread-count {
            background: var(--accent);
            color: var(--primary);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.7rem;
        }

        .chat-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            height: 85vh;
        }

        .chat-header {
            padding: 20px;
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(26, 31, 46, 0.5);
        }

        .chat-header-info {
            flex: 1;
        }

        .chat-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--text);
        }

        .chat-subtitle {
            font-size: 0.9rem;
            color: var(--text-dim);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chat-actions {
            display: flex;
            gap: 15px;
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

        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .message-date {
            text-align: center;
            color: var(--text-dim);
            font-size: 0.8rem;
            margin: 10px 0;
            position: relative;
        }

        .message-date::before, .message-date::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 30%;
            height: 1px;
            background: rgba(0, 217, 255, 0.2);
        }

        .message-date::before {
            left: 5%;
        }

        .message-date::after {
            right: 5%;
        }

        .message {
            display: flex;
            gap: 15px;
            max-width: 70%;
            animation: messageAppear 0.3s ease;
        }

        @keyframes messageAppear {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.user-message {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .user-message .message-avatar {
            background: linear-gradient(135deg, var(--accent), #0099cc);
        }

        .other-message .message-avatar {
            background: linear-gradient(135deg, #8a2be2, #4b0082);
        }

        .message-content {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .message-bubble {
            padding: 12px 15px;
            border-radius: 15px;
            position: relative;
            word-wrap: break-word;
            line-height: 1.4;
        }

        .user-message .message-bubble {
            background-color: var(--user-msg);
            border-top-right-radius: 5px;
            color: var(--text);
            border: 1px solid rgba(0, 217, 255, 0.2);
        }

        .other-message .message-bubble {
            background-color: var(--other-msg);
            border-top-left-radius: 5px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .message-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.8rem;
        }

        .message-sender {
            font-weight: 600;
        }

        .user-message .message-sender {
            color: var(--accent);
        }

        .message-time {
            color: var(--text-dim);
        }

        .user-message .message-info {
            justify-content: flex-end;
        }

        .message-status {
            font-size: 0.7rem;
            color: var(--accent);
        }

        .message-input-container {
            padding: 20px;
            border-top: 1px solid rgba(0, 217, 255, 0.1);
            background: rgba(26, 31, 46, 0.5);
            display: flex;
            position: fixed;
            margin-top: 77vh;
            width: 100vw;
        }

        .input-area {
            display: flex;
            align-items: center;
            gap: 15px;
            width: 70vw;
        }

        .input-tools {
            display: flex;
            gap: 10px;
        }

        .input-tool {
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
        }

        .input-tool:hover {
            background: rgba(0, 217, 255, 0.1);
            color: var(--accent);
        }

        .message-input {
            flex: 1;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 217, 255, 0.1);
            border-radius: 25px;
            padding: 12px 20px;
            color: var(--text);
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .message-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 10px var(--accent-glow);
        }

        .send-button {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #0099cc);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
            color: var(--primary);
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px var(--accent-glow);
        }

        .send-button:hover {
            transform: scale(1.1);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .send-button:active {
            transform: scale(0.95);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: absolute;
                left: 0;
                top: 70px;
                height: calc(100vh - 70px);
                z-index: 90;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .username {
                display: none;
            }

            .message {
                max-width: 85%;
            }

            .floating-element {
                display: none;
            }
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: var(--text);
            font-size: 1.5rem;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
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
    <a href="index.php" class="logo">
      <i class="fas fa-comments"></i>
      <span>NEXUS CHAT</span>
    </a>

    <nav class="nav-links">
      <a href="index.php?route=message">
        <i class="fas fa-comment-dots"></i>
        <span>Chat</span>
      </a>
      <a href="index.php?route=publication" class="active">
        <i class="fas fa-newspaper"></i>
        <span>Publications</span>
      </a>
      <a href="index.php?route=profile">
        <i class="fas fa-user-circle"></i>
        <span>Profil</span>
      </a>
      <a href="index.php?route=notification">
        <i class="fas fa-bell"></i>
        <span>Notification</span>
      </a>
       <a href="index.php?route=deconnexion">
        <i class="fa-solid fa-right-bracket"></i>
        <span>Se deconnecter</span>
      </a>
      
    </nav>

    <a href="index.php?route=profile" class="user-profile">
      <?php if(empty($affiches['photo_profile'])):?>
      <div class="avatar">
        <?= strtoupper(substr($affiches['nom'], 0, 1))  ?><?=strtoupper(substr($affiches['prenom'],0,1)) ?>
      </div>
      <?php else:?>
      <div class="avatar">
        <img src="<?=$affiches['photo_profile']?>" alt="" style="border-radius: 50%; height: 100%; width:100%">
      </div>
      <?php endif;?>
      <div class="username"><?= $affiches['nom']?> <?= $affiches['prenom']?></div>
      
    </a>
    
        <a href="index.php?route=parametre" class="chat-action-btn" title="Paramètres">
            <i class="fas fa-cog"></i>
        </a>

  </header>

    <!-- Conteneur principal -->
    <div class="main-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Rechercher une conversation...">
                </div>
            </div>
            
            <div class="channels-list">
                <div class="section-title">Canaux</div>
                <div class="channel-item active" data-channel="general">
                    <div class="channel-icon">
                        <i class="fas fa-hashtag"></i>
                    </div>
                    <div class="channel-info">
                        <div class="channel-name">Général</div>
                        <div class="last-message">Bienvenue sur Nexus Chat !</div>
                    </div>
                    <div class="unread-count">3</div>
                </div>
                
                <div class="channel-item" data-channel="tech">
                    <div class="channel-icon">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <div class="channel-info">
                        <div class="channel-name">Technologie</div>
                        <div class="last-message">Nouvelle mise à jour IA disponible</div>
                    </div>
                </div>
                
                <div class="channel-item" data-channel="gaming">
                    <div class="channel-icon">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <div class="channel-info">
                        <div class="channel-name">Gaming</div>
                        <div class="last-message">Tournament ce weekend</div>
                    </div>
                    <div class="unread-count">12</div>
                </div>
                
                <div class="channel-item" data-channel="design">
                    <div class="channel-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <div class="channel-info">
                        <div class="channel-name">Design</div>
                        <div class="last-message">Sarah: J'ai partagé les nouvelles maquettes</div>
                    </div>
                </div>
            </div>
            
            <div class="contacts-list">
                <div class="section-title">Contacts</div>
                <?php foreach($contacts as $select_user):?>
                <a href="index.php?route=message&id=<?=$select_user['id']; ?>" class="contact-item active" data-contact="alex">
                    <div class="contact-avatar">
                        
                <span>
                    <?php if(empty($select_user['photo_profile'])):?>
                    <div class="avatar"><?= strtoupper(substr($select_user['nom'], 0, 1))  ?><?=strtoupper(substr($select_user['prenom'],0,1)) ?></div>
                    <?php else:?>
                    <div class="avatar"><img src="<?=$select_user['photo_profile']?>" alt="" style="border-radius: 50%; height: 100%; width:100%"></div>
                    <?php endif;?>
                </span>
                        <div class="contact-status status-online"></div>
                    </div>
                    <div class="contact-info">
                        <div class="username"><?= $select_user['nom']?> <?= $select_user['prenom']?></div>
                        <div class="contact-status-text">Développeur IA</div>
                    </div>
                    <div class="message-time">11:30</div>
                    </a>
                <?php
            
            endforeach;?>
            
                
                <!-- <div class="contact-item" data-contact="sarah">
                    <div class="contact-avatar">
                        <span>SC</span>
                        <div class="contact-status status-online"></div>
                    </div>
                    <div class="contact-info">
                        <div class="contact-name">Sarah Chen</div>
                        <div class="contact-status-text">Designer UX/UI</div>
                    </div>
                    <div class="message-time">10:15</div>
                </div>
                
                <div class="contact-item" data-contact="marcus">
                    <div class="contact-avatar">
                        <span>MR</span>
                        <div class="contact-status status-away"></div>
                    </div>
                    <div class="contact-info">
                        <div class="contact-name">Marcus Rivera</div>
                        <div class="contact-status-text">Absent</div>
                    </div>
                    <div class="message-time">Hier</div>
                </div>
                
                <div class="contact-item" data-contact="lena">
                    <div class="contact-avatar">
                        <span>LK</span>
                        <div class="contact-status status-offline"></div>
                    </div>
                    <div class="contact-info">
                        <div class="contact-name">Lena Kowalski</div>
                        <div class="contact-status-text">Hors ligne</div>
                    </div>
                    <div class="message-time">23/10</div>
                </div>
                
                <div class="contact-item" data-contact="kai">
                    <div class="contact-avatar">
                        <span>KT</span>
                        <div class="contact-status status-online"></div>
                    </div>
                    <div class="contact-info">
                        <div class="contact-name">Kai Tanaka</div>
                        <div class="contact-status-text">Ingénieur Quantique</div>
                    </div>
                    <div class="message-time">22/10</div>
                </div> -->
            </div>
        </div>
        
        <!-- Zone de chat -->
        <div class="chat-container">
            <div class="chat-header">
                <div class="chat-header-info">
                    <div class="chat-title"># Général</div>
                    <div class="chat-subtitle">
                        <i class="fas fa-user-friends"></i>
                        <span>12 membres en ligne</span>
                    </div>
                </div>
                
                <div class="chat-actions">
                    <div class="chat-action-btn" title="Rechercher">
                        <i class="fas fa-search"></i>
                    </div>
                    <a href="index.php?route=notification" class="chat-action-btn" title="Notifications">
                        <i class="fas fa-bell"></i>
                    </a>
                    <a href="index.php?route=parametre" class="chat-action-btn" title="Paramètres">
                        <i class="fas fa-cog"></i>
                    </a>
                </div>
            </div>
            
            <div class="messages-container" id="messagesContainer">
                <div class="message-date">Aujourd'hui</div>
                
                <?php if(!isset($_GET['id'])):?>

                    <span>
                        <svg style="width: 30vw; height: 30vh; margin: 100px;margin-left: 25vw; "
                          xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                         class="size-6">
                          <path stroke-linecap="round" stroke-linejoin="round"
                         d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                       </svg>
                    </span>
                <?php else: ?>
                <?php foreach($select_chats as $selects_chats): ?>
                
                <!-- <div class="message other-message">
                    <div class="message-avatar">
                        <?php if(empty($receiver['photo_profile'])):?>
                    <div class="avatar"><?= strtoupper(substr($receiver['nom'], 0, 1))  ?><?=strtoupper(substr($receiver['prenom'],0,1)) ?></div>
                    <?php else:?>
                    <div class="avatar"><img src="<?=$receiver['photo_profile']?>" alt="" style="border-radius: 50%; height: 100%; width:100%"></div>
                    <?php endif;?>
                    </div>
                    <div class="message-content">
                        <div class="message-info">
                            <div class="message-sender"><?=$receiver['nom'] ?></div>
                            <div class="message-time">09:15</div>
                        </div>
                        <div class="message-bubble">
                             <?= $selects_chats['contents']?>
                        </div>
                    </div>
                </div> -->
                 <div class="message-date"><?=$selects_chats['sms_date']?></div>
                <div class="message <?=$id==$selects_chats['user_id']?"user-message":"other-message"?>">
                   <?php if($id==$selects_chats['user_id']){?>
                    <div class="message-avatar">
                    <?php if(empty($select_users['photo_profile'])):?>
                    <div class="avatar"><?= strtoupper(substr($select_users['nom'], 0, 1))  ?><?=strtoupper(substr($select_users['prenom'],0,1)) ?></div>
                    <?php else:?>
                    <div class="avatar"><img src="<?=$select_users['photo_profile']?>" alt="" style="border-radius: 50%; height: 100%; width:100%"></div>
                    <?php endif;?>
                    </div>
                    <div class="message-content">
                        <div class="message-info">
                            <div class="message-sender">Vous</div>
                            <div class="message-time"><?=$selects_chats['time']?></div>
                            <div class="message-status"><i class="fas fa-check-double"></i></div>
                        </div>
                        <div class="message-bubble">
                            <?= $selects_chats['contents']?>
                        </div>
                    </div>


                  <?php }
                  else {?> 
                    
                   <div class="message-avatar">
                        <?php if(empty($receiver['photo_profile'])):?>
                    <div class="avatar"><?= strtoupper(substr($receiver['nom'], 0, 1))  ?><?=strtoupper(substr($receiver['prenom'],0,1)) ?></div>
                    <?php else:?>
                    <div class="avatar"><img src="<?=$receiver['photo_profile']?>" alt="" style="border-radius: 50%; height: 100%; width:100%"></div>
                    <?php endif;?>
                    </div>
                    <div class="message-content">
                        <div class="message-info">
                            <div class="message-sender"><?=$receiver['nom'] ?></div>
                            <div class="message-time"><?=$selects_chats['time']?></div>
                        </div>
                        <div class="message-bubble">
                             <?= $selects_chats['contents']?>
                        </div>
                    </div>

                 <?php }
                    
                    ?> 
                </div>
                
                <!-- <div class="message user-message">
                    <div class="message-avatar">
                    <?php if(empty($select_users['photo_profile'])):?>
                    <div class="avatar"><?= strtoupper(substr($select_users['nom'], 0, 1))  ?><?=strtoupper(substr($select_users['prenom'],0,1)) ?></div>
                    <?php else:?>
                    <div class="avatar"><img src="<?=$select_users['photo_profile']?>" alt="" style="border-radius: 50%; height: 100%; width:100%"></div>
                    <?php endif;?>
                    </div>
                    <div class="message-content">
                        <div class="message-info">
                            <div class="message-sender">Vous</div>
                            <div class="message-time">09:17</div>
                            <div class="message-status"><i class="fas fa-check-double"></i></div>
                        </div>
                        <div class="message-bubble">
                            <?= $selects_chats['contents']?>
                        </div>
                    </div>
                </div> -->
                <?php endforeach; ?>
                
            </div>
            
            <div class="message-input-container">
                <form action="" method="post">
                <div class="input-area">
                    <div class="input-tools">
                        <div class="input-tool" title="Ajouter un fichier">
                            <i class="fas fa-paperclip"></i>
                        </div>
                        <div class="input-tool" title="Émojis">
                            <i class="far fa-smile"></i>
                        </div>
                        <div class="input-tool" title="Enregistrement vocal">
                            <i class="fas fa-microphone"></i>
                        </div>
                    </div>
                    
                    <input type="text" name="message" class="message-input" id="messageInput" placeholder="Écrivez votre message ici...">
                    
                    <button name="envoyer" type="submit" class="send-button" id="sendButton">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
                </form>
            </div>
            <?php endif;?>
            
        </div>
    </div>
    

    <script>
        // Création des particules animées
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 20;
            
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
            
            // Gestion du statut
            const statusIndicator = document.getElementById('statusIndicator');
            const statusDot = document.getElementById('statusDot');
            const statusText = document.getElementById('statusText');
            
            const statuses = [
                { status: 'online', text: 'En ligne', color: 'var(--online)' },
                { status: 'away', text: 'Absent', color: 'var(--away)' },
                { status: 'busy', text: 'Occupé', color: 'var(--offline)' },
                { status: 'offline', text: 'Hors ligne', color: 'var(--text-dim)' }
            ];
            
            let currentStatusIndex = 0;
            
            statusIndicator.addEventListener('click', function() {
                currentStatusIndex = (currentStatusIndex + 1) % statuses.length;
                const newStatus = statuses[currentStatusIndex];
                
                statusDot.style.backgroundColor = newStatus.color;
                statusDot.style.boxShadow = `0 0 8px ${newStatus.color}`;
                statusText.textContent = newStatus.text;
                
                Notification de changement de statut
                addSystemMessage(`Statut changé en "${newStatus.text}"`);
            });
            
            // // Gestion de l'envoi de messages
            // const messageInput = document.getElementById('messageInput');
            // const sendButton = document.getElementById('sendButton');
            // const messagesContainer = document.getElementById('messagesContainer');
            
            // function addMessage(content, isUser = true, sender = 'Vous') {
            //     const messageDiv = document.createElement('div');
            //     messageDiv.className = isUser ? 'message user-message' : 'message other-message';
                
            //     const avatarLetter = sender === 'Vous' ? 'JD' : sender.substring(0, 2);
                
            //     messageDiv.innerHTML = `
            //         <div class="message-avatar">${avatarLetter}</div>
            //         <div class="message-content">
            //             <div class="message-info">
            //                 <div class="message-sender">${sender}</div>
            //                 <div class="message-time">${getCurrentTime()}</div>
            //                 ${isUser ? '<div class="message-status"><i class="fas fa-check"></i></div>' : ''}
            //             </div>
            //             <div class="message-bubble">${content}</div>
            //         </div>
            //     `;
                
            //     messagesContainer.appendChild(messageDiv);
            //     scrollToBottom();
                
            //     // Simuler une réponse automatique pour les messages utilisateur
            //     if (isUser) {
            //         setTimeout(() => {
            //             const responses = [
            //                 "Intéressant ! Pourriez-vous en dire plus ?",
            //                 "Je suis d'accord avec vous.",
            //                 "Merci pour cette information !",
            //                 "Je vais vérifier cela de mon côté.",
            //                 "C'est une excellente idée !"
            //             ];
                        
            //             const randomResponse = responses[Math.floor(Math.random() * responses.length)];
            //             const randomSender = ['Alex Johnson', 'Sarah Chen', 'Kai Tanaka'][Math.floor(Math.random() * 3)];
                        
            //             addMessage(randomResponse, false, randomSender);
            //         }, 1000 + Math.random() * 2000);
            //     }
            // }
            
            // function addSystemMessage(content) {
            //     const systemDiv = document.createElement('div');
            //     systemDiv.className = 'message-date';
            //     systemDiv.textContent = content;
            //     messagesContainer.appendChild(systemDiv);
            //     scrollToBottom();
            // }
            
            // function getCurrentTime() {
            //     const now = new Date();
            //     return `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}`;
            // }
            
            // function scrollToBottom() {
            //     messagesContainer.scrollTop = messagesContainer.scrollHeight;
            // }
            
            // sendButton.addEventListener('click', sendMessage);
            // messageInput.addEventListener('keypress', function(e) {
            //     if (e.key === 'Enter' && !e.shiftKey) {
            //         e.preventDefault();
            //         sendMessage();
            //     }
            // });
            
            // function sendMessage() {
            //     const content = messageInput.value.trim();
            //     if (content) {
            //         addMessage(content, true, 'Vous');
            //         messageInput.value = '';
                    
                    // Mettre à jour le dernier message dans la sidebar
            //         const activeChannel = document.querySelector('.channel-item.active');
            //         if (activeChannel) {
            //             const lastMessage = activeChannel.querySelector('.last-message');
            //             if (lastMessage) {
            //                 lastMessage.textContent = content.length > 30 ? content.substring(0, 30) + '...' : content;
            //             }
            //         }
            //     }
            // }
            
            // Gestion des canaux/contacts
            const channelItems = document.querySelectorAll('.channel-item, .contact-item');
            channelItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Retirer la classe active de tous les éléments
                    channelItems.forEach(el => el.classList.remove('active'));
                    
                    // Ajouter la classe active à l'élément cliqué
                    this.classList.add('active');
                    
                    // Mettre à jour l'en-tête du chat
                    const chatTitle = document.querySelector('.chat-title');
                    const chatSubtitle = document.querySelector('.chat-subtitle span');
                    
                    if (this.classList.contains('channel-item')) {
                        const channelName = this.querySelector('.channel-name').textContent;
                        chatTitle.textContent = `# ${channelName}`;
                        chatSubtitle.textContent = '12 membres en ligne';
                    } else {
                        const contactName = this.querySelector('.contact-name').textContent;
                        chatTitle.textContent = contactName;
                        chatSubtitle.textContent = 'Contact privé';
                    }
                    
                    // Réinitialiser le compteur de messages non lus
                    const unreadCount = this.querySelector('.unread-count');
                    if (unreadCount) {
                        unreadCount.remove();
                    }
                    
                    // Sur mobile, fermer la sidebar après sélection
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('active');
                    }
                });
            });
            
            // Gestion du menu mobile
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            
            mobileMenuBtn.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
            
            // Fermer la sidebar en cliquant à l'extérieur sur mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 768 && 
                    !sidebar.contains(event.target) && 
                    !mobileMenuBtn.contains(event.target) &&
                    sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            });
            
            // Initialisation
            scrollToBottom();
        });
    </script>
</body>
</html>