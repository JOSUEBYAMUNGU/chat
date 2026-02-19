<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SparkNET | La communication réinventée</title>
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
  }

  html {
    scroll-behavior: smooth;
  }

  body {
    background-color: var(--primary);
    color: var(--text);
    overflow-x: hidden;
    min-height: 100vh;
    background-image:
      radial-gradient(circle at 20% 30%, rgba(0, 217, 255, 0.05) 0%, transparent 20%),
      radial-gradient(circle at 80% 70%, rgba(0, 217, 255, 0.05) 0%, transparent 20%);
  }

  /* Animation Keyframes */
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

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes slideInLeft {
    from {
      opacity: 0;
      transform: translateX(-50px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes slideInRight {
    from {
      opacity: 0;
      transform: translateX(50px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes pulse {
    0% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.05);
    }

    100% {
      transform: scale(1);
    }
  }

  /* Arrière-plan */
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
    animation: fadeIn 2s ease;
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
    animation: pulse 8s infinite ease-in-out;
  }

  .floating-element:nth-child(2) {
    top: 70%;
    left: 5%;
    width: 200px;
    height: 200px;
    opacity: 0.05;
    animation: pulse 10s infinite ease-in-out reverse;
  }

  /* Header */
  header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 5%;
    background-color: rgba(10, 14, 23, 0.95);
    backdrop-filter: blur(10px);
    position: sticky;
    top: 0;
    z-index: 100;
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
    animation: slideInLeft 0.8s ease;
  }

  .logo-container {
    display: flex;
    align-items: center;
    gap: 40px;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 1.8rem;
    font-weight: 800;
    color: var(--accent);
    text-shadow: 0 0 10px var(--accent-glow);
    text-decoration: none;
    transition: all 0.3s ease;
    letter-spacing: 1px;
  }

  .logo:hover {
    transform: scale(1.05);
    text-shadow: 0 0 20px var(--accent-glow);
  }

  .logo i {
    font-size: 2.2rem;
    filter: drop-shadow(0 0 5px var(--accent));
    transition: all 0.3s ease;
  }

  .logo:hover i {
    transform: rotate(360deg);
    transition: transform 0.6s ease;
  }

  .nav-links {
    display: flex;
    gap: 30px;
  }

  .nav-links a {
    color: var(--text);
    text-decoration: none;
    font-weight: 500;
    position: relative;
    padding: 8px 0;
    transition: all 0.3s ease;
    font-size: 1rem;
  }

  .nav-links a:hover {
    color: var(--accent);
    transform: translateY(-2px);
  }

  .nav-links a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--accent);
    transition: width 0.3s ease;
    box-shadow: 0 0 10px var(--accent-glow);
  }

  .nav-links a:hover::after {
    width: 100%;
  }

  .header-buttons {
    display: flex;
    gap: 12px;
  }

  .login-btn {
    background: transparent;
    color: var(--accent);
    border: 1px solid var(--accent);
    padding: 8px 20px;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.95rem;
  }

  .login-btn:hover {
    background: rgba(0, 217, 255, 0.1);
    transform: translateY(-3px);
    box-shadow: 0 0 15px var(--accent-glow);
  }

  .cta-button {
    background: linear-gradient(90deg, var(--accent), #0099cc);
    color: var(--primary);
    border: none;
    padding: 8px 20px;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 0 15px var(--accent-glow);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.95rem;
  }

  .cta-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 25px var(--accent-glow);
  }

  /* Menu mobile */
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

  /* Hero Section */
  .hero {
    display: flex;
    align-items: center;
    padding: 80px 5%;
    max-width: 1400px;
    margin: 0 auto;
    gap: 60px;
  }

  .hero-content {
    flex: 1;
    animation: slideInLeft 1s ease;
  }

  .hero h1 {
    font-size: 3.5rem;
    margin-bottom: 25px;
    line-height: 1.2;
    background: linear-gradient(to right, #ffffff, var(--accent));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-shadow: 0 0 15px rgba(0, 217, 255, 0.2);
    animation: fadeIn 1.2s ease;
  }

  .hero p {
    font-size: 1.2rem;
    color: var(--text-dim);
    margin-bottom: 40px;
    line-height: 1.6;
    max-width: 600px;
    animation: fadeIn 1.4s ease;
  }

  .hero-buttons {
    display: flex;
    gap: 20px;
    margin-top: 30px;
    animation: fadeIn 1.6s ease;
  }

  .hero-preview {
    flex: 1;
    position: relative;
    animation: slideInRight 1s ease;
  }

  .chat-preview {
    background: var(--card-bg);
    border-radius: 20px;
    border: 1px solid rgba(0, 217, 255, 0.1);
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
  }

  .chat-preview:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0, 217, 255, 0.2);
    border-color: var(--accent);
  }

  .chat-header-preview {
    padding: 20px;
    background: rgba(0, 0, 0, 0.2);
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .chat-header-preview .logo {
    font-size: 1.2rem;
  }

  .chat-messages-preview {
    padding: 20px;
    height: 300px;
    overflow-y: hidden;
  }

  .preview-message {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    opacity: 0;
    animation: messageSlide 0.5s forwards;
  }

  .preview-message:nth-child(1) {
    animation-delay: 0.5s;
  }

  .preview-message:nth-child(2) {
    animation-delay: 1.5s;
  }

  .preview-message:nth-child(3) {
    animation-delay: 2.5s;
  }

  .preview-message:nth-child(4) {
    animation-delay: 3.5s;
  }

  @keyframes messageSlide {
    from {
      opacity: 0;
      transform: translateY(20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .preview-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), #0099cc);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    flex-shrink: 0;
    transition: all 0.3s ease;
  }

  .preview-avatar:hover {
    transform: scale(1.1);
    box-shadow: 0 0 15px var(--accent-glow);
  }

  .preview-bubble {
    background: rgba(255, 255, 255, 0.05);
    padding: 10px 15px;
    border-radius: 15px;
    max-width: 80%;
    border: 1px solid rgba(255, 255, 255, 0.05);
    transition: all 0.3s ease;
  }

  .preview-bubble:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: scale(1.02);
  }

  .preview-bubble.user {
    background: rgba(0, 217, 255, 0.15);
    border-color: rgba(0, 217, 255, 0.2);
  }

  .chat-input-preview {
    padding: 15px 20px;
    border-top: 1px solid rgba(0, 217, 255, 0.1);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .input-preview {
    flex: 1;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(0, 217, 255, 0.1);
    border-radius: 20px;
    padding: 10px 15px;
    color: var(--text);
    font-size: 0.9rem;
    transition: all 0.3s ease;
  }

  .input-preview:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 10px var(--accent-glow);
  }

  .send-preview {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), #0099cc);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .send-preview:hover {
    transform: scale(1.1) rotate(15deg);
    box-shadow: 0 0 20px var(--accent-glow);
  }

  /* Features Section */
  .features {
    padding: 80px 5%;
    background-color: rgba(26, 31, 46, 0.5);
    border-top: 1px solid rgba(0, 217, 255, 0.1);
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
  }

  .section-title {
    text-align: center;
    font-size: 2.5rem;
    margin-bottom: 20px;
    color: var(--text);
    animation: fadeIn 1s ease;
  }

  .section-title span {
    color: var(--accent);
  }

  .section-subtitle {
    text-align: center;
    color: var(--text-dim);
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto 50px;
    line-height: 1.6;
    animation: fadeIn 1.2s ease;
  }

  .features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
  }

  .feature-card {
    background: var(--card-bg);
    border-radius: 15px;
    padding: 35px 25px;
    transition: all 0.3s ease;
    border: 1px solid rgba(0, 217, 255, 0.05);
    position: relative;
    overflow: hidden;
    animation: fadeIn 0.5s ease;
    animation-fill-mode: both;
  }

  .feature-card:nth-child(1) {
    animation-delay: 0.1s;
  }

  .feature-card:nth-child(2) {
    animation-delay: 0.2s;
  }

  .feature-card:nth-child(3) {
    animation-delay: 0.3s;
  }

  .feature-card:nth-child(4) {
    animation-delay: 0.4s;
  }

  .feature-card:nth-child(5) {
    animation-delay: 0.5s;
  }

  .feature-card:nth-child(6) {
    animation-delay: 0.6s;
  }

  .feature-card:hover {
    transform: translateY(-10px);
    border-color: var(--accent);
    box-shadow: 0 10px 30px rgba(0, 217, 255, 0.2);
  }

  .feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--accent), transparent);
    transform: translateX(-100%);
    transition: transform 0.5s ease;
  }

  .feature-card:hover::before {
    transform: translateX(0);
  }

  .feature-icon {
    width: 65px;
    height: 65px;
    background: rgba(0, 217, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    font-size: 1.8rem;
    color: var(--accent);
    transition: all 0.3s ease;
  }

  .feature-card:hover .feature-icon {
    transform: rotateY(360deg);
    background: var(--accent);
    color: var(--primary);
    box-shadow: 0 0 20px var(--accent-glow);
  }

  .feature-card h3 {
    font-size: 1.4rem;
    margin-bottom: 12px;
    color: var(--text);
    transition: all 0.3s ease;
  }

  .feature-card:hover h3 {
    color: var(--accent);
  }

  .feature-card p {
    color: var(--text-dim);
    line-height: 1.6;
    font-size: 0.95rem;
  }

  /* Demo Section */
  .demo {
    padding: 80px 5%;
    max-width: 1200px;
    margin: 0 auto;
  }

  .demo-content {
    display: flex;
    align-items: center;
    gap: 50px;
  }

  .demo-text {
    flex: 1;
    animation: slideInLeft 1s ease;
  }

  .demo-text h3 {
    font-size: 1.8rem;
    margin-bottom: 20px;
    transition: all 0.3s ease;
  }

  .demo-text h3:hover {
    color: var(--accent);
    transform: translateX(10px);
  }

  .demo-text p {
    margin-bottom: 20px;
    color: var(--text-dim);
    line-height: 1.6;
  }

  .demo-text ul {
    list-style: none;
    margin-top: 25px;
  }

  .demo-text ul li {
    margin-bottom: 12px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    transition: all 0.3s ease;
    animation: slideInLeft 0.5s ease;
    animation-fill-mode: both;
  }

  .demo-text ul li:nth-child(1) {
    animation-delay: 0.1s;
  }

  .demo-text ul li:nth-child(2) {
    animation-delay: 0.2s;
  }

  .demo-text ul li:nth-child(3) {
    animation-delay: 0.3s;
  }

  .demo-text ul li:nth-child(4) {
    animation-delay: 0.4s;
  }

  .demo-text ul li:hover {
    transform: translateX(10px);
  }

  .demo-text ul li i {
    color: var(--accent);
    margin-top: 3px;
    transition: all 0.3s ease;
  }

  .demo-text ul li:hover i {
    transform: scale(1.2) rotate(10deg);
  }

  .demo-visual {
    flex: 1;
    position: relative;
    animation: slideInRight 1s ease;
  }

  .demo-visual .chat-preview {
    height: 400px;
    transition: all 0.3s ease;
  }

  .demo-visual .chat-preview:hover {
    transform: scale(1.02) translateY(-10px);
  }

  /* Stats Section */
  .stats {
    padding: 70px 5%;
    background-color: rgba(26, 31, 46, 0.5);
    border-top: 1px solid rgba(0, 217, 255, 0.1);
    border-bottom: 1px solid rgba(0, 217, 255, 0.1);
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 30px;
    max-width: 1000px;
    margin: 0 auto;
  }

  .stat-item {
    text-align: center;
    padding: 25px 15px;
    background: var(--card-bg);
    border-radius: 12px;
    border: 1px solid rgba(0, 217, 255, 0.05);
    transition: all 0.3s ease;
    animation: fadeIn 0.5s ease;
    animation-fill-mode: both;
  }

  .stat-item:nth-child(1) {
    animation-delay: 0.1s;
  }

  .stat-item:nth-child(2) {
    animation-delay: 0.2s;
  }

  .stat-item:nth-child(3) {
    animation-delay: 0.3s;
  }

  .stat-item:nth-child(4) {
    animation-delay: 0.4s;
  }

  .stat-item:hover {
    transform: translateY(-8px);
    border-color: var(--accent);
    box-shadow: 0 8px 20px rgba(0, 217, 255, 0.2);
  }

  .stat-number {
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--accent);
    margin-bottom: 8px;
    text-shadow: 0 0 10px var(--accent-glow);
    transition: all 0.3s ease;
  }

  .stat-item:hover .stat-number {
    transform: scale(1.1);
    text-shadow: 0 0 20px var(--accent-glow);
  }

  .stat-label {
    color: var(--text-dim);
    font-size: 1rem;
    transition: all 0.3s ease;
  }

  .stat-item:hover .stat-label {
    color: var(--text);
  }

  /* CTA Section */
  .cta-section {
    padding: 80px 5%;
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
  }

  .cta-section h2 {
    font-size: 2.2rem;
    margin-bottom: 15px;
    color: var(--text);
    animation: fadeIn 1s ease;
  }

  .cta-section p {
    color: var(--text-dim);
    font-size: 1.1rem;
    margin-bottom: 35px;
    line-height: 1.6;
    animation: fadeIn 1.2s ease;
  }

  .cta-section .cta-button,
  .cta-section .login-btn {
    padding: 12px 25px;
    font-size: 1rem;
    animation: pulse 2s infinite ease-in-out;
  }

  .cta-section .cta-button:hover,
  .cta-section .login-btn:hover {
    animation: none;
  }

  /* Footer */
  footer {
    padding: 50px 5% 30px;
    background-color: rgba(10, 14, 23, 0.9);
    border-top: 1px solid rgba(0, 217, 255, 0.1);
    animation: fadeIn 1.5s ease;
  }

  .footer-content {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    margin-bottom: 30px;
  }

  .footer-column {
    animation: fadeIn 0.5s ease;
    animation-fill-mode: both;
  }

  .footer-column:nth-child(1) {
    animation-delay: 0.1s;
  }

  .footer-column:nth-child(2) {
    animation-delay: 0.2s;
  }

  .footer-column:nth-child(3) {
    animation-delay: 0.3s;
  }

  .footer-column:nth-child(4) {
    animation-delay: 0.4s;
  }

  .footer-column h3 {
    font-size: 1.2rem;
    margin-bottom: 15px;
    color: var(--accent);
    transition: all 0.3s ease;
  }

  .footer-column:hover h3 {
    transform: translateX(8px);
    text-shadow: 0 0 8px var(--accent-glow);
  }

  .footer-links {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .footer-links a {
    color: var(--text-dim);
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
    font-size: 0.95rem;
  }

  .footer-links a:hover {
    color: var(--accent);
    transform: translateX(8px);
    text-shadow: 0 0 8px var(--accent-glow);
  }

  .social-links {
    display: flex;
    gap: 12px;
    margin-top: 15px;
  }

  .social-links a {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text);
    font-size: 1rem;
    transition: all 0.3s ease;
  }

  .social-links a:hover {
    background: var(--accent);
    color: var(--primary);
    transform: translateY(-6px) rotate(360deg);
    box-shadow: 0 0 15px var(--accent-glow);
  }

  .copyright {
    text-align: center;
    color: var(--text-dim);
    font-size: 0.85rem;
    padding-top: 25px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    width: 100%;
    transition: all 0.3s ease;
  }

  .copyright:hover {
    color: var(--accent);
  }

  /* Notification Toast */
  .notification {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: var(--success);
    color: var(--primary);
    padding: 12px 18px;
    border-radius: 8px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    z-index: 1000;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    transform: translateY(100px);
    opacity: 0;
    transition: all 0.5s ease;
  }

  .notification.show {
    transform: translateY(0);
    opacity: 1;
  }

  .notification i {
    font-size: 1.1rem;
  }

  /* Modal styles */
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

  .modal-content {
    max-width: 90%;
    max-height: 90%;
    border-radius: 8px;
    animation: zoom 0.3s;
  }

  @keyframes zoom {
    from {
      transform: scale(0.5);
      opacity: 0;
    }

    to {
      transform: scale(1);
      opacity: 1;
    }
  }

  .close {
    position: absolute;
    top: 20px;
    right: 25px;
    color: white;
    font-size: 30px;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .close:hover {
    color: var(--accent);
    transform: scale(1.2) rotate(90deg);
  }

  /* Responsive Design */
  @media (max-width: 1024px) {
    .hero {
      flex-direction: column;
      text-align: center;
      gap: 40px;
    }

    .hero p {
      margin: 0 auto 35px;
    }

    .hero-buttons {
      justify-content: center;
    }

    .demo-content {
      flex-direction: column;
      text-align: center;
    }

    .demo-text ul {
      text-align: left;
    }

    .hero-content,
    .hero-preview,
    .demo-text,
    .demo-visual {
      animation: fadeIn 1s ease;
    }

    .logo-container {
      gap: 20px;
    }

    .nav-links {
      gap: 20px;
    }
  }

  @media (max-width: 880px) {
    header {
      flex-wrap: wrap;
      padding: 15px 5%;
    }

    .logo-container {
      width: 100%;
      justify-content: space-between;
    }

    .menu-toggle {
      display: block;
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
      border-radius: 8px;
      margin-top: 10px;
    }

    .nav-links.show {
      display: flex;
    }

    .nav-links a {
      width: 100%;
      text-align: center;
      padding: 12px;
    }

    .nav-links a::after {
      bottom: 5px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
    }

    .nav-links a:hover::after {
      width: 50%;
    }

    .header-buttons {
      width: 100%;
      justify-content: center;
      margin-top: 10px;
    }
  }

  @media (max-width: 768px) {
    .hero h1 {
      font-size: 2.5rem;
    }

    .hero p {
      font-size: 1rem;
    }

    .hero-buttons {
      flex-direction: column;
      width: 100%;
      max-width: 280px;
      margin: 20px auto 0;
    }

    .section-title {
      font-size: 2rem;
    }

    .section-subtitle {
      font-size: 1rem;
      margin-bottom: 40px;
    }

    .features-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }

    .demo-text h3 {
      font-size: 1.5rem;
    }

    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }

    .stat-number {
      font-size: 2.2rem;
    }

    .floating-element {
      display: none;
    }

    .footer-content {
      grid-template-columns: 1fr;
      text-align: center;
    }

    .footer-column:hover h3 {
      transform: translateX(0) translateY(-5px);
    }

    .footer-links a:hover {
      transform: translateX(0) translateY(-3px);
    }

    .social-links {
      justify-content: center;
    }
  }

  @media (max-width: 480px) {
    .hero h1 {
      font-size: 2rem;
    }

    .stats-grid {
      grid-template-columns: 1fr;
    }

    .logo {
      font-size: 1.5rem;
    }

    .logo i {
      font-size: 1.8rem;
    }

    .header-buttons {
      flex-direction: column;
      align-items: center;
      gap: 8px;
    }

    .login-btn,
    .cta-button {
      width: 100%;
      justify-content: center;
    }

    .section-title {
      font-size: 1.8rem;
    }

    .cta-section h2 {
      font-size: 1.8rem;
    }

    .cta-section p {
      font-size: 1rem;
    }

    .notification {
      left: 20px;
      right: 20px;
      bottom: 20px;
      font-size: 0.9rem;
    }
  }

  @media (max-width: 360px) {
    .logo {
      font-size: 1.3rem;
      gap: 8px;
    }

    .logo i {
      font-size: 1.5rem;
    }

    .hero h1 {
      font-size: 1.8rem;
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
    <div class="logo-container">
      <a href="#" class="logo">
        <i class="fas fa-comments"></i>
        <span>SPARKNET</span>
      </a>

      <!-- Menu burger pour mobile -->

    </div>

    <!-- Navigation -->


    <div class="header-buttons">
      <a href="index.php?route=login" class="login-btn" id="loginBtn">
        <i class="fas fa-sign-in-alt"></i> Connexion
      </a>
      <a href="index.php?route=signup" class="cta-button" id="signupBtn">
        <i class="fas fa-user-plus"></i> Inscription
      </a>
    </div>
  </header>

  <!-- Section Hero -->
  <section class="hero" id="accueil">
    <div class="hero-content">
      <h1>La communication réinventée pour l'ère numérique</h1>
      <p>SparkNET combine technologies de pointe et design futuriste pour créer l'expérience de communication la plus
        avancée. Rejoignez une nouvelle génération de messagerie intelligente.</p>

    </div>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Création des particules animées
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
        particle.style.animationDuration = `${Math.random() * 10 + 10}s`;

        particlesContainer.appendChild(particle);
      }

      // Menu mobile
      const menuToggle = document.getElementById('menuToggle');
      const navLinks = document.getElementById('navLinks');

      if (menuToggle) {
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

      // Fermer le menu mobile lors du clic sur un lien
      const navItems = document.querySelectorAll('.nav-links a');
      navItems.forEach(item => {
        item.addEventListener('click', function() {
          if (window.innerWidth <= 880) {
            navLinks.classList.remove('show');
            const icon = menuToggle.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
          }
        });
      });

      // Animation des statistiques
      function animateCounter(elementId, finalValue, suffix = '') {
        const element = document.getElementById(elementId);
        if (!element) return;

        let currentValue = 0;
        const increment = finalValue / 80;
        const interval = setInterval(() => {
          currentValue += increment;
          if (currentValue >= finalValue) {
            currentValue = finalValue;
            clearInterval(interval);
          }
          element.textContent = Math.floor(currentValue) + suffix;
        }, 20);
      }

      // Observer pour déclencher les animations
      const statsSection = document.querySelector('.stats');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            animateCounter('stat1', 25000, '+');
            animateCounter('stat2', 1200000, '+');
            animateCounter('stat3', 150);
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.3
      });

      if (statsSection) observer.observe(statsSection);

      // Système de notifications
      function showNotification(message, type = 'success') {
        const notification = document.getElementById('notification');
        const notificationMessage = document.getElementById('notificationMessage');

        notificationMessage.textContent = message;
        notification.style.background = type === 'error' ? 'var(--error)' : 'var(--success)';
        notification.classList.add('show');

        setTimeout(() => {
          notification.classList.remove('show');
        }, 3000);
      }

      // Gestion des boutons
      const buttons = ['heroCta', 'signupBtn', 'finalCta', 'videoDemo', 'loginBtn'];
      buttons.forEach(btnId => {
        const button = document.getElementById(btnId);
        if (button) {
          button.addEventListener('click', function(e) {
            if (btnId === 'loginBtn' || btnId === 'signupBtn' || btnId === 'heroCta' || btnId ===
              'finalCta') {
              // Ne pas bloquer la navigation pour les liens
              if (btnId === 'videoDemo') {
                e.preventDefault();
                showNotification('🎥 Lancement de la démo vidéo...');
              }
            } else {
              e.preventDefault();
              showNotification('Fonctionnalité en cours de développement ! ✨');
            }

            // Animation du bouton
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
              this.style.transform = 'scale(1)';
            }, 200);
          });
        }
      });

      // Animation des messages en temps réel
      const messagesContainers = document.querySelectorAll('.chat-messages-preview');

      setInterval(() => {
        messagesContainers.forEach(container => {
          const newMessage = document.createElement('div');
          newMessage.className = 'preview-message';

          const avatars = ['AJ', 'SC', 'KT', 'MR', 'JD', 'EW'];
          const messages = [
            "Quelqu'un a testé la nouvelle fonctionnalité de traduction?",
            "La réunion est à 15h dans le salon virtuel #3",
            "J'ai partagé les derniers rapports d'analyse",
            "L'API est maintenant disponible en version beta",
            "Les nouveaux emojis 3D sont incroyables !",
            "Qui est chaud pour une session de brainstorming ?"
          ];

          const randomAvatar = avatars[Math.floor(Math.random() * avatars.length)];
          const randomMessage = messages[Math.floor(Math.random() * messages.length)];
          const isUser = randomAvatar === 'JD';

          newMessage.innerHTML = `
            <div class="preview-avatar ${isUser ? 'user' : ''}">${randomAvatar}</div>
            <div class="preview-bubble ${isUser ? 'user' : ''}">${randomMessage}</div>
          `;

          newMessage.style.opacity = '0';
          newMessage.style.transform = 'translateY(20px)';
          container.appendChild(newMessage);

          setTimeout(() => {
            newMessage.style.transition = 'opacity 0.5s, transform 0.5s';
            newMessage.style.opacity = '1';
            newMessage.style.transform = 'translateY(0)';
          }, 10);

          const allMessages = container.querySelectorAll('.preview-message');
          if (allMessages.length > 5) {
            container.removeChild(allMessages[0]);
          }
        });
      }, 8000);

      // Animation des ancres
      document.querySelectorAll('.nav-links a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const targetId = this.getAttribute('href');
          const targetSection = document.querySelector(targetId);

          if (targetSection) {
            targetSection.scrollIntoView({
              behavior: 'smooth'
            });
          }
        });
      });

      // Animation de bienvenue
      setTimeout(() => {
        showNotification('Bienvenue sur SparkNET ! ✨');
      }, 1000);

      // Ajustement du menu lors du redimensionnement
      window.addEventListener('resize', function() {
        if (window.innerWidth > 880 && navLinks.classList.contains('show')) {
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