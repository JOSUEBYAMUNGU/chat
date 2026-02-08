<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Publications | Nexus Chat</title>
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
  .user-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    text-decoration: none;
    color: white;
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
    padding: 30px 5%;
    max-width: 1400px;
    margin: 0 auto;
    width: 100%;
    gap: 30px;
  }

  .sidebar {
    width: 300px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    flex-shrink: 0;
  }

  .create-post-card {
    background: var(--card-bg);
    border-radius: 15px;
    border: 1px solid rgba(0, 217, 255, 0.1);
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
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

  .image-upload {
    display: flex;
    flex-direction: column;
    gap: 10px;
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

  .upload-buttons {
    display: flex;
    gap: 10px;
  }

  .upload-btn {
    flex: 1;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid rgba(0, 217, 255, 0.3);
    background: rgba(0, 217, 255, 0.1);
    color: var(--accent);
    cursor: pointer;
    font-weight: 500;
    font-size: 0.9rem;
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
    margin-top: 10px;
  }

  .submit-post:hover:not(:disabled) {
    transform: translateY(-3px);
    box-shadow: 0 0 20px var(--accent-glow);
  }

  .submit-post:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  .trending-card {
    background: var(--card-bg);
    border-radius: 15px;
    border: 1px solid rgba(0, 217, 255, 0.1);
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  }

  .trending-card h3 {
    font-size: 1.3rem;
    margin-bottom: 20px;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .trending-card h3 i {
    color: var(--accent);
  }

  .trending-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
  }

  .trending-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.03);
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .trending-item:hover {
    background: rgba(255, 255, 255, 0.06);
  }

  .trending-number {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background: rgba(0, 217, 255, 0.1);
    color: var(--accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
  }

  .trending-content {
    flex: 1;
  }

  .trending-title {
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 3px;
  }

  .trending-author {
    font-size: 0.8rem;
    color: var(--text-dim);
  }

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
    margin-bottom: 10px;
  }

  .content-header h2 {
    font-size: 2rem;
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
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.3rem;
    position: relative;
  }

  .author-avatar.online::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--success);
    border: 2px solid var(--secondary);
  }

  .author-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .author-name {
    font-weight: 700;
    font-size: 1.1rem;
  }

  .author-role {
    font-size: 0.85rem;
    color: var(--accent);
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

  .post-time-value {
    font-size: 0.8rem;
    color: var(--text-dim);
    background: rgba(255, 255, 255, 0.05);
    padding: 4px 10px;
    border-radius: 12px;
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
  }

  .post-actions {
    display: flex;
    gap: 20px;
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
    background: rgba(11, 1, 68, 0.1);
  }

  .post-action.active {
    color: var(--accent);
  }

  .post-action.active i {
    animation: pulse 0.5s ease;
  }

  @keyframes pulse {
    0% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.3);
    }

    100% {
      transform: scale(1);
    }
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
    background: rgba(0, 0, 0, 0.9);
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
  }

  /* Responsive */
  @media (max-width: 1024px) {
    .main-container {
      flex-direction: column;
    }

    .sidebar {
      width: 100%;
    }

    .trending-card {
      display: none;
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

    .content-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 15px;
    }

    .filter-options {
      width: 100%;
      overflow-x: auto;
      padding-bottom: 5px;
    }

    .post-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 15px;
    }

    .post-time {
      align-items: flex-start;
    }

    .post-footer {
      flex-direction: column;
      gap: 15px;
      align-items: flex-start;
    }

    .post-actions {
      width: 100%;
      justify-content: space-between;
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

  <!-- Contenu principal -->
  <div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Créer une publication -->
      <div class="create-post-card">
        <h3>
          <i class="fas fa-edit"></i>
          Créer une publication
        </h3>

        <form method="post" enctype="multipart/form-data" class="post-form" id="postForm">
          <input name="titre" type="text" class="form-input" id="postTitle" placeholder="Titre de la publication"
            maxlength="100">

          <textarea name="contenu" class="form-textarea" id="postContent"
            placeholder="Partagez vos idées, découvertes ou réflexions..." maxlength="2000"></textarea>

          <!-- <div class="image-upload"> -->
          <div class="image-preview" id="imagePreview">
            <div class="upload-placeholder" id="uploadPlaceholder">
              <i class="fas fa-image"></i>
              <span>Ajouter une image</span>
            </div>
            <img id="previewImage" src="" alt="Aperçu de l'image">
          </div>

          <!-- <div class="upload-buttons"> -->
          <label class="upload-btn" for="imageInput" id="uploadBtn">
            <i class="fas fa-upload"></i>
            Télécharger
          </label>
          <!-- <button type="button" class="upload-btn" id="removeImageBtn" style="display: none;">
                <i class="fas fa-trash"></i>
                Supprimer
              </button> -->
          <!-- </div> -->
          <input type="file" name="pic" id="imageInput" accept="image/*" style="display:none">
          <!-- </div> -->

          <button type=" submit" name="submit" class="submit-post" id="submitPost">
            <i class="fas fa-paper-plane"></i>
            Publier
          </button>
          <p>
            <?= @$erreur ?></p>
        </form>
      </div>

      <!-- Tendances -->
      <div class="trending-card">
        <h3>
          <i class="fas fa-fire"></i>
          Tendances
        </h3>

        <div class="trending-list">
          <div class="trending-item">
            <div class="trending-number">1</div>
            <div class="trending-content">
              <div class="trending-title">Nouvelle IA conversationnelle</div>
              <div class="trending-author">Par Alex Johnson</div>
            </div>
          </div>

          <div class="trending-item">
            <div class="trending-number">2</div>
            <div class="trending-content">
              <div class="trending-title">Futur du Web3</div>
              <div class="trending-author">Par Sarah Chen</div>
            </div>
          </div>

          <div class="trending-item">
            <div class="trending-number">3</div>
            <div class="trending-content">
              <div class="trending-title">Design d'interfaces 2024</div>
              <div class="trending-author">Par Marcus Rivera</div>
            </div>
          </div>

          <div class="trending-item">
            <div class="trending-number">4</div>
            <div class="trending-content">
              <div class="trending-title">Réalité augmentée</div>
              <div class="trending-author">Par Lena Kowalski</div>
            </div>
          </div>

          <div class="trending-item">
            <div class="trending-number">5</div>
            <div class="trending-content">
              <div class="trending-title">Sécurité quantique</div>
              <div class="trending-author">Par Kai Tanaka</div>
            </div>
          </div>
        </div>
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
          <button class="filter-btn" data-filter="tech">Technologie</button>
          <button class="filter-btn" data-filter="science">Science</button>
          <button class="filter-btn" data-filter="design">Design</button>
          <button class="filter-btn" data-filter="ai">IA</button>
        </div>
      </div>

      <div class="posts-container" id="postsContainer">
        <!-- Les publications seront ajoutées ici dynamiquement -->
        <!-- aucun publication -->
        <?php 
        if (
          empty($publi)
        ) {?>
        <div style="text-align: center; padding: 60px 20px; color: var(--text-dim);">
          <i class="fas fa-newspaper" style="font-size: 3rem; margin-bottom: 20px; opacity: 0.3;"></i>
          <h3 style="font-size: 1.5rem; margin-bottom: 10px;">Aucune publication</h3>
          <p>Soyez le premier à partager quelque chose !</p>
        </div>
        <?php  }
        else{
              foreach ($publi as $key => $publicat){?>

        <div class="post-header">
          <div class="post-author">
            <div class="author-avatar ${post.author.online ? 'online' : ''}" style="background: ${post.author.color};">
              <!-- ${post.author.initials} -->
            </div>
            <div class="author-info">
              <div class="author-name"> <?=$publicat["user_name"] ?> <?=$publicat["user_prenom"] ?></div>
              <!-- <div class="author-role">post.author.role</div> -->
            </div>
          </div>
          <div class="post-time">
            <div class="post-date"><?=$publicat["pb_time"] ?></div>
            <!-- <div class="post-time-value"></div> -->
          </div>
        </div>

        <div class="post-content">
          <h3 class="post-title"><?=$publicat["pb_titre"] ?></h3>
          <div class="post-text"><?=$publicat["pb_contenu"] ?></div>

          <!-- post.image -->
          <div class="post-image">
            <img src="<?=$publicat["pb_image"] ?>" alt="Image de publication" loading="lazy">
          </div>

        </div>

        <div class="post-footer">
          <div class="post-actions">
            <div class="post-action ${post.liked ? 'active' : ''}" data-action="like">
              <i class="fas fa-heart"></i>
              <span>J'aime</span>
            </div>
            <div class="post-action ${post.commented ? 'active' : ''}" data-action="comment">
              <i class="fas fa-comment"></i>
              <span>Commenter</span>
            </div>
            <div class="post-action ${post.shared ? 'active' : ''}" data-action="share">
              <i class="fas fa-share-alt"></i>
              <span>Partager</span>
            </div>
          </div>

          <div class="post-stats">
            <div class="stat-item">
              <i class="fas fa-heart"></i>
              <span>${post.likes}</span>
            </div>
            <div class="stat-item">
              <i class="fas fa-comment"></i>
              <span>${post.comments}</span>
            </div>
            <div class="stat-item">
              <i class="fas fa-share-alt"></i>
              <span>${post.shares}</span>
            </div>
          </div>
        </div>

        <?php } ?>

      </div>
    </div>
  </div>



  <?php }  ?>





</body>

</html>