<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Publications | SPARK NET</title>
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
    --post-bg: rgba(255, 255, 255, 0.03);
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

  /* Header */
  header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 5%;
    background-color: rgba(10, 14, 23, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
    gap: 15px;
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
    letter-spacing: 1px;
    white-space: nowrap;
  }

  .logo i {
    font-size: 2rem;
    filter: drop-shadow(0 0 5px var(--accent));
  }

  .nav-links {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
  }

  .nav-links a {
    color: var(--text);
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
    padding: 6px 0;
    position: relative;
    font-size: 0.95rem;
    white-space: nowrap;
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

  .user-profile {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    text-decoration: none;
    color: white;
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

  /* Menu toggle pour mobile */
  .menu-toggle {
    display: none;
    font-size: 1.6rem;
    color: var(--accent);
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .menu-toggle:hover {
    transform: scale(1.1);
    text-shadow: 0 0 10px var(--accent-glow);
  }

  /* Main container */
  .main-container {
    display: flex;
    flex: 1;
    padding: 25px 5%;
    max-width: 1400px;
    margin: 0 auto;
    width: 100%;
    gap: 25px;
  }

  /* Sidebar */
  .sidebar {
    width: 320px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    flex-shrink: 0;
  }

  /* Bouton pour afficher/masquer le formulaire - NOUVEAU */
  .toggle-post-btn {
    background: linear-gradient(135deg, var(--accent), #0099cc);
    color: var(--primary);
    border: none;
    padding: 14px 20px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 0 20px var(--accent-glow);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    width: 100%;
    border: 1px solid rgba(255, 255, 255, 0.1);
  }

  .toggle-post-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 30px var(--accent-glow);
  }

  .toggle-post-btn i {
    font-size: 1.2rem;
    transition: transform 0.3s ease;
  }

  .toggle-post-btn.active i {
    transform: rotate(45deg);
  }

  /* Formulaire de publication - caché par défaut */
  .create-post-card {
    background: var(--card-bg);
    border-radius: 15px;
    border: 1px solid rgba(0, 217, 255, 0.1);
    padding: 0;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    max-height: 0;
    opacity: 0;
    transition: max-height 0.5s ease, opacity 0.3s ease, padding 0.3s ease, margin 0.3s ease;
  }

  .create-post-card.show {
    max-height: 800px;
    opacity: 1;
    padding: 25px;
    margin-top: 5px;
  }

  .create-post-card h3 {
    font-size: 1.3rem;
    margin-bottom: 20px;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .create-post-card h3 i {
    color: var(--accent);
  }

  .post-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
  }

  .form-input,
  .form-textarea {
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
    min-height: 100px;
    resize: vertical;
    font-family: inherit;
  }

  .form-input:focus,
  .form-textarea:focus {
    border-color: var(--accent);
    box-shadow: 0 0 10px var(--accent-glow);
  }

  .form-input::placeholder,
  .form-textarea::placeholder {
    color: var(--text-dim);
  }

  .image-preview {
    width: 100%;
    height: 150px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.03);
    border: 2px dashed rgba(0, 217, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
  }

  .image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: none;
  }

  .upload-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    color: var(--text-dim);
  }

  .upload-placeholder i {
    font-size: 2rem;
    color: var(--accent);
  }

  .upload-btn {
    padding: 12px;
    border-radius: 8px;
    border: 1px solid rgba(0, 217, 255, 0.3);
    background: rgba(0, 217, 255, 0.1);
    color: var(--accent);
    cursor: pointer;
    font-weight: 500;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .upload-btn:hover {
    background: rgba(0, 217, 255, 0.2);
  }

  .submit-post {
    background: linear-gradient(90deg, var(--accent), #0099cc);
    color: var(--primary);
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 0 15px var(--accent-glow);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 5px;
  }

  .submit-post:hover:not(:disabled) {
    transform: translateY(-3px);
    box-shadow: 0 0 20px var(--accent-glow);
  }

  .submit-post:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  /* Content area */
  .content-area {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 25px;
  }

  .content-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
  }

  .content-header h2 {
    font-size: 1.9rem;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .content-header h2 i {
    color: var(--accent);
  }

  .filter-options {
    display: flex;
    gap: 10px;
  }

  .filter-btn {
    padding: 8px 16px;
    border-radius: 20px;
    border: 1px solid rgba(0, 217, 255, 0.2);
    background: rgba(255, 255, 255, 0.05);
    color: var(--text);
    cursor: pointer;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    white-space: nowrap;
  }

  .filter-btn.active {
    background: rgba(0, 217, 255, 0.2);
    border-color: var(--accent);
    color: var(--accent);
  }

  .filter-btn:hover:not(.active) {
    background: rgba(255, 255, 255, 0.08);
  }

  .posts-container {
    display: flex;
    flex-direction: column;
    gap: 25px;
  }

  /* Styles des publications */
  .post-card {
    background: var(--post-bg);
    border-radius: 15px;
    border: 1px solid rgba(0, 217, 255, 0.1);
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
  }

  .post-card:hover {
    border-color: rgba(0, 217, 255, 0.3);
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
  }

  .post-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
    background: rgba(0, 0, 0, 0.2);
  }

  .post-author {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .author-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.3rem;
    position: relative;
    background: linear-gradient(135deg, var(--accent), #0099cc);
    color: var(--primary);
  }

  .author-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .author-name {
    font-weight: 700;
    font-size: 1.1rem;
  }

  .post-time {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 5px;
  }

  .post-date {
    font-size: 0.85rem;
    color: var(--text-dim);
  }

  .post-content {
    padding: 25px;
  }

  .post-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    color: var(--text);
    line-height: 1.4;
  }

  .post-text {
    color: var(--text-dim);
    line-height: 1.6;
    margin-bottom: 20px;
    font-size: 1.05rem;
  }

  .post-image {
    width: 100%;
    border-radius: 10px;
    overflow: hidden;
    margin-top: 20px;
  }

  .post-image img {
    width: 100%;
    height: auto;
    max-height: 400px;
    object-fit: cover;
    transition: all 0.5s ease;
    cursor: pointer;
  }

  .post-image img:hover {
    transform: scale(1.02);
  }

  .post-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 25px;
    border-top: 1px solid rgba(0, 217, 255, 0.1);
    background: rgba(0, 0, 0, 0.1);
    flex-wrap: wrap;
    gap: 15px;
  }

  .post-actions {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
  }

  .post-action {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-dim);
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 5px 10px;
    border-radius: 6px;
  }

  .post-action:hover {
    color: var(--accent);
    background: rgba(0, 217, 255, 0.1);
  }

  .post-action.active {
    color: var(--accent);
  }

  .post-stats {
    display: flex;
    gap: 15px;
    font-size: 0.9rem;
    color: var(--text-dim);
  }

  .stat-item {
    display: flex;
    align-items: center;
    gap: 5px;
  }

  /* Modal pour l'image en plein écran */
  .image-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
  }

  .image-modal.active {
    opacity: 1;
    visibility: visible;
  }

  .modal-image {
    max-width: 90%;
    max-height: 90%;
    border-radius: 10px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
  }

  .close-modal {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: var(--text);
    width: 50px;
    height: 50px;
    border-radius: 50%;
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .close-modal:hover {
    background: rgba(255, 255, 255, 0.2);
    color: var(--accent);
    transform: rotate(90deg);
  }

  /* Responsive Design - AMÉLIORÉ */

  /* Desktop moyen */
  @media (max-width: 1200px) {
    .main-container {
      gap: 20px;
    }

    .sidebar {
      width: 280px;
    }
  }

  /* Tablette paysage */
  @media (max-width: 1024px) {
    .main-container {
      flex-direction: column;
    }

    .sidebar {
      width: 100%;
    }

    .create-post-card.show {
      max-height: 800px;
    }

    .content-header h2 {
      font-size: 1.7rem;
    }
  }

  /* Tablette portrait */
  @media (max-width: 880px) {
    header {
      flex-wrap: wrap;
      padding: 12px 5%;
    }

    .menu-toggle {
      display: block;
      order: 1;
    }

    .logo {
      order: 0;
      flex: 1;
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
      font-size: 1rem;
    }

    .nav-links a.active::after {
      width: 30%;
      left: 35%;
    }

    .user-profile {
      order: 2;
    }

    .chat-action-btn {
      order: 2;
    }

    .username {
      display: none;
    }
  }

  /* Mobile */
  @media (max-width: 768px) {
    .main-container {
      padding: 20px 4%;
    }

    .content-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 15px;
    }

    .content-header h2 {
      font-size: 1.5rem;
    }

    .filter-options {
      width: 100%;
      overflow-x: auto;
      padding-bottom: 8px;
      -webkit-overflow-scrolling: touch;
    }

    .filter-btn {
      padding: 6px 14px;
      font-size: 0.85rem;
    }

    .post-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 15px;
    }

    .post-time {
      align-items: flex-start;
    }

    .post-title {
      font-size: 1.3rem;
    }

    .post-text {
      font-size: 0.95rem;
    }

    .post-footer {
      flex-direction: column;
      align-items: flex-start;
    }

    .post-actions {
      width: 100%;
      justify-content: space-between;
      gap: 5px;
    }

    .post-action {
      padding: 5px 8px;
      font-size: 0.9rem;
    }

    .post-stats {
      width: 100%;
      justify-content: flex-start;
    }

    .floating-element {
      display: none;
    }
  }

  /* Petit mobile */
  @media (max-width: 480px) {
    .logo {
      font-size: 1.3rem;
    }

    .logo i {
      font-size: 1.6rem;
    }

    .avatar {
      width: 35px;
      height: 35px;
      font-size: 1rem;
    }

    .toggle-post-btn {
      padding: 12px 16px;
      font-size: 1rem;
    }

    .create-post-card.show {
      padding: 20px;
    }

    .post-header {
      padding: 15px;
    }

    .post-content {
      padding: 20px;
    }

    .post-footer {
      padding: 12px 20px;
    }

    .post-action span {
      display: none;
    }

    .post-action i {
      font-size: 1.2rem;
    }

    .stat-item span {
      font-size: 0.8rem;
    }
  }

  /* Très petit mobile */
  @media (max-width: 360px) {
    .logo {
      font-size: 1.1rem;
      gap: 5px;
    }

    .logo i {
      font-size: 1.3rem;
    }

    .chat-action-btn {
      width: 32px;
      height: 32px;
    }

    .content-header h2 {
      font-size: 1.3rem;
    }

    .post-title {
      font-size: 1.2rem;
    }
  }

  /* Support des écrans tactiles */
  @media (hover: none) and (pointer: coarse) {
    .post-action:hover {
      background: none;
      color: var(--text-dim);
    }

    .post-action:active {
      color: var(--accent);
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

  <!-- Modal pour image en plein écran -->
  <div class="image-modal" id="imageModal">
    <img class="modal-image" id="modalImage" src="" alt="Image en plein écran">
    <button class="close-modal" id="closeModal">
      <i class="fas fa-times"></i>
    </button>
  </div>

  <!-- Header -->
  <header>
    <a href="index.php" class="logo">
      <i class="fas fa-comments"></i>
      <span>SparkNET</span>
    </a>

    <!-- Menu burger pour mobile -->
    <div class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </div>

    <nav class="nav-links" id="navLinks">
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

  <!-- Contenu principal -->
  <div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Bouton pour afficher/masquer le formulaire de publication - NOUVEAU -->
      <button class="toggle-post-btn" id="togglePostBtn">
        <i class="fas fa-plus-circle"></i>
        <span>Nouvelle publication</span>
      </button>

      <!-- Créer une publication (caché par défaut) -->
      <div class="create-post-card" id="createPostCard">
        <h3>
          <i class="fas fa-edit"></i>
          Créer une publication
        </h3>

        <form method="post" enctype="multipart/form-data" class="post-form" id="postForm">
          <input name="titre" type="text" class="form-input" id="postTitle" placeholder="Titre de la publication"
            maxlength="100">

          <textarea name="contenu" class="form-textarea" id="postContent"
            placeholder="Partagez vos idées, découvertes ou réflexions..." maxlength="2000"></textarea>

          <div class="image-preview" id="imagePreview">
            <div class="upload-placeholder" id="uploadPlaceholder">
              <i class="fas fa-image"></i>
              <span>Ajouter une image</span>
            </div>
            <img id="previewImage" src="" alt="Aperçu de l'image">
          </div>

          <label class="upload-btn" for="imageInput">
            <i class="fas fa-upload"></i>
            Télécharger une image
          </label>
          <input type="file" name="pic" id="imageInput" accept="image/*" style="display:none">

          <button type="submit" name="submit" class="submit-post" id="submitPost">
            <i class="fas fa-paper-plane"></i>
            Publier
          </button>
          <p><?= @$erreur ?></p>
        </form>
      </div>
    </div>

    <!-- Zone de contenu -->
    <div class="content-area">
      <div class="content-header">
        <h2>
          <i class="fas fa-newspaper"></i>
          Dernières publications
        </h2>

        <div class="filter-options">
          <button class="filter-btn active" data-filter="all">Toutes</button>
          <button class="filter-btn" data-filter="recent">Récentes</button>
          <button class="filter-btn" data-filter="popular">Populaires</button>
        </div>
      </div>

      <div class="posts-container" id="postsContainer">
        <?php 
        if (empty($publi)) { ?>
        <div style="text-align: center; padding: 60px 20px; color: var(--text-dim);">
          <i class="fas fa-newspaper" style="font-size: 3rem; margin-bottom: 20px; opacity: 0.3;"></i>
          <h3 style="font-size: 1.5rem; margin-bottom: 10px;">Aucune publication</h3>
          <p>Soyez le premier à partager quelque chose !</p>
          <button class="toggle-post-btn"
            style="margin-top: 20px; display: inline-flex; width: auto; padding: 12px 24px;"
            onclick="document.getElementById('togglePostBtn').click()">
            <i class="fas fa-plus-circle"></i>
            Créer une publication
          </button>
        </div>
        <?php } else {
          foreach ($publi as $key => $publicat){ ?>

        <div class="post-card" data-post-id="<?= $publicat['pb_id'] ?? $key ?>">
          <div class="post-header">
            <div class="post-author">
              <div class="author-avatar">
                <?= strtoupper(substr($publicat["user_name"], 0, 1)) ?><?= strtoupper(substr($publicat["user_prenom"], 0, 1)) ?>
              </div>
              <div class="author-info">
                <div class="author-name"><?= $publicat["user_name"] ?> <?= $publicat["user_prenom"] ?></div>
              </div>
            </div>
            <div class="post-time">
              <div class="post-date"><?= $publicat["pb_time"] ?></div>
            </div>
          </div>

          <div class="post-content">
            <h3 class="post-title"><?= htmlspecialchars($publicat["pb_titre"]) ?></h3>
            <div class="post-text"><?= nl2br(htmlspecialchars($publicat["pb_contenu"])) ?></div>

            <?php if(!empty($publicat["pb_image"])): ?>
            <div class="post-image">
              <img src="<?= htmlspecialchars($publicat["pb_image"]) ?>" alt="Image de publication" loading="lazy"
                class="post-img">
            </div>
            <?php endif; ?>
          </div>

          <div class="post-footer">
            <div class="post-actions">
              <div class="post-action" data-action="like">
                <i class="fas fa-heart"></i>
                <span>J'aime</span>
              </div>
              <div class="post-action" data-action="comment">
                <i class="fas fa-comment"></i>
                <span>Commenter</span>
              </div>
              <div class="post-action" data-action="share">
                <i class="fas fa-share-alt"></i>
                <span>Partager</span>
              </div>
            </div>

            <div class="post-stats">
              <div class="stat-item">
                <i class="fas fa-heart"></i>
                <span><?= rand(5, 50) ?></span>
              </div>
              <div class="stat-item">
                <i class="fas fa-comment"></i>
                <span><?= rand(0, 15) ?></span>
              </div>
              <div class="stat-item">
                <i class="fas fa-share-alt"></i>
                <span><?= rand(0, 10) ?></span>
              </div>
            </div>
          </div>
        </div>

        <?php } 
        } ?>
      </div>
    </div>
  </div>

  <script>
  // Création des particules animées
  document.addEventListener('DOMContentLoaded', function() {
    const particlesContainer = document.getElementById('particles');
    const particleCount = 25;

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

    // Gestion du bouton toggle pour le formulaire de publication - NOUVEAU
    const toggleBtn = document.getElementById('togglePostBtn');
    const postForm = document.getElementById('createPostCard');

    if (toggleBtn && postForm) {
      toggleBtn.addEventListener('click', function() {
        this.classList.toggle('active');
        postForm.classList.toggle('show');

        // Changer l'icône et le texte
        const icon = this.querySelector('i');
        const span = this.querySelector('span');

        if (postForm.classList.contains('show')) {
          icon.className = 'fas fa-times-circle';
          span.textContent = 'Fermer';
        } else {
          icon.className = 'fas fa-plus-circle';
          span.textContent = 'Nouvelle publication';
        }
      });
    }

    // Menu mobile
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (menuToggle && navLinks) {
      menuToggle.addEventListener('click', function() {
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

    // Gestion de l'aperçu d'image
    const imageInput = document.getElementById('imageInput');
    const previewImage = document.getElementById('previewImage');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');

    if (imageInput && previewImage && uploadPlaceholder) {
      imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(event) {
            previewImage.src = event.target.result;
            previewImage.style.display = 'block';
            uploadPlaceholder.style.display = 'none';
          };
          reader.readAsDataURL(file);
        } else {
          previewImage.style.display = 'none';
          uploadPlaceholder.style.display = 'flex';
        }
      });
    }

    // Gestion des images en plein écran
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const closeModal = document.getElementById('closeModal');
    const postImages = document.querySelectorAll('.post-img');

    postImages.forEach(img => {
      img.addEventListener('click', function() {
        if (modal && modalImage) {
          modalImage.src = this.src;
          modal.classList.add('active');
        }
      });
    });

    if (closeModal) {
      closeModal.addEventListener('click', function() {
        modal.classList.remove('active');
      });
    }

    if (modal) {
      modal.addEventListener('click', function(e) {
        if (e.target === modal) {
          modal.classList.remove('active');
        }
      });
    }

    // Gestion des boutons de filtre (simulation)
    const filterBtns = document.querySelectorAll('.filter-btn');
    filterBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        filterBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        // Simulation de filtrage
        const filter = this.dataset.filter;
        console.log('Filtre sélectionné:', filter);
        // Ici vous pouvez ajouter une logique de filtrage AJAX
      });
    });

    // Gestion des interactions sur les posts (likes, commentaires)
    const postActions = document.querySelectorAll('.post-action');
    postActions.forEach(action => {
      action.addEventListener('click', function(e) {
        e.preventDefault();

        if (this.dataset.action === 'like') {
          this.classList.toggle('active');
          const statItem = this.closest('.post-footer').querySelector('.stat-item:first-child span');
          if (statItem) {
            let count = parseInt(statItem.textContent);
            if (this.classList.contains('active')) {
              statItem.textContent = count + 1;
            } else {
              statItem.textContent = count - 1;
            }
          }
        }

        // Animation du bouton
        this.style.transform = 'scale(0.9)';
        setTimeout(() => {
          this.style.transform = 'scale(1)';
        }, 200);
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
    });

    // Remplissage automatique du formulaire si erreur (pour garder les données)
    <?php if (isset($_POST['titre']) || isset($_POST['contenu'])): ?>
    if (postForm) {
      postForm.classList.add('show');
      if (toggleBtn) {
        toggleBtn.classList.add('active');
        const icon = toggleBtn.querySelector('i');
        const span = toggleBtn.querySelector('span');
        if (icon) icon.className = 'fas fa-times-circle';
        if (span) span.textContent = 'Fermer';
      }
    }
    <?php endif; ?>
  });
  </script>
</body>

</html>