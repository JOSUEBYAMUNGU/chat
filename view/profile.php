<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil | Nexus Chat</title>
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

  .sidebar {
    width: 300px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    flex-shrink: 0;
  }

  .profile-card {
    background: var(--card-bg);
    border-radius: 15px;
    border: 1px solid rgba(0, 217, 255, 0.1);
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    text-align: center;
  }

  .profile-avatar-container {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 0 auto 20px;
  }

  .profile-avatar {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), #0099cc);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 2.5rem;
    border: 4px solid rgba(0, 217, 255, 0.3);
  }

  .status-indicator {
    position: absolute;
    bottom: 10px;
    right: 10px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--online);
    border: 3px solid var(--card-bg);
    box-shadow: 0 0 10px var(--online);
  }

  .status-indicator.away {
    background: var(--away);
    box-shadow: 0 0 10px var(--away);
  }

  .status-indicator.offline {
    background: var(--offline);
    box-shadow: 0 0 10px var(--offline);
  }

  .profile-name {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 5px;
  }

  .profile-title {
    color: var(--accent);
    font-size: 1rem;
    margin-bottom: 20px;
  }

  .profile-bio {
    color: var(--text-dim);
    line-height: 1.6;
    margin-bottom: 25px;
    font-size: 0.95rem;
  }

  .profile-stats {
    display: flex;
    justify-content: space-around;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
  }

  .stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--accent);
    margin-bottom: 5px;
  }

  .stat-label {
    font-size: 0.85rem;
    color: var(--text-dim);
  }

  .profile-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .profile-btn {
    padding: 12px;
    border-radius: 8px;
    border: none;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
  }

  .profile-btn.primary {
    background: linear-gradient(90deg, var(--accent), #0099cc);
    color: var(--primary);
    box-shadow: 0 0 15px var(--accent-glow);
  }

  .profile-btn.primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 20px var(--accent-glow);
  }

  .profile-btn.secondary {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(0, 217, 255, 0.3);
    color: var(--accent);
  }

  .profile-btn.secondary:hover {
    background: rgba(0, 217, 255, 0.1);
  }

  .info-card {
    background: var(--card-bg);
    border-radius: 15px;
    border: 1px solid rgba(0, 217, 255, 0.1);
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  }

  .info-card h3 {
    font-size: 1.3rem;
    margin-bottom: 20px;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .info-card h3 i {
    color: var(--accent);
  }

  .info-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
  }

  .info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(0, 217, 255, 0.05);
  }

  .info-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }

  .info-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(0, 217, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--accent);
    font-size: 1.1rem;
    flex-shrink: 0;
  }

  .info-content {
    flex: 1;
  }

  .info-label {
    font-size: 0.85rem;
    color: var(--text-dim);
    margin-bottom: 3px;
  }

  .info-value {
    font-weight: 500;
    font-size: 0.95rem;
  }

  .content-area {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 25px;
  }

  .profile-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
  }

  .profile-header h2 {
    font-size: 2rem;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .profile-header h2 i {
    color: var(--accent);
  }

  .tab-navigation {
    display: flex;
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
    margin-bottom: 0;
  }

  .tab-btn {
    padding: 15px 25px;
    background: none;
    border: none;
    color: var(--text-dim);
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
  }

  .tab-btn:hover {
    color: var(--text);
  }

  .tab-btn.active {
    color: var(--accent);
  }

  .tab-btn.active::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 3px;
    background: var(--accent);
    box-shadow: 0 0 10px var(--accent-glow);
  }

  .tab-content {
    display: none;
    padding-top: 25px;
    animation: fadeIn 0.5s ease;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .tab-content.active {
    display: block;
  }

  .posts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
  }

  .post-item {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
    border: 1px solid rgba(0, 217, 255, 0.05);
    overflow: hidden;
    transition: all 0.3s ease;
  }

  .post-item:hover {
    border-color: rgba(0, 217, 255, 0.2);
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  }

  .post-image {
    width: 100%;
    height: 180px;
    overflow: hidden;
  }

  .post-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: all 0.5s ease;
  }

  .post-item:hover .post-image img {
    transform: scale(1.05);
  }

  .post-content {
    padding: 15px;
  }

  .post-title {
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 8px;
    line-height: 1.4;
  }

  .post-date {
    font-size: 0.8rem;
    color: var(--text-dim);
    margin-bottom: 10px;
  }

  .post-stats {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
    color: var(--text-dim);
  }

  .post-stat {
    display: flex;
    align-items: center;
    gap: 5px;
  }

  .friends-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
  }

  .friend-card {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
    border: 1px solid rgba(0, 217, 255, 0.05);
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: all 0.3s ease;
  }

  .friend-card:hover {
    border-color: rgba(0, 217, 255, 0.2);
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  }

  .friend-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.5rem;
    position: relative;
  }

  .friend-status {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 2px solid var(--card-bg);
  }

  .friend-status.online {
    background: var(--online);
    box-shadow: 0 0 8px var(--online);
  }

  .friend-status.away {
    background: var(--away);
    box-shadow: 0 0 8px var(--away);
  }

  .friend-name {
    font-weight: 600;
    margin-bottom: 5px;
    text-align: center;
  }

  .friend-role {
    font-size: 0.85rem;
    color: var(--accent);
    margin-bottom: 15px;
    text-align: center;
  }

  .friend-actions {
    display: flex;
    gap: 10px;
    width: 100%;
  }

  .friend-btn {
    flex: 1;
    padding: 8px;
    border-radius: 6px;
    border: none;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    text-decoration: none;
  }

  .friend-btn.primary {
    background: rgba(0, 217, 255, 0.1);
    color: var(--accent);
  }

  .friend-btn.primary:hover {
    background: rgba(0, 217, 255, 0.2);
  }

  .friend-btn.secondary {
    background: rgba(255, 255, 255, 0.05);
    color: var(--text);
  }

  .friend-btn.secondary:hover {
    background: rgba(255, 255, 255, 0.1);
  }

  .settings-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .form-section {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
    border: 1px solid rgba(0, 217, 255, 0.05);
    padding: 25px;
  }

  .form-section h4 {
    font-size: 1.2rem;
    margin-bottom: 20px;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .form-section h4 i {
    color: var(--accent);
  }

  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
  }

  @media (max-width: 768px) {
    .form-grid {
      grid-template-columns: 1fr;
    }
  }

  .form-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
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

  .form-input,
  .form-select,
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
    min-height: 120px;
    resize: vertical;
    font-family: inherit;
  }

  .form-input:focus,
  .form-select:focus,
  .form-textarea:focus {
    border-color: var(--accent);
    box-shadow: 0 0 10px var(--accent-glow);
  }

  .form-hint {
    font-size: 0.85rem;
    color: var(--text-dim);
    margin-top: 5px;
  }

  .checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 10px;
  }

  .checkbox-item {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
  }

  .custom-checkbox {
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

  .custom-checkbox.checked {
    background-color: var(--accent);
    border-color: var(--accent);
  }

  .custom-checkbox.checked::after {
    content: '✓';
    color: var(--primary);
    font-weight: bold;
    font-size: 0.9rem;
  }

  .checkbox-label {
    color: var(--text);
    font-size: 0.95rem;
  }

  .save-settings {
    background: linear-gradient(90deg, var(--accent), #0099cc);
    color: var(--primary);
    border: none;
    padding: 15px 30px;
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
    margin-top: 20px;
    align-self: flex-start;
  }

  .save-settings:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 20px var(--accent-glow);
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

  /* Modal pour modifier l'avatar */
  .avatar-modal {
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

  .avatar-modal.active {
    opacity: 1;
    visibility: visible;
  }

  .avatar-modal-content {
    background: var(--card-bg);
    border-radius: 15px;
    border: 1px solid rgba(0, 217, 255, 0.1);
    padding: 30px;
    max-width: 500px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
  }

  .avatar-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
  }

  .avatar-modal-header h3 {
    font-size: 1.5rem;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .avatar-modal-header h3 i {
    color: var(--accent);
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

  .avatar-options {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 25px;
  }

  @media (max-width: 768px) {
    .avatar-options {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  .avatar-option {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 3px solid transparent;
  }

  .avatar-option:hover {
    transform: scale(1.1);
  }

  .avatar-option.selected {
    border-color: var(--accent);
    box-shadow: 0 0 15px var(--accent-glow);
  }

  .avatar-modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
  }

  .photo_profil {

    width: 100%;
    height: 100%;
    border-radius: 50%;
  }

  /* Responsive */
  @media (max-width: 1024px) {
    .main-container {
      flex-direction: column;
    }

    .sidebar {
      width: 100%;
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

    .profile-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 15px;
    }

    .tab-navigation {
      overflow-x: auto;
      white-space: nowrap;
      padding-bottom: 5px;
    }

    .floating-element {
      display: none;
    }

    .posts-grid,
    .friends-list {
      grid-template-columns: 1fr;
    }
  }

  /* Modal */
  .modal {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    justify-content: center;
    align-items: center;
  }

  /* Image agrandie */
  .modal-content {
    max-width: 90%;
    max-height: 90%;
    border-radius: 10px;
    animation: zoom 0.3s;
  }

  /* Bouton fermer */
  .close {
    position: absolute;
    top: 20px;
    right: 30px;
    color: white;
    font-size: 35px;
    cursor: pointer;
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

  <!-- Modal pour modifier l'avatar -->
  <div class="avatar-modal" id="avatarModal">
    <div class="avatar-modal-content">
      <div class="avatar-modal-header">
        <h3>
          <i class="fas fa-user-edit"></i>
          Modifier votre avatar
        </h3>
        <button class="close-modal" id="closeAvatarModal">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="avatar-options" id="avatarOptions">
        <!-- Les options d'avatar seront générées ici -->
      </div>

      <div class="avatar-modal-actions">
        <button class="profile-btn secondary" id="cancelAvatarChange">
          Annuler
        </button>
        <button class="profile-btn primary" id="saveAvatarChange">
          <i class="fas fa-check"></i>
          Enregistrer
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
      <a href="index.php?route=profile" class="active">
        <i class="fas fa-user-circle"></i>
        <span>Profil</span>
      </a>
      <a href="index.php?route=notification">
        <i class="fas fa-bell"></i>
        <span>Notification</span>
      </a>
      <a href="index.php?route=deconnexion">
        <i class="fas fa-compass"></i>
        <span>Se deconnecter</span>
      </a>
    </nav>
    <?php
      if (empty($utilisateur["photo_profile"])) {?>
    <div class="user-profile-header">
      <div class="avatar-small"><?=strtoupper( substr($utilisateur["nom"], 0, 1));
         ?><?=strtoupper(  substr($utilisateur["prenom"], 0, 1) )?></div>
      <?php }else{?><div class="user-profile-header">
        <div class="avatar-small">

          <img src="<?= $utilisateur["photo_profile"]  ?>" alt="" class="photo_profil">
        </div>
        <?php } ?>


        <div class="username-small"> <?= $utilisateur["nom"];
        
        ?> <?= $utilisateur["prenom"]?>
        </div>
        <a href="index.php?route=parametre" class="chat-action-btn" title="Paramètres">
          <i class="fas fa-cog"></i>
        </a>
      </div>

    </div>

  </header>

  <!-- Contenu principal -->
  <div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Carte de profil -->
      <?php
      if (empty($utilisateur["photo_profile"])) {?>
      <div class="profile-card">
        <div class="profile-avatar-container">
          <div class="profile-avatar" id="mainAvatar"><?=strtoupper( substr($utilisateur["nom"], 0, 1));
         ?><?=strtoupper(  substr($utilisateur["prenom"], 0, 1) )?>
          </div>

          <?php }else{?>
          <div class="profile-card">
            <div class="profile-avatar-container">
              <div class="profile-avatar" id="mainAvatar">
                <img src="<?= $utilisateur["photo_profile"]  ?>" alt="" id="profilePic" class="photo_profil">
              </div>
              <!-- Modal -->
              <div class="modal" id="imageModal">
                <span class="close">&times;</span>
                <img class="modal-content" id="modalImg">
              </div>

              <?php }
          ?>
              <!-- <div class="profile-card">
                <div class="profile-avatar-container">
                  <div class="profile-avatar" id="mainAvatar"></div>

                  -->
              <div class="status-indicator online" id="statusIndicator"></div>
            </div>

            <h2 class="profile-name" id=""> <?= $utilisateur["nom"];
        
        ?> <?= $utilisateur["prenom"]?></h2>

            <div class="profile-title" id="profileTitle"><?= $utilisateur["numero_telephone"]?></div>


            <!-- <button type="submit" name="submit">confirmer</button> -->

            <p class="profile-bio" id="profileBio">
              <?= $utilisateur["description"]?>
            </p>

            <div class="profile-stats">
              <div class="stat-item">
                <div class="stat-number" id="postsCount">?</div>
                <div class="stat-label">Publications</div>
              </div>
              <div class="stat-item">
                <div class="stat-number" id="friendsCount">?</div>
                <div class="stat-label">Amis</div>
              </div>
              <div class="stat-item">
                <div class="stat-number" id="likesCount">?</div>
                <div class="stat-label">J'aime</div>
              </div>
            </div>
            <form action="" method="post" enctype="multipart/form-data">
              <label for="file" class="profile-btn primary">changer votre photo de profil</label>
              <input type="file" name="profil" id="file" style="display:none ;">
              <p>.</p>
              <div class="profile-actions">

                <button class="profile-btn primary" id="editProfileBtn" type="submit" name="submit">
                  <i class="fas fa-edit"></i>
                  confirmer le profil
                </button>
                <!-- <button class="profile-btn secondary" id="changeAvatarBtn">
                <i class="fas fa-user-edit"></i>
                Changer l'avatar
              </button>
              <button class="profile-btn secondary" id="changeStatusBtn">
                <i class="fas fa-circle"></i>
                Modifier le statut
              </button> -->
              </div>
          </div>
          </form>
          <!-- Informations personnelles -->
          <div class="info-card">
            <h3>
              <i class="fas fa-info-circle"></i>
              Informations personnelles
            </h3>

            <div class="info-list">
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-envelope"></i>
                </div>
                <div class="info-content">
                  <div class="info-label">Email</div>
                  <div class="info-value" id="infoEmail"><?=$utilisateur['email']?></div>
                </div>
              </div>

              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-phone"></i>
                </div>
                <div class="info-content">
                  <div class="info-label">Téléphone</div>
                  <div class="info-value" id="infoPhone"><?= $utilisateur["numero_telephone"] ?></div>
                </div>
              </div>

              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="info-content">
                  <div class="info-label">Localisation</div>
                  <div class="info-value" id="infoLocation"><?= $utilisateur["adresse"] ?></div>
                </div>
              </div>

              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-briefcase"></i>
                </div>
                <div class="info-content">
                  <div class="info-label">Entreprise</div>
                  <div class="info-value" id="infoCompany">?</div>
                </div>
              </div>

              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="info-content">
                  <div class="info-label">Membre depuis</div>
                  <div class="info-value" id="infoJoined"><?= date('d M Y', strtotime($utilisateur['date'])) ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Zone de contenu -->
        <div class="content-area">
          <div class="profile-header">
            <h2>
              <i class="fas fa-user-circle"></i>
              Mon Profil
            </h2>

            <div class="filter-options">
              <!-- Les options de filtre seront ajoutées dynamiquement -->
            </div>
          </div>

          <!-- Navigation par onglets -->
          <div class="tab-navigation">
            <button class="tab-btn" data-target="posts">
              <i class="fas fa-newspaper"></i>
              Mes publications
            </button>
            <button class="tab-btn" data-target="friends">
              <i class="fas fa-users"></i>
              Amis
            </button>
            <button class="tab-btn" data-target="media">
              <i class="fas fa-images"></i>
              Médias
            </button>
            <button class="tab-btn" data-target="settings">
              <i class="fas fa-cog"></i>
              Paramètres
            </button>
          </div>

          <!-- Contenu des onglets -->
          <div class="tab-content" id="posts-tab">
            <div class="posts-grid" id="posts">
              <!-- Les publications seront affichées ici -->
              <?php 
                if(!empty($publications)) {
                  foreach($publications as $pub) {
                    ?>
              <div class="post-item">
                <?php if(!empty($pub['image'])) { ?>
                <div class="post-image">
                  <img src="<?= htmlspecialchars($pub['image']) ?>" alt="Publication">
                </div>
                <?php } ?>
                <div class="post-content">
                  <h3 class="post-title"><?= htmlspecialchars($pub['contenu']) ?></h3>
                  <div class="post-date"><?= date('d M Y', strtotime($pub['time'])) ?></div>
                  <div class="post-stats">
                    <div class="post-stat">
                      <i class="fas fa-heart"></i>
                      <span><?= isset($pub['likes']) ? $pub['likes'] : 0 ?></span>
                    </div>
                    <div class="post-stat">
                      <i class="fas fa-comment"></i>
                      <span><?= isset($pub['comments']) ? $pub['comments'] : 0 ?></span>
                    </div>
                  </div>
                </div>
              </div>
              <?php
                  }
                } else {
                  ?>
              <div class="empty-state" style="grid-column: 1/-1;">
                <i class="fas fa-newspaper"></i>
                <h3>Aucune publication</h3>
                <p>Vous n'avez pas encore publié de contenu.</p>
              </div>
              <?php
                }
              ?>
            </div>
          </div>

          <div class="tab-content" id="friends-tab">
            <div class="friends-list" id="friends">
              <!-- Les amis seront affichés ici -->
              <?php 
                if(!empty($list_amis)) {
                  foreach($list_amis as $ami) {
                    $initials = strtoupper(substr($ami['nom'], 0, 1)) . strtoupper(substr($ami['prenom'], 0, 1));
                    ?>
              <div class="friend-card">
                <div class="friend-avatar" style="background: linear-gradient(135deg, #00d9ff, #0099cc);">
                  <?php if(!empty($ami['photo_profile'])) { ?>
                  <img src="<?= htmlspecialchars($ami['photo_profile']) ?>" alt="<?= htmlspecialchars($ami['nom']) ?>"
                    style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                  <?php } else { ?>
                  <?= $initials ?>
                  <?php } ?>
                  <div class="friend-status online"></div>
                </div>

                <div class="friend-name"><?= htmlspecialchars($ami['nom'] . ' ' . $ami['prenom']) ?></div>

                <div class="friend-actions">

                  <a href="index.php?route=message&id=<?=$ami['id']?> " class="friend-btn primary">
                    <i class="fas fa-comment"></i>
                    Message
                  </a>
                  <button class="friend-btn secondary">
                    <i class="fas fa-user-minus"></i>
                    Retirer
                  </button>
                </div>
              </div>
              <?php
                  }
                } else {
                  ?>
              <div class=" empty-state" style="grid-column: 1/-1;">
                <i class="fas fa-users"></i>
                <h3>Aucun ami</h3>
                <p>Vous n'avez pas encore ajouté d'amis.</p>
              </div>
              <?php
                }
              ?>
            </div>
          </div>

          <div class="tab-content" id="media-tab">
            <div class="posts-grid" id="media">
              <!-- Les médias seront affichés ici -->
              <?php 
                $medias = array_filter($publications, function($pub) {
                  return !empty($pub['photo']);
                });
                
                if(!empty($medias)) {
                  foreach($medias as $media) {
                    ?>
              <div class="post-item">
                <div class="post-image">
                  <img src="<?= htmlspecialchars($media['photo']) ?>" alt="Média">
                </div>
                <div class="post-content">
                  <h3 class="post-title"><?= htmlspecialchars($media['title']) ?></h3>
                  <div class="post-date"><?= date('d M Y', strtotime($media['pub_date'])) ?></div>
                </div>
              </div>
              <?php
                  }
                } else {
                  ?>
              <div class="empty-state" style="grid-column: 1/-1;">
                <i class="fas fa-images"></i>
                <h3>Aucun média</h3>
                <p>Vous n'avez pas encore partagé de photos ou vidéos.</p>
              </div>
              <?php
                }
              ?>
            </div>
          </div>

          <div class="tab-content" id="settings-tab">
            <form class="settings-form" id="settingsForm" method="post">
              <!-- Informations de base -->
              <div class="form-section">
                <h4>
                  <i class="fas fa-user"></i>
                  Informations de base
                </h4>

                <div class="form-grid">
                  <div class="form-group">
                    <label class="form-label">
                      <i class="fas fa-user"></i>
                      Nom
                    </label>
                    <input name="nom" type="text" class="form-input" id="settingsLastName"
                      value=" <?= $utilisateur["nom"];?> ">
                  </div>

                  <div class="form-group">
                    <label class="form-label">
                      <i class="fas fa-user"></i>
                      Prénom
                    </label>
                    <input name="prenom" type="text" class="form-input" id="settingsFirstName"
                      value="<?= $utilisateur["prenom"]?>">
                  </div>

                  <div class="form-group">
                    <label class="form-label">
                      <i class="fas fa-briefcase"></i>
                      Titre professionnel
                    </label>
                    <input type="text" class="form-input" id="settingsTitle" value="?">
                  </div>

                  <!-- <div class="form-group">
                    <label class="form-label">
                      <i class="fas fa-building"></i>
                      Entreprise
                    </label>
                    <input type="text" class="form-input" id="settingsCompany" value="Nexus Technologies">
                  </div> -->

                  <div class="form-group">
                    <label class="form-label">
                      <i class="fas fa-map-marker-alt"></i>
                      Localisation
                    </label>
                    <input type="text" class="form-input" id="settingsLocation" name="adresse"
                      value="<?= $utilisateur["adresse"] ?>">
                  </div>

                  <div class="form-group">
                    <label class="form-label">
                      <i class="fas fa-phone"></i>
                      Téléphone
                    </label>
                    <input name="phone" type="text" class="form-input" id="settingsPhone"
                      value="<?= $utilisateur["numero_telephone"]?>">
                  </div>
                </div>
              </div>

              <!-- Bio et description -->
              <div class="form-section">
                <h4>
                  <i class="fas fa-file-alt"></i>
                  Bio et description
                </h4>

                <div class="form-group">
                  <label class="form-label">
                    <i class="fas fa-quote-left"></i>
                    Bio
                  </label>
                  <textarea name="bio" class="form-textarea" id="settingsBio"
                    rows="4"><?= $utilisateur["description"] ?></textarea>
                  <div class="form-hint">
                    <i class="fas fa-info-circle"></i>
                    Décrivez-vous en quelques phrases
                  </div>
                </div>
              </div>

              <!-- Confidentialité -->
              <div class="form-section">
                <h4>
                  <i class="fas fa-shield-alt"></i>
                  Confidentialité
                </h4>

                <div class="checkbox-group">
                  <div class="checkbox-item" id="privacyProfile">
                    <div class="custom-checkbox checked"></div>
                    <span class="checkbox-label">Profil visible par tous</span>
                  </div>

                  <div class="checkbox-item" id="privacyEmail">
                    <div class="custom-checkbox"></div>
                    <span class="checkbox-label">Masquer mon adresse email</span>
                  </div>

                  <div class="checkbox-item" id="privacyPhone">
                    <div class="custom-checkbox checked"></div>
                    <span class="checkbox-label">Masquer mon numéro de téléphone</span>
                  </div>

                  <div class="checkbox-item" id="privacyActivity">
                    <div class="custom-checkbox"></div>
                    <span class="checkbox-label">Masquer ma dernière activité</span>
                  </div>

                  <div class="checkbox-item" id="privacyFriends">
                    <div class="custom-checkbox checked"></div>
                    <span class="checkbox-label">Liste d'amis visible</span>
                  </div>
                </div>
              </div>

              <!-- Notifications -->
              <div class="form-section">
                <h4>
                  <i class="fas fa-bell"></i>
                  Notifications
                </h4>

                <div class="checkbox-group">
                  <div class="checkbox-item" id="notifMessages">
                    <div class="custom-checkbox checked"></div>
                    <span class="checkbox-label">Nouveaux messages</span>
                  </div>

                  <div class="checkbox-item" id="notifFriendRequests">
                    <div class="custom-checkbox checked"></div>
                    <span class="checkbox-label">Demandes d'amis</span>
                  </div>

                  <div class="checkbox-item" id="notifLikes">
                    <div class="custom-checkbox checked"></div>
                    <span class="checkbox-label">J'aime sur mes publications</span>
                  </div>

                  <div class="checkbox-item" id="notifComments">
                    <div class="custom-checkbox checked"></div>
                    <span class="checkbox-label">Commentaires sur mes publications</span>
                  </div>

                  <div class="checkbox-item" id="notifMentions">
                    <div class="custom-checkbox"></div>
                    <span class="checkbox-label">Mentions</span>
                  </div>
                </div>
              </div>

              <button type="submit" class="save-settings" name="modifier">
                <i class="fas fa-save"></i>
                Enregistrer les modifications
              </button>
            </form>
          </div>
        </div>
      </div>


      <script>
      document.addEventListener('DOMContentLoaded', () => {
        const buttons = document.querySelectorAll('.tab-btn');
        const contenus = document.querySelectorAll('.tab-content');

        buttons.forEach(button => {
          button.addEventListener('click', () => {
            const target = button.getAttribute('data-target');

            // Retirer la classe active de tous les boutons et contenus
            buttons.forEach(btn => btn.classList.remove('active'));
            contenus.forEach((contenu) => {
              contenu.classList.remove('active');
            });

            // Ajouter la classe active au bouton cliqué et au contenu correspondant
            button.classList.add('active');
            document.getElementById(target + '-tab').classList.add('active');
          });
        });

        // Initialiser le premier onglet comme actif
        if (buttons.length > 0) {
          buttons[0].classList.add('active');
          const firstTarget = buttons[0].getAttribute('data-target');
          document.getElementById(firstTarget + '-tab').classList.add('active');
        }
      });





      // Données de démonstration
      const userData = {
        id: 1,
        firstName: "John",
        lastName: "Doe",
        email: "john.doe@nexus.chat",
        phone: "+33 1 23 45 67 89",
        title: "Développeur Full Stack",
        company: "Nexus Technologies",
        location: "Paris, France",
        bio: "Passionné par les technologies émergentes, l'IA et le développement web. J'aime créer des expériences utilisateur innovantes et partager mes connaissances avec la communauté Nexus.",
        joined: "15 Mars 2023",
        status: "online",
        avatarColor: "linear-gradient(135deg, var(--accent), #0099cc)",
        avatarInitials: "JD",
        stats: {
          posts: 24,
          friends: 156,
          likes: 892
        }
      };

      const demoPosts = [{
          id: 1,
          title: "Nouvelle version de Nexus Chat",
          date: "14 Nov 2023",
          image: "https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80",
          likes: 124,
          comments: 42
        },
        {
          id: 2,
          title: "Mes réflexions sur l'IA",
          date: "10 Nov 2023",
          image: "https://images.unsplash.com/photo-1620712943543-bcc4688e7485?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80",
          likes: 89,
          comments: 31
        },
        {
          id: 3,
          title: "Projet Web3 terminé",
          date: "5 Nov 2023",
          image: "https://images.unsplash.com/photo-1620121692029-d088224ddc74?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80",
          likes: 78,
          comments: 19
        },
        {
          id: 4,
          title: "Conférence sur le futur du web",
          date: "1 Nov 2023",
          image: "https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80",
          likes: 56,
          comments: 12
        }
      ];

      const demoFriends = [{
          id: 1,
          name: "Alex Johnson",
          initials: "AJ",
          role: "Développeur IA",
          status: "online",
          color: "linear-gradient(135deg, #00d9ff, #0099cc)"
        },
        {
          id: 2,
          name: "Sarah Chen",
          initials: "SC",
          role: "Designer UX/UI",
          status: "online",
          color: "linear-gradient(135deg, #8a2be2, #4b0082)"
        },
        {
          id: 3,
          name: "Marcus Rivera",
          initials: "MR",
          role: "Architecte Blockchain",
          status: "away",
          color: "linear-gradient(135deg, #00b09b, #96c93d)"
        },
        {
          id: 4,
          name: "Lena Kowalski",
          initials: "LK",
          role: "Chercheuse en VR",
          status: "offline",
          color: "linear-gradient(135deg, #654ea3, #da98b4)"
        },
        {
          id: 5,
          name: "Kai Tanaka",
          initials: "KT",
          role: "Ingénieur Quantique",
          status: "online",
          color: "linear-gradient(135deg, #ff416c, #ff4b2b)"
        },
        {
          id: 6,
          name: "Emma Wilson",
          initials: "EW",
          role: "Data Scientist",
          status: "online",
          color: "linear-gradient(135deg, #f46b45, #eea849)"
        }
      ];

      const avatarOptions = [{
          initials: "JD",
          color: "linear-gradient(135deg, #00d9ff, #0099cc)"
        },
        {
          initials: "JD",
          color: "linear-gradient(135deg, #8a2be2, #4b0082)"
        },
        {
          initials: "JD",
          color: "linear-gradient(135deg, #ff416c, #ff4b2b)"
        },
        {
          initials: "JD",
          color: "linear-gradient(135deg, #00b09b, #96c93d)"
        },
        {
          initials: "JD",
          color: "linear-gradient(135deg, #654ea3, #da98b4)"
        },
        {
          initials: "JD",
          color: "linear-gradient(135deg, #f46b45, #eea849)"
        },
        {
          initials: "JD",
          color: "linear-gradient(135deg, #5f2c82, #49a09d)"
        },
        {
          initials: "JD",
          color: "linear-gradient(135deg, #ff5e62, #ff9966)"
        }
      ];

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

        // Initialiser les données utilisateur
        loadUserData();

        // Navigation par onglets
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
          button.addEventListener('click', function() {
            const tabId = this.dataset.tab;

            // Mettre à jour les boutons actifs
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            // Afficher le contenu correspondant
            tabContents.forEach(content => {
              content.classList.remove('active');
              if (content.id === `${tabId}-tab`) {
                content.classList.add('active');
              }
            });

            // Charger le contenu de l'onglet
            loadTabContent(tabId);
          });
        });

        // Boutons d'action du profil
        const editProfileBtn = document.getElementById('editProfileBtn');
        const changeAvatarBtn = document.getElementById('changeAvatarBtn');
        const changeStatusBtn = document.getElementById('changeStatusBtn');

        editProfileBtn.addEventListener('click', function() {
          // Activer l'onglet paramètres
          tabButtons.forEach(btn => btn.classList.remove('active'));
          document.querySelector('[data-tab="settings"]').classList.add('active');

          tabContents.forEach(content => {
            content.classList.remove('active');
            if (content.id === 'settings-tab') {
              content.classList.add('active');
            }
          });

          loadTabContent('settings');
        });

        changeAvatarBtn.addEventListener('click', function() {
          openAvatarModal();
        });

        changeStatusBtn.addEventListener('click', function() {
          changeUserStatus();
        });

        // Gestion du modal d'avatar
        const avatarModal = document.getElementById('avatarModal');
        const closeAvatarModal = document.getElementById('closeAvatarModal');
        const cancelAvatarChange = document.getElementById('cancelAvatarChange');
        const saveAvatarChange = document.getElementById('saveAvatarChange');
        const avatarOptionsContainer = document.getElementById('avatarOptions');
        const mainAvatar = document.getElementById('mainAvatar');

        // Remplir les options d'avatar
        function loadAvatarOptions() {
          avatarOptionsContainer.innerHTML = '';

          avatarOptions.forEach((option, index) => {
            const avatarOption = document.createElement('div');
            avatarOption.className = 'avatar-option';
            avatarOption.style.background = option.color;

            if (option.color === userData.avatarColor) {
              avatarOption.classList.add('selected');
            }

            avatarOption.textContent = option.initials;
            avatarOption.dataset.index = index;

            avatarOption.addEventListener('click', function() {
              // Désélectionner toutes les options
              document.querySelectorAll('.avatar-option').forEach(opt => {
                opt.classList.remove('selected');
              });

              // Sélectionner cette option
              this.classList.add('selected');
            });

            avatarOptionsContainer.appendChild(avatarOption);
          });
        }

        function openAvatarModal() {
          loadAvatarOptions();
          avatarModal.classList.add('active');
          document.body.style.overflow = 'hidden';
        }

        function closeAvatarModalFunc() {
          avatarModal.classList.remove('active');
          document.body.style.overflow = 'auto';
        }

        closeAvatarModal.addEventListener('click', closeAvatarModalFunc);
        cancelAvatarChange.addEventListener('click', closeAvatarModalFunc);

        saveAvatarChange.addEventListener('click', function() {
          const selectedOption = document.querySelector('.avatar-option.selected');
          if (selectedOption) {
            const index = selectedOption.dataset.index;
            const newAvatar = avatarOptions[index];

            // Mettre à jour l'avatar de l'utilisateur
            userData.avatarColor = newAvatar.color;
            userData.avatarInitials = newAvatar.initials;

            // Mettre à jour l'affichage
            mainAvatar.style.background = newAvatar.color;
            mainAvatar.textContent = newAvatar.initials;

            // Mettre à jour l'avatar dans le header
            const headerAvatar = document.querySelector('.avatar-small');
            headerAvatar.style.background = newAvatar.color;
            headerAvatar.textContent = newAvatar.initials;

            // Fermer le modal
            closeAvatarModalFunc();

            // Afficher une confirmation
            showNotification('Avatar mis à jour avec succès !');
          }
        });

        // Gestion du statut utilisateur
        function changeUserStatus() {
          const statusIndicator = document.getElementById('statusIndicator');
          const statuses = ['online', 'away', 'offline'];
          const statusTexts = {
            online: 'En ligne',
            away: 'Absent',
            offline: 'Hors ligne'
          };
          const statusColors = {
            online: 'var(--online)',
            away: 'var(--away)',
            offline: 'var(--offline)'
          };

          // Changer de statut
          const currentIndex = statuses.indexOf(userData.status);
          const nextIndex = (currentIndex + 1) % statuses.length;
          const newStatus = statuses[nextIndex];

          // Mettre à jour les données
          userData.status = newStatus;

          // Mettre à jour l'affichage
          statusIndicator.className = `status-indicator ${newStatus}`;

          // Afficher une notification
          showNotification(`Statut changé à: ${statusTexts[newStatus]}`);
        }

        // Formulaire de paramètres
        const settingsForm = document.getElementById('settingsForm');

        settingsForm.addEventListener('submit', function(event) {
          event.preventDefault();

          // Récupérer les valeurs du formulaire
          userData.firstName = document.getElementById('settingsFirstName').value;
          userData.lastName = document.getElementById('settingsLastName').value;
          userData.title = document.getElementById('settingsTitle').value;
          userData.company = document.getElementById('settingsCompany').value;
          userData.location = document.getElementById('settingsLocation').value;
          userData.phone = document.getElementById('settingsPhone').value;
          userData.bio = document.getElementById('settingsBio').value;

          // Mettre à jour l'affichage
          loadUserData();

          // Afficher une confirmation
          showNotification('Profil mis à jour avec succès !');
        });

        // Cases à cocher
        const checkboxes = document.querySelectorAll('.checkbox-item');

        checkboxes.forEach(checkbox => {
          checkbox.addEventListener('click', function() {
            const checkmark = this.querySelector('.custom-checkbox');
            checkmark.classList.toggle('checked');
          });
        });

        // Fonctions d'aide
        function loadUserData() {
          // Mettre à jour les informations de base
          document.getElementById('profileName').textContent = `${userData.firstName} ${userData.lastName}`;
          document.getElementById('profileTitle').textContent = userData.title;
          document.getElementById('profileBio').textContent = userData.bio;

          // Mettre à jour les statistiques
          document.getElementById('postsCount').textContent = userData.stats.posts;
          document.getElementById('friendsCount').textContent = userData.stats.friends;
          document.getElementById('likesCount').textContent = userData.stats.likes;

          // Mettre à jour les informations personnelles
          document.getElementById('infoEmail').textContent = userData.email;
          document.getElementById('infoPhone').textContent = userData.phone;
          document.getElementById('infoLocation').textContent = userData.location;
          document.getElementById('infoCompany').textContent = userData.company;
          document.getElementById('infoJoined').textContent = userData.joined;

          // Mettre à jour l'avatar
          mainAvatar.style.background = userData.avatarColor;
          mainAvatar.textContent = userData.avatarInitials;

          // Mettre à jour le statut
          const statusIndicator = document.getElementById('statusIndicator');
          statusIndicator.className = `status-indicator ${userData.status}`;

          // Mettre à jour l'avatar dans le header
          const headerAvatar = document.querySelector('.avatar-small');
          headerAvatar.style.background = userData.avatarColor;
          headerAvatar.textContent = userData.avatarInitials;

          // Mettre à jour le nom dans le header
          const headerUsername = document.querySelector('.username-small');
          headerUsername.textContent = `${userData.firstName} ${userData.lastName}`;
        }

        function loadTabContent(tabId) {
          switch (tabId) {
            case 'posts':
              loadUserPosts();
              break;
            case 'friends':
              loadUserFriends();
              break;
            case 'media':
              loadUserMedia();
              break;
            case 'settings':
              loadSettingsForm();
              break;
          }
        }

        function loadUserPosts() {
          const postsGrid = document.getElementById('postsGrid');
          const postsEmpty = document.getElementById('postsEmpty');

          postsGrid.innerHTML = '';

          if (demoPosts.length === 0) {
            postsEmpty.style.display = 'block';
            return;
          }

          postsEmpty.style.display = 'none';

          demoPosts.forEach(post => {
            const postElement = document.createElement('div');
            postElement.className = 'post-item';

            postElement.innerHTML = `
                        ${post.image ? `
                            <div class="post-image">
                                <img src="${post.image}" alt="${post.title}">
                            </div>
                        ` : ''}
                        
                        <div class="post-content">
                            <h3 class="post-title">${post.title}</h3>
                            <div class="post-date">${post.date}</div>
                            <div class="post-stats">
                                <div class="post-stat">
                                    <i class="fas fa-heart"></i>
                                    <span>${post.likes}</span>
                                </div>
                                <div class="post-stat">
                                    <i class="fas fa-comment"></i>
                                    <span>${post.comments}</span>
                                </div>
                            </div>
                        </div>
                    `;

            postsGrid.appendChild(postElement);
          });
        }

        function loadUserFriends() {
          const friendsList = document.getElementById('friendsList');
          const friendsEmpty = document.getElementById('friendsEmpty');

          friendsList.innerHTML = '';

          if (demoFriends.length === 0) {
            friendsEmpty.style.display = 'block';
            return;
          }

          friendsEmpty.style.display = 'none';

          demoFriends.forEach(friend => {
            const friendElement = document.createElement('div');
            friendElement.className = 'friend-card';

            friendElement.innerHTML = `
                        <div class="friend-avatar" style="background: ${friend.color};">
                            ${friend.initials}
                            <div class="friend-status ${friend.status}"></div>
                        </div>
                        
                        <div class="friend-name">${friend.name}</div>
                        <div class="friend-role">${friend.role}</div>
                        
                        <div class="friend-actions">
                            <button class="friend-btn primary">
                                <i class="fas fa-comment"></i>
                                Message
                            </button>
                            <button class="friend-btn secondary">
                                <i class="fas fa-user-minus"></i>
                                Retirer
                            </button>
                        </div>
                    `;

            // Ajouter les événements
            const messageBtn = friendElement.querySelector('.friend-btn.primary');
            const removeBtn = friendElement.querySelector('.friend-btn.secondary');

            messageBtn.addEventListener('click', function() {
              alert(`Ouvrir la conversation avec ${friend.name}`);
            });

            removeBtn.addEventListener('click', function() {
              if (confirm(`Voulez-vous vraiment retirer ${friend.name} de vos amis ?`)) {
                showNotification(`${friend.name} a été retiré de vos amis`);
                // Dans une vraie application, on enverrait une requête au serveur
              }
            });

            friendsList.appendChild(friendElement);
          });
        }

        function loadUserMedia() {
          const mediaGrid = document.getElementById('mediaGrid');
          const mediaEmpty = document.getElementById('mediaEmpty');

          mediaGrid.innerHTML = '';

          // Filtrer les publications avec des images
          const mediaPosts = demoPosts.filter(post => post.image);

          if (mediaPosts.length === 0) {
            mediaEmpty.style.display = 'block';
            return;
          }

          mediaEmpty.style.display = 'none';

          mediaPosts.forEach(post => {
            const mediaElement = document.createElement('div');
            mediaElement.className = 'post-item';

            mediaElement.innerHTML = `
                        <div class="post-image">
                            <img src="${post.image}" alt="${post.title}">
                        </div>
                        
                        <div class="post-content">
                            <h3 class="post-title">${post.title}</h3>
                            <div class="post-date">${post.date}</div>
                        </div>
                    `;

            mediaGrid.appendChild(mediaElement);
          });
        }

        function loadSettingsForm() {
          // Remplir le formulaire avec les données actuelles
          document.getElementById('settingsFirstName').value = userData.firstName;
          document.getElementById('settingsLastName').value = userData.lastName;
          document.getElementById('settingsTitle').value = userData.title;
          document.getElementById('settingsCompany').value = userData.company;
          document.getElementById('settingsLocation').value = userData.location;
          document.getElementById('settingsPhone').value = userData.phone;
          document.getElementById('settingsBio').value = userData.bio;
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

        // Initialiser la page
        loadUserData();
        loadTabContent('posts');
        loadAvatarOptions();
      });

      //agrandir photo profil 

      const profilePic = document.getElementById("profilePic");
      const modal = document.getElementById("imageModal");
      const modalImg = document.getElementById("modalImg");
      const closeBtn = document.querySelector(".close");

      profilePic.onclick = function() {
        modal.style.display = "flex";
        modalImg.src = this.src;
      }

      closeBtn.onclick = function() {
        modal.style.display = "none";
      }

      modal.onclick = function(e) {
        if (e.target !== modalImg) {
          modal.style.display = "none";
        }
      }
      </script>
</body>

</html>