<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Notifications | SparkNET</title>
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

  /* Header avec navigation responsive */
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
    flex-wrap: wrap;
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

  .notification-header-actions {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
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
    flex-wrap: wrap;
  }

  .avatar-small {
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

  .username-small {
    font-weight: 600;
    font-size: 0.9rem;
    white-space: nowrap;
  }

  .photo_profil {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
  }

  .main-container {
    display: flex;
    flex: 1;
    padding: 25px 5%;
    max-width: 1400px;
    margin: 0 auto;
    width: 100%;
    gap: 25px;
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
    grid-template-columns: repeat(2, 1fr);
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
    text-align: center;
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

  .stat-icon.message {
    color: var(--accent);
  }

  .stat-icon.friend {
    color: var(--success);
  }

  .stat-icon.like {
    color: var(--error);
  }

  .stat-icon.system {
    color: var(--warning);
  }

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
    word-wrap: break-word;
  }

  .filter-badge {
    background: rgba(255, 255, 255, 0.1);
    color: var(--text);
    padding: 3px 8px;
    border-radius: 10px;
    font-size: 0.8rem;
    font-weight: 600;
    white-space: nowrap;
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
    width: 100%;
    text-align: left;
  }

  .action-button:hover {
    background: rgba(0, 217, 255, 0.1);
    color: var(--accent);
    transform: translateY(-2px);
  }

  .action-button i {
    font-size: 1rem;
    width: 20px;
  }

  .notifications-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
  }

  .notifications-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
    flex-wrap: wrap;
    gap: 15px;
  }

  .notifications-header h2 {
    font-size: 1.8rem;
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
    gap: 10px;
    flex-wrap: wrap;
  }

  .header-button {
    padding: 10px 15px;
    border-radius: 8px;
    border: none;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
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
    gap: 8px;
    margin-bottom: 15px;
    flex-wrap: wrap;
    overflow-x: auto;
    padding-bottom: 5px;
    -webkit-overflow-scrolling: touch;
  }

  .time-filter-btn {
    padding: 8px 14px;
    border-radius: 20px;
    border: 1px solid rgba(0, 217, 255, 0.2);
    background: rgba(255, 255, 255, 0.05);
    color: var(--text);
    cursor: pointer;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    white-space: nowrap;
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
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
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
    min-width: 0;
  }

  .notification-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    flex-wrap: wrap;
  }

  .notification-title {
    font-weight: 600;
    font-size: 1rem;
    line-height: 1.4;
    word-wrap: break-word;
  }

  .notification-time {
    font-size: 0.8rem;
    color: var(--text-dim);
    flex-shrink: 0;
    white-space: nowrap;
  }

  .notification-text {
    color: var(--text-dim);
    line-height: 1.5;
    font-size: 0.9rem;
    word-wrap: break-word;
  }

  .notification-actions {
    display: flex;
    gap: 8px;
    margin-top: 8px;
    flex-wrap: wrap;
  }

  .notification-btn {
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    font-size: 0.8rem;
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
    padding: 50px 20px;
    color: var(--text-dim);
  }

  .empty-state i {
    font-size: 3rem;
    margin-bottom: 20px;
    opacity: 0.3;
  }

  .empty-state h3 {
    font-size: 1.4rem;
    margin-bottom: 10px;
    color: var(--text-dim);
  }

  .empty-state p {
    max-width: 400px;
    margin: 0 auto;
    line-height: 1.6;
    font-size: 0.95rem;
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
    padding: 20px;
  }

  .notification-modal.active {
    opacity: 1;
    visibility: visible;
  }

  .notification-modal-content {
    background: var(--card-bg);
    border-radius: 15px;
    border: 1px solid rgba(0, 217, 255, 0.1);
    padding: 25px;
    max-width: 500px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    animation: modalAppear 0.3s ease;
  }

  @keyframes modalAppear {
    from {
      opacity: 0;
      transform: scale(0.9);
    }

    to {
      opacity: 1;
      transform: scale(1);
    }
  }

  .notification-modal-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
  }

  .notification-modal-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
  }

  .notification-modal-title {
    flex: 1;
  }

  .notification-modal-title h3 {
    font-size: 1.2rem;
    margin-bottom: 5px;
    word-wrap: break-word;
  }

  .notification-modal-time {
    font-size: 0.85rem;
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
    flex-shrink: 0;
  }

  .close-modal:hover {
    background: rgba(255, 255, 255, 0.1);
    color: var(--accent);
    transform: rotate(90deg);
  }

  .notification-modal-body {
    color: var(--text);
    line-height: 1.6;
    margin-bottom: 25px;
    padding: 15px;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 10px;
    word-wrap: break-word;
  }

  .notification-modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    flex-wrap: wrap;
  }

  /* Responsive Design */

  /* Desktop moyen */
  @media (max-width: 1200px) {
    .notifications-sidebar {
      width: 280px;
    }

    .notifications-header h2 {
      font-size: 1.6rem;
    }
  }

  /* Tablette paysage */
  @media (max-width: 1024px) {
    .main-container {
      flex-direction: column;
      gap: 20px;
    }

    .notifications-sidebar {
      width: 100%;
    }

    .stats-grid {
      grid-template-columns: repeat(4, 1fr);
    }

    .nav-links {
      gap: 20px;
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
      padding: 12px 5%;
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

    .notification-header-actions {
      order: 2;
    }

    .username-small {
      display: none;
    }

    .notifications-header {
      flex-direction: column;
      align-items: flex-start;
    }

    .notifications-actions {
      width: 100%;
      justify-content: space-between;
    }

    .time-filter {
      width: 100%;
      overflow-x: auto;
    }
  }

  /* Mobile */
  @media (max-width: 768px) {
    .main-container {
      padding: 20px 4%;
    }

    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
    }

    .stat-number {
      font-size: 1.5rem;
    }

    .notification-item {
      flex-direction: column;
    }

    .notification-icon {
      align-self: flex-start;
    }

    .notification-header {
      flex-direction: column;
      gap: 5px;
    }

    .notification-time {
      align-self: flex-start;
    }

    .notification-actions {
      width: 100%;
      justify-content: flex-start;
    }

    .header-button {
      padding: 8px 12px;
      font-size: 0.85rem;
    }

    .header-button span {
      display: none;
    }

    .header-button i {
      font-size: 1rem;
    }

    .floating-element {
      display: none;
    }

    .filter-option {
      padding: 8px;
    }

    .filter-label {
      font-size: 0.9rem;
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

    .avatar-small {
      width: 35px;
      height: 35px;
      font-size: 1rem;
    }

    .stats-grid {
      grid-template-columns: 1fr;
    }

    .stat-item {
      flex-direction: row;
      justify-content: space-between;
      padding: 12px 15px;
    }

    .stat-icon {
      margin-bottom: 0;
      margin-right: 10px;
    }

    .stat-number {
      font-size: 1.3rem;
      margin-bottom: 0;
      margin-right: 10px;
    }

    .stat-label {
      flex: 1;
      text-align: left;
    }

    .filter-option {
      flex-wrap: wrap;
    }

    .filter-label {
      min-width: 120px;
    }

    .notification-icon {
      width: 40px;
      height: 40px;
      font-size: 1rem;
    }

    .notification-title {
      font-size: 0.95rem;
    }

    .notification-text {
      font-size: 0.85rem;
    }

    .notification-btn {
      padding: 5px 10px;
      font-size: 0.75rem;
    }

    .empty-state {
      padding: 30px 15px;
    }

    .empty-state i {
      font-size: 2.5rem;
    }

    .empty-state h3 {
      font-size: 1.2rem;
    }

    .empty-state p {
      font-size: 0.85rem;
    }

    .notification-modal-actions {
      flex-direction: column;
    }

    .notification-modal-actions button {
      width: 100%;
    }

    .group-header {
      flex-wrap: wrap;
    }
  }

  /* Support des écrans tactiles */
  @media (hover: none) and (pointer: coarse) {

    .stat-item:hover,
    .action-button:hover,
    .notification-item:hover {
      transform: none;
    }

    .stat-item:active,
    .action-button:active {
      transform: translateY(-2px);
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
        <i class="fas fa-sign-out-alt"></i>
        <span>Déconnexion</span>
      </a>
    </nav>

    <div class="notification-header-actions">
      <a href="index.php?route=profile" class="user-profile-header">
        <?php if (empty($utilisateur["photo_profile"])) { ?>
        <div class="avatar-small">
          <?= strtoupper(substr($utilisateur["nom"], 0, 1)) ?><?= strtoupper(substr($utilisateur["prenom"], 0, 1)) ?>
        </div>
        <?php } else { ?>
        <div class="avatar-small">
          <img src="<?= $utilisateur["photo_profile"] ?>" alt="" class="photo_profil">
        </div>
        <?php } ?>
        <div class="username-small"><?= $utilisateur["nom"] ?> <?= $utilisateur["prenom"] ?></div>
      </a>

      <a href="index.php?route=parametre" class="chat-action-btn" title="Paramètres">
        <i class="fas fa-cog"></i>
      </a>
    </div>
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
            <div class="stat-number" id="totalCount">?</div>
            <div class="stat-label">Toutes</div>
          </div>

          <div class="stat-item" data-type="message">
            <div class="stat-icon message">
              <i class="fas fa-comment"></i>
            </div>
            <div class="stat-number" id="messageCount">?</div>
            <div class="stat-label">Messages</div>
          </div>

          <div class="stat-item" data-type="friend">
            <div class="stat-icon friend">
              <i class="fas fa-user-friends"></i>
            </div>
            <div class="stat-number" id="friendCount">?</div>
            <div class="stat-label">Amis</div>
          </div>

          <div class="stat-item" data-type="like">
            <div class="stat-icon like">
              <i class="fas fa-heart"></i>
            </div>
            <div class="stat-number" id="likeCount">?</div>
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
            <span class="filter-badge" id="filterAllCount">?</span>
          </div>

          <div class="filter-option" data-filter="unread">
            <div class="filter-checkbox"></div>
            <span class="filter-label">Non lues</span>
            <span class="filter-badge" id="filterUnreadCount">?</span>
          </div>

          <div class="filter-option" data-filter="messages">
            <div class="filter-checkbox"></div>
            <span class="filter-label">Messages</span>
            <span class="filter-badge" id="filterMessagesCount">?</span>
          </div>

          <div class="filter-option" data-filter="social">
            <div class="filter-checkbox"></div>
            <span class="filter-label">Social</span>
            <span class="filter-badge" id="filterSocialCount">?</span>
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
            <span>Actualiser</span>
          </button>
          <button class="header-button primary" id="newNotificationBtn">
            <i class="fas fa-plus"></i>
            <span>Nouvelle</span>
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
        <?php if(empty($select_notifs)) { ?>
        <div class="empty-state" id="emptyState">
          <i class="fas fa-bell-slash"></i>
          <h3>Aucune notification</h3>
          <p>Vous n'avez aucune notification pour le moment. Lorsque vous recevrez des notifications, elles apparaîtront
            ici.</p>
        </div>
        <?php } else { ?>
        <?php foreach($select_notifs as $select_notification): ?>
        <div class="notification-item">
          <div class="notification-icon message">
            <i class="fas fa-bell"></i>
          </div>
          <div class="notification-content">
            <div class="notification-header">
              <div class="notification-title"><?= $select_notification["notif_title"] ?></div>
              <div class="notification-time"><?= $select_notification["notif_date"] ?></div>
            </div>
            <div class="notification-text"><?= $select_notification["notif_content"] ?></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php } ?>
      </div>
    </div>
  </div>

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

    // Gestion des statistiques (démonstration)
    const statItems = document.querySelectorAll('.stat-item');
    statItems.forEach(item => {
      item.addEventListener('click', function() {
        statItems.forEach(stat => stat.classList.remove('active'));
        this.classList.add('active');
      });
    });

    // Gestion des filtres
    const filterOptions = document.querySelectorAll('.filter-option');
    filterOptions.forEach(option => {
      option.addEventListener('click', function() {
        filterOptions.forEach(opt => {
          const checkbox = opt.querySelector('.filter-checkbox');
          checkbox.classList.remove('checked');
          opt.classList.remove('active');
        });

        this.querySelector('.filter-checkbox').classList.add('checked');
        this.classList.add('active');
      });
    });

    // Gestion des filtres temporels
    const timeFilterBtns = document.querySelectorAll('.time-filter-btn');
    timeFilterBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        timeFilterBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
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
  });
  </script>
</body>

</html>