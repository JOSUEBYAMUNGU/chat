<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>SparkNET | Interface de communication futuriste</title>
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
    height: 100vh;
    overflow: hidden;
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
    0% {
      transform: translateY(0) translateX(0);
    }

    25% {
      transform: translateY(-100px) translateX(100px);
    }

    50% {
      transform: translateY(0) translateX(200px);
    }

    75% {
      transform: translateY(100px) translateX(100px);
    }

    100% {
      transform: translateY(0) translateX(0);
    }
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

  /* Header avec navigation responsive améliorée */
  header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 5%;
    background-color: rgba(10, 14, 23, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
    gap: 15px;
    flex-shrink: 0;
    height: 70px;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.6rem;
    font-weight: 800;
    color: var(--accent);
    text-shadow: 0 0 10px var(--accent-glow);
    text-decoration: none;
    white-space: nowrap;
    letter-spacing: 1px;
  }

  .logo i {
    font-size: 2rem;
    filter: drop-shadow(0 0 5px var(--accent));
  }

  /* Navigation desktop */
  .nav-links {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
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
    font-size: 0.95rem;
    white-space: nowrap;
  }

  .nav-links a:hover {
    color: var(--accent);
    transform: translateY(-2px);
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
    box-shadow: 0 0 10px var(--accent-glow);
  }

  /* Menu burger pour mobile */
  .menu-toggle {
    display: none;
    font-size: 1.8rem;
    color: var(--accent);
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .menu-toggle:hover {
    transform: scale(1.1);
    text-shadow: 0 0 10px var(--accent-glow);
  }

  .header-controls {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .status-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
  }

  .status-indicator:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-2px);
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
    gap: 8px;
    cursor: pointer;
    text-decoration: none;
    color: azure;
    white-space: nowrap;
  }

  .avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), #0099cc);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
    flex-shrink: 0;
    overflow: hidden;
  }

  .username {
    font-weight: 600;
    font-size: 0.9rem;
  }

  .chat-action-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--text);
    font-size: 1rem;
    text-decoration: none;
    flex-shrink: 0;
  }

  .chat-action-btn:hover {
    background: rgba(0, 217, 255, 0.1);
    color: var(--accent);
    transform: translateY(-3px);
  }

  /* Main container */
  .main-container {
    display: flex;
    flex: 1;
    overflow: hidden;
    padding: 0;
    height: calc(100vh - 70px);
    position: relative;
  }

  /* Sidebar avec contacts - VISIBLE PAR DÉFAUT */
  .sidebar {
    width: 320px;
    background-color: rgba(26, 31, 46, 0.7);
    border-right: 1px solid rgba(0, 217, 255, 0.1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    backdrop-filter: blur(10px);
    flex-shrink: 0;
    transition: transform 0.3s ease;
    height: 100%;
  }

  .sidebar-header {
    padding: 20px;
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
    flex-shrink: 0;
  }

  .search-bar {
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 8px;
    padding: 10px 15px;
    gap: 10px;
    transition: all 0.3s ease;
  }

  .search-bar:focus-within {
    border: 1px solid var(--accent);
    box-shadow: 0 0 10px var(--accent-glow);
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

  .contacts-list {
    flex: 1;
    overflow-y: auto;
    padding: 15px 0;
  }

  .section-title {
    padding: 0 20px 10px;
    color: var(--accent);
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .contact-item {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    gap: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    color: azure;
    border-left: 3px solid transparent;
  }

  .contact-item:hover {
    background: rgba(255, 255, 255, 0.05);
    transform: translateX(5px);
  }

  .contact-item.active {
    background: rgba(0, 217, 255, 0.1);
    border-left: 3px solid var(--accent);
  }

  .contact-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--accent), #0099cc);
    color: var(--primary);
    font-weight: 700;
    font-size: 1.2rem;
    position: relative;
    flex-shrink: 0;
    overflow: hidden;
  }

  .contact-avatar span {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
  }

  .contact-status {
    position: absolute;
    bottom: 2px;
    right: 2px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid var(--secondary);
  }

  .status-online {
    background-color: var(--online);
    box-shadow: 0 0 8px var(--online);
  }

  .status-away {
    background-color: var(--away);
    box-shadow: 0 0 8px var(--away);
  }

  .status-offline {
    background-color: var(--offline);
    box-shadow: 0 0 8px var(--offline);
  }

  .contact-info {
    flex: 1;
    min-width: 0;
  }

  .contact-name {
    font-weight: 600;
    margin-bottom: 3px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .contact-status-text {
    font-size: 0.8rem;
    color: var(--text-dim);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .message-time {
    font-size: 0.7rem;
    color: var(--text-dim);
    white-space: nowrap;
  }

  /* Chat container - Structure modifiée pour input fixe */
  .chat-container {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: rgba(26, 31, 46, 0.3);
    height: 100%;
    position: relative;
  }

  .chat-header {
    padding: 15px 20px;
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
    display: flex;
    align-items: center;
    gap: 15px;
    background: rgba(26, 31, 46, 0.5);
    flex-shrink: 0;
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
    gap: 10px;
  }

  /* Zone des messages - avec hauteur calculée pour laisser place à l'input fixe */
  .messages-wrapper {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    scroll-behavior: smooth;
  }

  .message-date {
    text-align: center;
    color: var(--accent);
    font-size: 0.8rem;
    margin: 10px 0;
    position: relative;
  }

  .message-date::before,
  .message-date::after {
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
    overflow: hidden;
    background: linear-gradient(135deg, var(--accent), #0099cc);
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

  /* Message input - FIXE EN BAS */
  .message-input-container {
    padding: 15px 20px;
    border-top: 1px solid rgba(0, 217, 255, 0.1);
    background: rgba(26, 31, 46, 0.95);
    backdrop-filter: blur(10px);
    flex-shrink: 0;
    width: 100%;
  }

  .input-area {
    display: flex;
    align-items: center;
    gap: 15px;
    width: 100%;
  }

  .input-tools {
    display: flex;
    gap: 8px;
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
    transform: translateY(-2px);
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

  /* Bouton pour afficher/masquer la sidebar sur mobile - ORGANISÉ */
  .sidebar-toggle {
    display: none;
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), #0099cc);
    color: var(--primary);
    font-size: 1.5rem;
    cursor: pointer;
    z-index: 99;
    box-shadow: 0 0 20px var(--accent-glow);
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    border: none;
  }

  .sidebar-toggle:hover {
    transform: scale(1.1);
  }

  /* Style pour le bouton dans le message d'accueil */
  .welcome-contact-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px 24px;
    background: linear-gradient(135deg, var(--accent), #0099cc);
    color: var(--primary);
    border: none;
    border-radius: 30px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 0 15px var(--accent-glow);
    margin-top: 20px;
  }

  .welcome-contact-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 25px var(--accent-glow);
  }

  /* Flèche pour remonter en haut */
  .scroll-top-btn {
    position: fixed;
    bottom: 160px;
    right: 20px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--accent);
    color: var(--primary);
    font-size: 1.2rem;
    cursor: pointer;
    z-index: 98;
    box-shadow: 0 0 15px var(--accent-glow);
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    border: none;
    display: none;
  }

  .scroll-top-btn.show {
    display: flex;
  }

  .scroll-top-btn:hover {
    transform: scale(1.1);
  }

  /* Responsive Design */

  /* Desktop moyen */
  @media (max-width: 1200px) {
    .sidebar {
      width: 280px;
    }
  }

  /* Tablette paysage */
  @media (max-width: 1024px) {
    .sidebar {
      width: 260px;
    }

    .nav-links {
      gap: 15px;
    }

    .nav-links a span {
      display: none;
    }

    .nav-links a i {
      font-size: 1.2rem;
    }
  }

  /* Tablette portrait */
  @media (max-width: 880px) {
    header {
      flex-wrap: wrap;
      padding: 10px 5%;
      height: auto;
      min-height: 60px;
    }

    .logo {
      font-size: 1.4rem;
      order: 0;
    }

    .menu-toggle {
      display: block;
      order: 1;
    }

    .nav-links {
      display: none;
      width: 100%;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      padding: 20px 0;
      background-color: rgba(10, 14, 23, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 12px;
      margin-top: 10px;
      order: 3;
    }

    .nav-links.show {
      display: flex;
    }

    .nav-links a {
      width: 100%;
      text-align: center;
      padding: 12px;
      justify-content: center;
    }

    .nav-links a span {
      display: inline-block;
    }

    .nav-links a.active::after {
      width: 30%;
      left: 35%;
    }

    .header-controls {
      order: 2;
    }

    .status-indicator {
      padding: 6px 10px;
    }

    .status-text {
      display: none;
    }

    .username {
      display: none;
    }

    .main-container {
      height: calc(100vh - 60px);
    }
  }

  /* Mobile */
  @media (max-width: 768px) {
    .main-container {
      position: relative;
    }

    .sidebar {
      position: absolute;
      left: 0;
      top: 0;
      width: 85%;
      max-width: 320px;
      height: 100%;
      z-index: 90;
      transform: translateX(-100%);
      transition: transform 0.3s ease;
    }

    .sidebar.active {
      transform: translateX(0);
    }

    .sidebar-toggle {
      display: flex;
      bottom: 90px;
      right: 15px;
      width: 55px;
      height: 55px;
      font-size: 1.3rem;
    }

    .chat-header {
      padding: 12px 15px;
    }

    .chat-title {
      font-size: 1.1rem;
    }

    .chat-actions {
      gap: 5px;
    }

    .chat-action-btn {
      width: 35px;
      height: 35px;
      font-size: 0.9rem;
    }

    .message {
      max-width: 85%;
    }

    .input-tools {
      display: none;
    }

    .message-input {
      padding: 10px 15px;
      font-size: 0.9rem;
    }

    .send-button {
      width: 45px;
      height: 45px;
      font-size: 1rem;
    }

    .floating-element {
      display: none;
    }

    .message-input-container {
      padding: 10px 15px;
    }

    .scroll-top-btn {
      bottom: 155px;
      right: 15px;
      width: 45px;
      height: 45px;
      font-size: 1rem;
    }
  }

  /* Petit mobile */
  @media (max-width: 480px) {
    .logo {
      font-size: 1.2rem;
    }

    .logo i {
      font-size: 1.5rem;
    }

    .avatar {
      width: 32px;
      height: 32px;
      font-size: 0.9rem;
    }

    .sidebar {
      width: 90%;
    }

    .contact-item {
      padding: 10px 15px;
    }

    .contact-avatar {
      width: 40px;
      height: 40px;
      font-size: 1rem;
    }

    .message {
      max-width: 90%;
    }

    .message-bubble {
      padding: 10px 12px;
      font-size: 0.9rem;
    }

    .sidebar-toggle {
      bottom: 80px;
      right: 10px;
      width: 50px;
      height: 50px;
      font-size: 1.2rem;
    }

    .scroll-top-btn {
      bottom: 140px;
      right: 10px;
      width: 40px;
      height: 40px;
      font-size: 0.9rem;
    }

    .message-input-container {
      padding: 8px 12px;
    }
  }

  /* Support des écrans tactiles */
  @media (hover: none) and (pointer: coarse) {
    .contact-item:hover {
      background: none;
      transform: none;
    }

    .contact-item:active {
      background: rgba(255, 255, 255, 0.05);
    }

    .input-tool:hover {
      background: rgba(255, 255, 255, 0.05);
      color: var(--text);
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

  <!-- Header avec navigation responsive -->
  <header>
    <a href="index.php" class="logo">
      <i class="fas fa-comments"></i>
      <span>SparkNET</span>
    </a>

    <!-- Menu burger pour mobile -->
    <div class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </div>

    <!-- Navigation -->
    <nav class="nav-links" id="navLinks">
      <a href="index.php?route=message" class="active">
        <i class="fas fa-comment-dots"></i>
        <span>Chat</span>
      </a>
      <a href="index.php?route=publication">
        <i class="fas fa-newspaper"></i>
        <span>Publications</span>
      </a>
      <a href="index.php?route=profile">
        <i class="fas fa-user-circle"></i>
        <span>Profil</span>
      </a>
      <a href="index.php?route=notification">
        <i class="fas fa-bell"></i>
        <span>Notifications</span>
      </a>
      <a href="index.php?route=deconnexion">
        <i class="fa-solid fa-right-bracket"></i>
        <span>Déconnexion</span>
      </a>
    </nav>

    <div class="header-controls">
      <!-- Indicateur de statut -->
      <div class="status-indicator" id="statusIndicator">
        <div class="status-dot" id="statusDot"></div>
        <span class="status-text" id="statusText">En ligne</span>
      </div>

      <!-- Profil utilisateur -->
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
        <span class="username"><?= $affiches['nom']?> <?= $affiches['prenom']?></span>
      </a>

      <!-- Paramètres -->
      <a href="index.php?route=parametre" class="chat-action-btn" title="Paramètres">
        <i class="fas fa-cog"></i>
      </a>
    </div>
  </header>

  <!-- Conteneur principal -->
  <div class="main-container">
    <!-- Sidebar avec contacts - VISIBLE PAR DÉFAUT -->
    <div class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <div class="search-bar">
          <i class="fas fa-search"></i>
          <input type="text" placeholder="Rechercher un contact...">
        </div>
      </div>

      <div class="contacts-list">
        <div class="section-title">Contacts</div>
        <?php if(!empty($contacts)): ?>
        <?php 
          // Trier les contacts par ordre alphabétique ou par dernier message
          $sorted_contacts = $contacts;
          // Si vous voulez trier par nom
          usort($sorted_contacts, function($a, $b) {
              return strcmp($a['nom'] . ' ' . $a['prenom'], $b['nom'] . ' ' . $b['prenom']);
          });
          ?>
        <?php foreach($sorted_contacts as $select_user): ?>
        <a href="index.php?route=message&id=<?=$select_user['id']; ?>"
          class="contact-item <?= (isset($_GET['id']) && $_GET['id'] == $select_user['id']) ? 'active' : '' ?>"
          data-contact="<?= $select_user['id'] ?>">
          <div class="contact-avatar">
            <?php if(empty($select_user['photo_profile'])): ?>
            <span><?= strtoupper(substr($select_user['nom'], 0, 1)) ?><?= strtoupper(substr($select_user['prenom'], 0, 1)) ?></span>
            <?php else: ?>
            <img src="<?= $select_user['photo_profile'] ?>" alt="" style="border-radius: 50%; height: 100%; width:100%">
            <?php endif; ?>
            <div class="contact-status status-online"></div>
          </div>
          <div class="contact-info">
            <div class="contact-name"><?= $select_user['nom'] ?> <?= $select_user['prenom'] ?></div>
            <div class="contact-status-text">Développeur</div>
          </div>
          <div class="message-time">11:30</div>
        </a>
        <?php endforeach; ?>
        <?php else: ?>
        <div style="text-align: center; padding: 30px; color: var(--text-dim);">
          <i class="fas fa-users" style="font-size: 2rem; margin-bottom: 10px; opacity: 0.3;"></i>
          <p>Aucun contact disponible</p>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Bouton pour afficher/masquer la sidebar sur mobile - ORGANISÉ À 90px DU BAS -->
    <button class="sidebar-toggle" id="sidebarToggle">
      <i class="fas fa-users"></i>
    </button>

    <!-- Zone de chat -->
    <div class="chat-container">
      <div class="chat-header">
        <div class="chat-header-info">
          <?php if(isset($_GET['id']) && !empty($receiver)): ?>
          <div class="chat-title"><?= $receiver['nom'] ?> <?= $receiver['prenom'] ?></div>
          <div class="chat-subtitle">
            <i class="fas fa-circle" style="color: var(--online); font-size: 0.6rem;"></i>
            <span>En ligne</span>
          </div>
          <?php else: ?>
          <div class="chat-title">Chat général</div>
          <div class="chat-subtitle">
            <i class="fas fa-user-friends"></i>
            <span><?= !empty($contacts) ? count($contacts) : 0 ?> contacts</span>
          </div>
          <?php endif; ?>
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

      <!-- Messages wrapper avec scroll -->
      <div class="messages-wrapper" id="messagesWrapper">
        <?php if(!isset($_GET['id'])): ?>
        <!-- Message quand aucun chat n'est sélectionné -->
        <div
          style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: var(--text-dim); text-align: center; padding: 20px;">
          <i class="fas fa-comments" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.3;"></i>
          <h3 style="font-size: 1.5rem; margin-bottom: 10px; color: var(--text);">Bienvenue sur SparkNET</h3>
          <p style="max-width: 400px;">Sélectionnez un contact dans la liste pour commencer à discuter</p>
          <button class="welcome-contact-btn" id="welcomeContactBtn">
            <i class="fas fa-users"></i>
            Voir les contacts
          </button>
        </div>
        <?php else: ?>
        <?php if(!empty($select_chats)): ?>
        <?php 
            // Trier les messages par date croissante (du plus ancien au plus récent)
            // pour que l'affichage commence par le haut avec les plus anciens
            $sorted_messages = $select_chats;
            usort($sorted_messages, function($a, $b) {
                return strtotime($a['sms_date'] . ' ' . $a['time']) - strtotime($b['sms_date'] . ' ' . $b['time']);
            });
            
            $current_date = '';
            foreach($sorted_messages as $selects_chats): 
              $message_date = $selects_chats['sms_date'];
            ?>
        <?php if($message_date != $current_date): ?>
        <?php $current_date = $message_date; ?>
        <div class="message-date"><?= $message_date ?></div>
        <?php endif; ?>

        <div class="message <?= $id == $selects_chats['user_id'] ? 'user-message' : 'other-message' ?>">
          <?php if($id == $selects_chats['user_id']): ?>
          <!-- Message de l'utilisateur connecté -->
          <div class="message-avatar">
            <?php if(empty($select_users['photo_profile'])): ?>
            <span><?= strtoupper(substr($select_users['nom'], 0, 1)) ?><?= strtoupper(substr($select_users['prenom'], 0, 1)) ?></span>
            <?php else: ?>
            <img src="<?= $select_users['photo_profile'] ?>" alt=""
              style="border-radius: 50%; height: 100%; width:100%">
            <?php endif; ?>
          </div>
          <div class="message-content">
            <div class="message-info">
              <div class="message-sender">Vous</div>
              <div class="message-time"><?= $selects_chats['time'] ?></div>
              <div class="message-status"><i class="fas fa-check-double"></i></div>
            </div>
            <div class="message-bubble">
              <?= htmlspecialchars($selects_chats['contents']) ?>
            </div>
          </div>
          <?php else: ?>
          <!-- Message d'un autre utilisateur -->
          <div class="message-avatar">
            <?php if(empty($receiver['photo_profile'])): ?>
            <span><?= strtoupper(substr($receiver['nom'], 0, 1)) ?><?= strtoupper(substr($receiver['prenom'], 0, 1)) ?></span>
            <?php else: ?>
            <img src="<?= $receiver['photo_profile'] ?>" alt="" style="border-radius: 50%; height: 100%; width:100%">
            <?php endif; ?>
          </div>
          <div class="message-content">
            <div class="message-info">
              <div class="message-sender"><?= $receiver['nom'] ?></div>
              <div class="message-time"><?= $selects_chats['time'] ?></div>
            </div>
            <div class="message-bubble">
              <?= htmlspecialchars($selects_chats['contents']) ?>
            </div>
          </div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
        <div
          style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: var(--text-dim); text-align: center; padding: 20px;">
          <i class="fas fa-comment-dots" style="font-size: 3rem; margin-bottom: 20px; opacity: 0.3;"></i>
          <h3 style="font-size: 1.2rem; margin-bottom: 10px;">Aucun message</h3>
          <p>Commencez la conversation avec <?= $receiver['nom'] ?? 'ce contact' ?></p>
        </div>
        <?php endif; ?>
        <?php endif; ?>
      </div>

      <!-- Message input - FIXE EN BAS -->
      <?php if(isset($_GET['id'])): ?>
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

            <input type="text" name="message" class="message-input" placeholder="Écrivez votre message ici..."
              autocomplete="off">

            <button name="envoyer" type="submit" class="send-button">
              <i class="fas fa-paper-plane"></i>
            </button>
          </div>
        </form>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Bouton pour remonter en haut des messages -->
  <button class="scroll-top-btn" id="scrollTopBtn">
    <i class="fas fa-arrow-up"></i>
  </button>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    // Création des particules animées
    const particlesContainer = document.getElementById('particles');
    const particleCount = 20;

    for (let i = 0; i < particleCount; i++) {
      const particle = document.createElement('div');
      particle.classList.add('particle');

      const size = Math.random() * 6 + 2;
      particle.style.width = `${size}px`;
      particle.style.height = `${size}px`;

      particle.style.left = `${Math.random() * 100}vw`;
      particle.style.top = `${Math.random() * 100}vh`;

      particle.style.animationDelay = `${Math.random() * 15}s`;
      particle.style.animationDuration = `${Math.random() * 10 + 10}s`;
      particle.style.opacity = `${Math.random() * 0.3 + 0.1}`;

      particlesContainer.appendChild(particle);
    }

    // Menu mobile - toggle navigation
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (menuToggle && navLinks) {
      menuToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        navLinks.classList.toggle('show');
        const icon = this.querySelector('i');
        if (navLinks.classList.contains('show')) {
          icon.classList.remove('fa-bars');
          icon.classList.add('fa-times');
        } else {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      });
    }

    // Fermer le menu mobile au clic sur un lien
    const navItems = document.querySelectorAll('.nav-links a');
    navItems.forEach(item => {
      item.addEventListener('click', function() {
        if (window.innerWidth <= 880) {
          navLinks.classList.remove('show');
          const icon = menuToggle.querySelector('i');
          if (icon) {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
          }
        }
      });
    });

    // Sidebar toggle pour mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle && sidebar) {
      sidebarToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        sidebar.classList.toggle('active');
        const icon = this.querySelector('i');

        if (sidebar.classList.contains('active')) {
          icon.classList.remove('fa-users');
          icon.classList.add('fa-times');

          // Sur mobile, faire défiler vers le haut pour voir la sidebar
          if (window.innerWidth <= 768) {
            setTimeout(() => {
              window.scrollTo({
                top: 0,
                behavior: 'smooth'
              });
            }, 100);
          }
        } else {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-users');
        }
      });
    }

    // Bouton "Voir les contacts" dans le message d'accueil
    const welcomeContactBtn = document.getElementById('welcomeContactBtn');
    if (welcomeContactBtn) {
      welcomeContactBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');

        if (sidebar && sidebarToggle) {
          sidebar.classList.add('active');

          const icon = sidebarToggle.querySelector('i');
          if (icon) {
            icon.classList.remove('fa-users');
            icon.classList.add('fa-times');
          }

          if (window.innerWidth <= 768) {
            window.scrollTo({
              top: 0,
              behavior: 'smooth'
            });
          }
        }
      });
    }

    // Fermer la sidebar en cliquant à l'extérieur sur mobile
    document.addEventListener('click', function(event) {
      if (window.innerWidth <= 768 &&
        sidebar &&
        !sidebar.contains(event.target) &&
        !sidebarToggle.contains(event.target) &&
        sidebar.classList.contains('active')) {

        sidebar.classList.remove('active');
        const icon = sidebarToggle.querySelector('i');
        if (icon) {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-users');
        }
      }
    });

    // Empêcher la fermeture quand on clique dans la sidebar
    if (sidebar) {
      sidebar.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    }

    // Gestion du statut
    const statusIndicator = document.getElementById('statusIndicator');
    const statusDot = document.getElementById('statusDot');
    const statusText = document.getElementById('statusText');

    const statuses = [{
        status: 'online',
        text: 'En ligne',
        color: 'var(--online)'
      },
      {
        status: 'away',
        text: 'Absent',
        color: 'var(--away)'
      },
      {
        status: 'offline',
        text: 'Hors ligne',
        color: 'var(--offline)'
      }
    ];

    let currentStatusIndex = 0;

    if (statusIndicator) {
      statusIndicator.addEventListener('click', function() {
        currentStatusIndex = (currentStatusIndex + 1) % statuses.length;
        const newStatus = statuses[currentStatusIndex];

        statusDot.style.backgroundColor = newStatus.color;
        statusDot.style.boxShadow = `0 0 8px ${newStatus.color}`;
        statusText.textContent = newStatus.text;
      });
    }

    // Scroll automatique vers le bas des messages
    const messagesWrapper = document.getElementById('messagesWrapper');
    if (messagesWrapper) {
      // Scroll vers le bas pour voir les derniers messages
      messagesWrapper.scrollTop = messagesWrapper.scrollHeight;
    }

    // Gestion du bouton "remonter en haut"
    const scrollTopBtn = document.getElementById('scrollTopBtn');

    if (messagesWrapper && scrollTopBtn) {
      messagesWrapper.addEventListener('scroll', function() {
        if (this.scrollTop > 300) {
          scrollTopBtn.classList.add('show');
        } else {
          scrollTopBtn.classList.remove('show');
        }
      });

      scrollTopBtn.addEventListener('click', function() {
        messagesWrapper.scrollTo({
          top: 0,
          behavior: 'smooth'
        });
      });
    }

    // Sélection automatique du contact actif
    const contactItems = document.querySelectorAll('.contact-item');
    contactItems.forEach(item => {
      item.addEventListener('click', function(e) {
        contactItems.forEach(el => el.classList.remove('active'));
        this.classList.add('active');

        // Sur mobile, fermer la sidebar après sélection
        if (window.innerWidth <= 768 && sidebar) {
          sidebar.classList.remove('active');
          const icon = sidebarToggle.querySelector('i');
          if (icon) {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-users');
          }
        }
      });
    });

    // Ajustement au redimensionnement
    window.addEventListener('resize', function() {
      if (window.innerWidth > 880 && navLinks && navLinks.classList.contains('show')) {
        navLinks.classList.remove('show');
        const icon = menuToggle.querySelector('i');
        if (icon) {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      }

      if (window.innerWidth > 768 && sidebar && sidebar.classList.contains('active')) {
        sidebar.classList.remove('active');
        const icon = sidebarToggle.querySelector('i');
        if (icon) {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-users');
        }
      }
    });

    // Gestion de l'envoi de message (prévention du double envoi)
    const sendButton = document.querySelector('.send-button');
    if (sendButton) {
      sendButton.addEventListener('click', function() {
        const form = this.closest('form');
        if (form) {
          setTimeout(() => {
            this.disabled = false;
          }, 1000);
        }
      });
    }
  });
  </script>
</body>

</html>