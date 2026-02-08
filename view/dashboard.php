<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Nexus Chat</title>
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
            --admin-accent: #ff6b6b;
            --admin-glow: rgba(255, 107, 107, 0.4);
            --text: #e0e0e0;
            --text-dim: #8a8fa3;
            --card-bg: rgba(26, 31, 46, 0.7);
            --success: #00ff88;
            --error: #ff5555;
            --warning: #ffaa00;
            --info: #00d9ff;
            --admin-card: rgba(40, 20, 30, 0.7);
        }

        body {
            background-color: var(--primary);
            color: var(--text);
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(255, 107, 107, 0.05) 0%, transparent 20%),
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
            background-color: var(--admin-accent);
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
            background: radial-gradient(circle, var(--admin-accent) 0%, transparent 70%);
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
            background: radial-gradient(circle, var(--accent) 0%, transparent 70%);
            opacity: 0.05;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            background-color: rgba(10, 14, 23, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 107, 107, 0.2);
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
            color: var(--admin-accent);
            text-shadow: 0 0 10px var(--admin-glow);
            text-decoration: none;
        }

        .logo i {
            font-size: 2.2rem;
            filter: drop-shadow(0 0 5px var(--admin-accent));
        }

        .admin-badge {
            background: var(--admin-accent);
            color: var(--primary);
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-left: 10px;
            box-shadow: 0 0 10px var(--admin-glow);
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
            color: var(--admin-accent);
        }

        .nav-links a.active {
            color: var(--admin-accent);
        }

        .nav-links a.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--admin-accent);
        }

        .admin-controls {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .view-mode {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-dim);
            font-size: 0.9rem;
        }

        .view-toggle {
            position: relative;
            width: 50px;
            height: 24px;
            background: rgba(255, 107, 107, 0.2);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .view-toggle::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background: var(--admin-accent);
            border-radius: 50%;
            transition: all 0.3s ease;
            box-shadow: 0 0 8px var(--admin-glow);
        }

        .view-toggle.active {
            background: rgba(0, 217, 255, 0.2);
        }

        .view-toggle.active::after {
            left: 28px;
            background: var(--accent);
            box-shadow: 0 0 8px var(--accent-glow);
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
            background: linear-gradient(135deg, var(--admin-accent), #ff4757);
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

        .admin-role {
            font-size: 0.75rem;
            color: var(--admin-accent);
            background: rgba(255, 107, 107, 0.1);
            padding: 2px 6px;
            border-radius: 8px;
        }

        .admin-container {
            display: flex;
            flex: 1;
            padding: 0;
        }

        .admin-sidebar {
            width: 250px;
            background: var(--admin-card);
            border-right: 1px solid rgba(255, 107, 107, 0.2);
            display: flex;
            flex-direction: column;
            padding: 20px 0;
            flex-shrink: 0;
        }

        .admin-user {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 20px 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 107, 107, 0.1);
        }

        .admin-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--admin-accent), #ff4757);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 15px;
            border: 3px solid rgba(255, 107, 107, 0.3);
            box-shadow: 0 0 20px var(--admin-glow);
        }

        .admin-name {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .admin-role-badge {
            background: var(--admin-accent);
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 10px;
            box-shadow: 0 0 10px var(--admin-glow);
        }

        .admin-stats {
            display: flex;
            justify-content: space-around;
            width: 100%;
            margin-top: 15px;
        }

        .admin-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .admin-stat-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--admin-accent);
        }

        .admin-stat-label {
            font-size: 0.7rem;
            color: var(--text-dim);
        }

        .admin-nav {
            display: flex;
            flex-direction: column;
            padding: 0 15px;
        }

        .admin-nav-section {
            margin-bottom: 25px;
        }

        .admin-nav-title {
            font-size: 0.8rem;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            padding: 0 10px;
        }

        .admin-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: var(--text);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-bottom: 5px;
            cursor: pointer;
        }

        .admin-nav-item:hover {
            background: rgba(255, 107, 107, 0.1);
            color: var(--admin-accent);
        }

        .admin-nav-item.active {
            background: rgba(255, 107, 107, 0.2);
            color: var(--admin-accent);
            border-left: 3px solid var(--admin-accent);
        }

        .admin-nav-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .admin-nav-item span {
            font-weight: 500;
            font-size: 0.95rem;
        }

        .admin-badge-small {
            background: var(--admin-accent);
            color: var(--primary);
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-left: auto;
        }

        .admin-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .admin-section {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .admin-section.active {
            display: block;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-header h2 {
            font-size: 2rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header h2 i {
            color: var(--admin-accent);
        }

        .section-actions {
            display: flex;
            gap: 15px;
        }

        .admin-btn {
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

        .admin-btn.primary {
            background: linear-gradient(90deg, var(--admin-accent), #ff4757);
            color: var(--primary);
            box-shadow: 0 0 15px var(--admin-glow);
        }

        .admin-btn.primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 20px var(--admin-glow);
        }

        .admin-btn.secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 107, 107, 0.3);
            color: var(--admin-accent);
        }

        .admin-btn.secondary:hover {
            background: rgba(255, 107, 107, 0.1);
        }

        .admin-btn.success {
            background: rgba(0, 255, 136, 0.1);
            border: 1px solid rgba(0, 255, 136, 0.3);
            color: var(--success);
        }

        .admin-btn.success:hover {
            background: rgba(0, 255, 136, 0.2);
        }

        .admin-btn.warning {
            background: rgba(255, 170, 0, 0.1);
            border: 1px solid rgba(255, 170, 0, 0.3);
            color: var(--warning);
        }

        .admin-btn.warning:hover {
            background: rgba(255, 170, 0, 0.2);
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--admin-card);
            border-radius: 12px;
            border: 1px solid rgba(255, 107, 107, 0.1);
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: rgba(255, 107, 107, 0.3);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .stat-icon.users { background: rgba(0, 217, 255, 0.1); color: var(--accent); }
        .stat-icon.active { background: rgba(0, 255, 136, 0.1); color: var(--success); }
        .stat-icon.messages { background: rgba(255, 107, 107, 0.1); color: var(--admin-accent); }
        .stat-icon.groups { background: rgba(255, 170, 0, 0.1); color: var(--warning); }

        .stat-info {
            flex: 1;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--text-dim);
        }

        .stat-change {
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stat-change.positive { color: var(--success); }
        .stat-change.negative { color: var(--error); }

        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (max-width: 1024px) {
            .charts-container {
                grid-template-columns: 1fr;
            }
        }

        .chart-card {
            background: var(--admin-card);
            border-radius: 12px;
            border: 1px solid rgba(255, 107, 107, 0.1);
            padding: 25px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-header h3 {
            font-size: 1.2rem;
            color: var(--text);
        }

        .chart-period {
            display: flex;
            gap: 10px;
        }

        .period-btn {
            padding: 5px 12px;
            border-radius: 6px;
            border: 1px solid rgba(255, 107, 107, 0.2);
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .period-btn.active {
            background: rgba(255, 107, 107, 0.2);
            border-color: var(--admin-accent);
            color: var(--admin-accent);
        }

        .period-btn:hover:not(.active) {
            background: rgba(255, 255, 255, 0.08);
        }

        .chart-placeholder {
            height: 250px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-dim);
            font-size: 0.9rem;
        }

        .chart-placeholder i {
            font-size: 2rem;
            margin-bottom: 10px;
            opacity: 0.3;
        }

        .recent-activity {
            background: var(--admin-card);
            border-radius: 12px;
            border: 1px solid rgba(255, 107, 107, 0.1);
            padding: 25px;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .activity-icon.user { background: rgba(0, 217, 255, 0.1); color: var(--accent); }
        .activity-icon.message { background: rgba(255, 107, 107, 0.1); color: var(--admin-accent); }
        .activity-icon.system { background: rgba(255, 170, 0, 0.1); color: var(--warning); }
        .activity-icon.security { background: rgba(0, 255, 136, 0.1); color: var(--success); }

        .activity-content {
            flex: 1;
        }

        .activity-text {
            font-weight: 500;
            margin-bottom: 5px;
        }

        .activity-time {
            font-size: 0.85rem;
            color: var(--text-dim);
        }

        .admin-table-container {
            background: var(--admin-card);
            border-radius: 12px;
            border: 1px solid rgba(255, 107, 107, 0.1);
            overflow: hidden;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-bottom: 1px solid rgba(255, 107, 107, 0.1);
        }

        .table-header h3 {
            font-size: 1.2rem;
            color: var(--text);
        }

        .table-search {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 107, 107, 0.2);
            border-radius: 8px;
            padding: 8px 15px;
            width: 300px;
        }

        .table-search i {
            color: var(--text-dim);
            margin-right: 10px;
        }

        .table-search input {
            background: none;
            border: none;
            color: var(--text);
            flex: 1;
            outline: none;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            text-align: left;
            padding: 15px 25px;
            background: rgba(255, 107, 107, 0.1);
            color: var(--admin-accent);
            font-weight: 600;
            font-size: 0.9rem;
            border-bottom: 1px solid rgba(255, 107, 107, 0.1);
        }

        .admin-table td {
            padding: 15px 25px;
            border-bottom: 1px solid rgba(255, 107, 107, 0.05);
        }

        .admin-table tr:hover {
            background: rgba(255, 107, 107, 0.05);
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
        }

        .user-email {
            font-size: 0.85rem;
            color: var(--text-dim);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active { background: rgba(0, 255, 136, 0.1); color: var(--success); }
        .status-inactive { background: rgba(255, 170, 0, 0.1); color: var(--warning); }
        .status-banned { background: rgba(255, 85, 85, 0.1); color: var(--error); }
        .status-pending { background: rgba(0, 217, 255, 0.1); color: var(--accent); }

        .role-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            background: rgba(255, 107, 107, 0.1);
            color: var(--admin-accent);
        }

        .role-user { background: rgba(0, 217, 255, 0.1); color: var(--accent); }
        .role-moderator { background: rgba(255, 170, 0, 0.1); color: var(--warning); }
        .role-admin { background: rgba(255, 107, 107, 0.1); color: var(--admin-accent); }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 35px;
            height: 35px;
            border-radius: 6px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .action-btn.view { background: rgba(0, 217, 255, 0.1); color: var(--accent); }
        .action-btn.edit { background: rgba(255, 170, 0, 0.1); color: var(--warning); }
        .action-btn.delete { background: rgba(255, 85, 85, 0.1); color: var(--error); }
        .action-btn.ban { background: rgba(255, 107, 107, 0.1); color: var(--admin-accent); }

        .action-btn:hover {
            transform: translateY(-3px);
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-top: 1px solid rgba(255, 107, 107, 0.1);
        }

        .pagination {
            display: flex;
            gap: 5px;
        }

        .page-btn {
            width: 35px;
            height: 35px;
            border-radius: 6px;
            border: 1px solid rgba(255, 107, 107, 0.2);
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .page-btn.active {
            background: rgba(255, 107, 107, 0.2);
            border-color: var(--admin-accent);
            color: var(--admin-accent);
        }

        .page-btn:hover:not(.active) {
            background: rgba(255, 255, 255, 0.08);
        }

        .rows-per-page {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-dim);
            font-size: 0.9rem;
        }

        .rows-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 107, 107, 0.2);
            border-radius: 6px;
            color: var(--text);
            padding: 5px 10px;
            outline: none;
        }

        .modal-overlay {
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

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background: var(--admin-card);
            border-radius: 15px;
            border: 1px solid rgba(255, 107, 107, 0.2);
            padding: 30px;
            max-width: 600px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            animation: modalAppear 0.3s ease;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes modalAppear {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .modal-header h3 {
            font-size: 1.5rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-header h3 i {
            color: var(--admin-accent);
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
            background: rgba(255, 107, 107, 0.1);
            color: var(--admin-accent);
        }

        .modal-body {
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 107, 107, 0.2);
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

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--admin-accent);
            box-shadow: 0 0 10px var(--admin-glow);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .admin-sidebar {
                width: 70px;
            }
            
            .admin-user, .admin-nav-title, .admin-nav-item span, .admin-badge-small {
                display: none;
            }
            
            .admin-nav-item {
                justify-content: center;
                padding: 15px;
            }
            
            .admin-nav-item i {
                font-size: 1.3rem;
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
            
            .admin-container {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                flex-direction: row;
                padding: 10px;
                overflow-x: auto;
            }
            
            .admin-user {
                display: none;
            }
            
            .admin-nav {
                flex-direction: row;
                flex: 1;
            }
            
            .admin-nav-section {
                margin-bottom: 0;
                margin-right: 20px;
            }
            
            .admin-nav-title {
                display: none;
            }
            
            .admin-nav-item {
                flex-direction: column;
                padding: 10px;
                text-align: center;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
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
    
    <!-- Modals -->
    <div class="modal-overlay" id="userModal">
        <div class="modal">
            <div class="modal-header">
                <h3>
                    <i class="fas fa-user-edit"></i>
                    <span id="modalUserTitle">Modifier l'utilisateur</span>
                </h3>
                <button class="close-modal" id="closeUserModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="userForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-input" id="modalUserName" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Prénom</label>
                            <input type="text" class="form-input" id="modalUserFirstName" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" id="modalUserEmail" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Rôle</label>
                            <select class="form-select" id="modalUserRole">
                                <option value="user">Utilisateur</option>
                                <option value="moderator">Modérateur</option>
                                <option value="admin">Administrateur</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Statut</label>
                            <select class="form-select" id="modalUserStatus">
                                <option value="active">Actif</option>
                                <option value="inactive">Inactif</option>
                                <option value="banned">Banni</option>
                                <option value="pending">En attente</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Date d'inscription</label>
                        <input type="text" class="form-input" id="modalUserJoined" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Notes</label>
                        <textarea class="form-textarea" id="modalUserNotes" rows="4"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-actions">
                <button class="admin-btn secondary" id="cancelUserModal">Annuler</button>
                <button class="admin-btn primary" id="saveUserModal">Enregistrer</button>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <a href="index.html" class="logo">
            <i class="fas fa-shield-alt"></i>
            <span>NEXUS ADMIN</span>
            <span class="admin-badge">Admin</span>
        </a>
        
        <nav class="nav-links">
            <a href="admin.html" class="active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Tableau de bord</span>
            </a>
            <a href="admin-users.html">
                <i class="fas fa-users"></i>
                <span>Utilisateurs</span>
            </a>
            <a href="admin-messages.html">
                <i class="fas fa-comments"></i>
                <span>Messages</span>
            </a>
            <a href="admin-reports.html">
                <i class="fas fa-flag"></i>
                <span>Signalements</span>
            </a>
            <a href="admin-system.html">
                <i class="fas fa-server"></i>
                <span>Système</span>
            </a>
        </nav>
        
        <div class="admin-controls">
            <div class="view-mode">
                <span>Vue normale</span>
                <div class="view-toggle" id="viewToggle"></div>
                <span>Admin</span>
            </div>
            
            <div class="user-profile-header">
                <div class="avatar-small">SA</div>
                <div class="username-small">Super Admin</div>
                <div class="admin-role">Super Admin</div>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="admin-user">
                <div class="admin-avatar">SA</div>
                <div class="admin-name">Super Admin</div>
                <div class="admin-role-badge">Super Administrateur</div>
                <div class="admin-stats">
                    <div class="admin-stat">
                        <div class="admin-stat-value">42</div>
                        <div class="admin-stat-label">Actions</div>
                    </div>
                    <div class="admin-stat">
                        <div class="admin-stat-value">7</div>
                        <div class="admin-stat-label">Aujourd'hui</div>
                    </div>
                </div>
            </div>
            
            <div class="admin-nav">
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Gestion</div>
                    <a href="#" class="admin-nav-item active" data-section="dashboard">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Tableau de bord</span>
                    </a>
                    <a href="#" class="admin-nav-item" data-section="users">
                        <i class="fas fa-users"></i>
                        <span>Utilisateurs</span>
                        <span class="admin-badge-small">156</span>
                    </a>
                    <a href="#" class="admin-nav-item" data-section="messages">
                        <i class="fas fa-comments"></i>
                        <span>Messages</span>
                        <span class="admin-badge-small">1.2K</span>
                    </a>
                    <a href="#" class="admin-nav-item" data-section="groups">
                        <i class="fas fa-users-cog"></i>
                        <span>Groupes</span>
                        <span class="admin-badge-small">24</span>
                    </a>
                </div>
                
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Modération</div>
                    <a href="#" class="admin-nav-item" data-section="reports">
                        <i class="fas fa-flag"></i>
                        <span>Signalements</span>
                        <span class="admin-badge-small">12</span>
                    </a>
                    <a href="#" class="admin-nav-item" data-section="moderation">
                        <i class="fas fa-gavel"></i>
                        <span>Modération</span>
                        <span class="admin-badge-small">5</span>
                    </a>
                    <a href="#" class="admin-nav-item" data-section="bans">
                        <i class="fas fa-ban"></i>
                        <span>Bannissements</span>
                        <span class="admin-badge-small">3</span>
                    </a>
                </div>
                
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Système</div>
                    <a href="#" class="admin-nav-item" data-section="analytics">
                        <i class="fas fa-chart-line"></i>
                        <span>Analytiques</span>
                    </a>
                    <a href="#" class="admin-nav-item" data-section="logs">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Logs système</span>
                    </a>
                    <a href="#" class="admin-nav-item" data-section="settings">
                        <i class="fas fa-cogs"></i>
                        <span>Paramètres</span>
                    </a>
                    <a href="#" class="admin-nav-item" data-section="backup">
                        <i class="fas fa-database"></i>
                        <span>Sauvegarde</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Contenu -->
        <div class="admin-content">
            <!-- Tableau de bord -->
            <div class="admin-section active" id="dashboard-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-tachometer-alt"></i>
                        Tableau de bord Administrateur
                    </h2>
                    <div class="section-actions">
                        <button class="admin-btn secondary">
                            <i class="fas fa-download"></i>
                            Exporter
                        </button>
                        <button class="admin-btn primary">
                            <i class="fas fa-sync-alt"></i>
                            Actualiser
                        </button>
                    </div>
                </div>
                
                <div class="stats-cards">
                    <div class="stat-card">
                        <div class="stat-icon users">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">1,248</div>
                            <div class="stat-label">Utilisateurs totaux</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +12% ce mois
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon active">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">842</div>
                            <div class="stat-label">Utilisateurs actifs</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +8% aujourd'hui
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon messages">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">12.5K</div>
                            <div class="stat-label">Messages aujourd'hui</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +24% cette semaine
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon groups">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">156</div>
                            <div class="stat-label">Groupes actifs</div>
                            <div class="stat-change negative">
                                <i class="fas fa-arrow-down"></i>
                                -2% ce mois
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="charts-container">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Activité des utilisateurs</h3>
                            <div class="chart-period">
                                <button class="period-btn active">7j</button>
                                <button class="period-btn">30j</button>
                                <button class="period-btn">90j</button>
                            </div>
                        </div>
                        <div class="chart-placeholder">
                            <div style="text-align: center;">
                                <i class="fas fa-chart-line"></i>
                                <div>Graphique d'activité des utilisateurs</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Répartition des rôles</h3>
                            <div class="chart-period">
                                <button class="period-btn active">Mois</button>
                                <button class="period-btn">Trimestre</button>
                                <button class="period-btn">Année</button>
                            </div>
                        </div>
                        <div class="chart-placeholder">
                            <div style="text-align: center;">
                                <i class="fas fa-chart-pie"></i>
                                <div>Graphique de répartition des rôles</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="recent-activity">
                    <h3 style="margin-bottom: 20px; font-size: 1.2rem; color: var(--text);">
                        <i class="fas fa-history"></i>
                        Activité récente
                    </h3>
                    
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon user">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-text">Nouvel utilisateur inscrit: John Doe</div>
                                <div class="activity-time">Il y a 5 minutes</div>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon message">
                                <i class="fas fa-comment-slash"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-text">Message signalé modéré par Alex Johnson</div>
                                <div class="activity-time">Il y a 15 minutes</div>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon system">
                                <i class="fas fa-cog"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-text">Mise à jour système effectuée (v2.5.1)</div>
                                <div class="activity-time">Il y a 1 heure</div>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon security">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-text">Tentative de connexion suspecte bloquée</div>
                                <div class="activity-time">Il y a 2 heures</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Gestion des utilisateurs -->
            <div class="admin-section" id="users-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-users"></i>
                        Gestion des utilisateurs
                    </h2>
                    <div class="section-actions">
                        <button class="admin-btn secondary">
                            <i class="fas fa-filter"></i>
                            Filtrer
                        </button>
                        <button class="admin-btn primary" id="addUserBtn">
                            <i class="fas fa-user-plus"></i>
                            Ajouter un utilisateur
                        </button>
                    </div>
                </div>
                
                <div class="admin-table-container">
                    <div class="table-header">
                        <h3>Tous les utilisateurs</h3>
                        <div class="table-search">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Rechercher un utilisateur...">
                        </div>
                    </div>
                    
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Inscription</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <!-- Les utilisateurs seront ajoutés dynamiquement -->
                        </tbody>
                    </table>
                    
                    <div class="table-footer">
                        <div class="pagination">
                            <button class="page-btn active">1</button>
                            <button class="page-btn">2</button>
                            <button class="page-btn">3</button>
                            <button class="page-btn">4</button>
                            <button class="page-btn">5</button>
                        </div>
                        
                        <div class="rows-per-page">
                            <span>Afficher</span>
                            <select class="rows-select">
                                <option>10</option>
                                <option selected>25</option>
                                <option>50</option>
                                <option>100</option>
                            </select>
                            <span>entrées</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Autres sections (Messages, Groupes, Signalements, etc.) -->
            <div class="admin-section" id="messages-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-comments"></i>
                        Gestion des messages
                    </h2>
                </div>
                <!-- Contenu à développer -->
            </div>
            
            <div class="admin-section" id="groups-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-users-cog"></i>
                        Gestion des groupes
                    </h2>
                </div>
                <!-- Contenu à développer -->
            </div>
            
            <div class="admin-section" id="reports-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-flag"></i>
                        Signalements
                    </h2>
                </div>
                <!-- Contenu à développer -->
            </div>
            
            <div class="admin-section" id="moderation-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-gavel"></i>
                        Modération
                    </h2>
                </div>
                <!-- Contenu à développer -->
            </div>
            
            <div class="admin-section" id="bans-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-ban"></i>
                        Bannissements
                    </h2>
                </div>
                <!-- Contenu à développer -->
            </div>
            
            <div class="admin-section" id="analytics-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-chart-line"></i>
                        Analytiques
                    </h2>
                </div>
                <!-- Contenu à développer -->
            </div>
            
            <div class="admin-section" id="logs-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-clipboard-list"></i>
                        Logs système
                    </h2>
                </div>
                <!-- Contenu à développper -->
            </div>
            
            <div class="admin-section" id="settings-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-cogs"></i>
                        Paramètres système
                    </h2>
                </div>
                <!-- Contenu à développer -->
            </div>
            
            <div class="admin-section" id="backup-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-database"></i>
                        Sauvegarde et restauration
                    </h2>
                </div>
                <!-- Contenu à développer -->
            </div>
        </div>
    </div>

    <script>
        // Données de démonstration
        const demoUsers = [
            {
                id: 1,
                firstName: "John",
                lastName: "Doe",
                email: "john.doe@nexus.chat",
                role: "user",
                status: "active",
                joined: "15/03/2023",
                avatarColor: "linear-gradient(135deg, #00d9ff, #0099cc)",
                notes: "Utilisateur régulier, bon comportement"
            },
            {
                id: 2,
                firstName: "Sarah",
                lastName: "Chen",
                email: "sarah.chen@nexus.chat",
                role: "moderator",
                status: "active",
                joined: "22/02/2023",
                avatarColor: "linear-gradient(135deg, #8a2be2, #4b0082)",
                notes: "Modératrice efficace, 42 actions cette semaine"
            },
            {
                id: 3,
                firstName: "Alex",
                lastName: "Johnson",
                email: "alex.johnson@nexus.chat",
                role: "admin",
                status: "active",
                joined: "10/01/2023",
                avatarColor: "linear-gradient(135deg, #ff6b6b, #ff4757)",
                notes: "Administrateur système, accès complet"
            },
            {
                id: 4,
                firstName: "Marcus",
                lastName: "Rivera",
                email: "marcus.rivera@nexus.chat",
                role: "user",
                status: "inactive",
                joined: "05/04/2023",
                avatarColor: "linear-gradient(135deg, #00b09b, #96c93d)",
                notes: "Inactif depuis 2 semaines"
            },
            {
                id: 5,
                firstName: "Lena",
                lastName: "Kowalski",
                email: "lena.kowalski@nexus.chat",
                role: "user",
                status: "banned",
                joined: "18/03/2023",
                avatarColor: "linear-gradient(135deg, #654ea3, #da98b4)",
                notes: "Banni pour comportement inapproprié"
            },
            {
                id: 6,
                firstName: "Kai",
                lastName: "Tanaka",
                email: "kai.tanaka@nexus.chat",
                role: "user",
                status: "pending",
                joined: "30/05/2023",
                avatarColor: "linear-gradient(135deg, #ff416c, #ff4b2b)",
                notes: "En attente de vérification email"
            },
            {
                id: 7,
                firstName: "Emma",
                lastName: "Wilson",
                email: "emma.wilson@nexus.chat",
                role: "moderator",
                status: "active",
                joined: "12/02/2023",
                avatarColor: "linear-gradient(135deg, #f46b45, #eea849)",
                notes: "Nouvelle modératrice, en formation"
            },
            {
                id: 8,
                firstName: "David",
                lastName: "Miller",
                email: "david.miller@nexus.chat",
                role: "user",
                status: "active",
                joined: "08/06/2023",
                avatarColor: "linear-gradient(135deg, #5f2c82, #49a09d)",
                notes: "Utilisateur très actif, 156 messages/jour"
            }
        ];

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
            
            // Navigation dans l'admin
            const navItems = document.querySelectorAll('.admin-nav-item');
            const sections = document.querySelectorAll('.admin-section');
            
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
            
            // Toggle vue admin/normale
            const viewToggle = document.getElementById('viewToggle');
            
            viewToggle.addEventListener('click', function() {
                this.classList.toggle('active');
                
                if (this.classList.contains('active')) {
                    showNotification("Mode administrateur activé");
                } else {
                    showNotification("Mode normal activé");
                }
            });
            
            // Charger les utilisateurs
            loadUsersTable();
            
            // Gestion du modal utilisateur
            const userModal = document.getElementById('userModal');
            const closeUserModal = document.getElementById('closeUserModal');
            const cancelUserModal = document.getElementById('cancelUserModal');
            const saveUserModal = document.getElementById('saveUserModal');
            const addUserBtn = document.getElementById('addUserBtn');
            const usersTableBody = document.getElementById('usersTableBody');
            
            let currentUser = null;
            let isEditing = false;
            
            function openUserModal(user = null) {
                currentUser = user;
                isEditing = user !== null;
                
                // Remplir le modal
                const title = document.getElementById('modalUserTitle');
                const nameInput = document.getElementById('modalUserName');
                const firstNameInput = document.getElementById('modalUserFirstName');
                const emailInput = document.getElementById('modalUserEmail');
                const roleSelect = document.getElementById('modalUserRole');
                const statusSelect = document.getElementById('modalUserStatus');
                const joinedInput = document.getElementById('modalUserJoined');
                const notesInput = document.getElementById('modalUserNotes');
                
                if (isEditing) {
                    title.textContent = "Modifier l'utilisateur";
                    nameInput.value = user.lastName;
                    firstNameInput.value = user.firstName;
                    emailInput.value = user.email;
                    roleSelect.value = user.role;
                    statusSelect.value = user.status;
                    joinedInput.value = user.joined;
                    notesInput.value = user.notes || "";
                } else {
                    title.textContent = "Ajouter un utilisateur";
                    nameInput.value = "";
                    firstNameInput.value = "";
                    emailInput.value = "";
                    roleSelect.value = "user";
                    statusSelect.value = "active";
                    joinedInput.value = new Date().toLocaleDateString('fr-FR');
                    notesInput.value = "";
                }
                
                userModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            
            function closeUserModalFunc() {
                userModal.classList.remove('active');
                document.body.style.overflow = 'auto';
                currentUser = null;
                isEditing = false;
            }
            
            closeUserModal.addEventListener('click', closeUserModalFunc);
            cancelUserModal.addEventListener('click', closeUserModalFunc);
            
            addUserBtn.addEventListener('click', function() {
                openUserModal();
            });
            
            saveUserModal.addEventListener('click', function() {
                // Récupérer les valeurs du formulaire
                const lastName = document.getElementById('modalUserName').value;
                const firstName = document.getElementById('modalUserFirstName').value;
                const email = document.getElementById('modalUserEmail').value;
                const role = document.getElementById('modalUserRole').value;
                const status = document.getElementById('modalUserStatus').value;
                const joined = document.getElementById('modalUserJoined').value;
                const notes = document.getElementById('modalUserNotes').value;
                
                if (!lastName || !firstName || !email) {
                    showNotification("Veuillez remplir tous les champs obligatoires", "error");
                    return;
                }
                
                if (isEditing) {
                    // Mettre à jour l'utilisateur existant
                    const userIndex = demoUsers.findIndex(u => u.id === currentUser.id);
                    if (userIndex !== -1) {
                        demoUsers[userIndex].lastName = lastName;
                        demoUsers[userIndex].firstName = firstName;
                        demoUsers[userIndex].email = email;
                        demoUsers[userIndex].role = role;
                        demoUsers[userIndex].status = status;
                        demoUsers[userIndex].notes = notes;
                        
                        showNotification("Utilisateur mis à jour avec succès");
                    }
                } else {
                    // Ajouter un nouvel utilisateur
                    const newId = demoUsers.length > 0 ? Math.max(...demoUsers.map(u => u.id)) + 1 : 1;
                    
                    const newUser = {
                        id: newId,
                        firstName: firstName,
                        lastName: lastName,
                        email: email,
                        role: role,
                        status: status,
                        joined: joined,
                        avatarColor: getRandomGradient(),
                        notes: notes
                    };
                    
                    demoUsers.push(newUser);
                    showNotification("Utilisateur ajouté avec succès");
                }
                
                // Recharger la table
                loadUsersTable();
                
                // Fermer le modal
                closeUserModalFunc();
            });
            
            // Fermer le modal en cliquant à l'extérieur
            userModal.addEventListener('click', function(event) {
                if (event.target === userModal) {
                    closeUserModalFunc();
                }
            });
            
            // Fonctions d'aide
            function loadUsersTable() {
                usersTableBody.innerHTML = '';
                
                demoUsers.forEach(user => {
                    const row = document.createElement('tr');
                    
                    // Déterminer la classe du rôle
                    let roleClass = 'role-badge';
                    if (user.role === 'user') roleClass += ' role-user';
                    else if (user.role === 'moderator') roleClass += ' role-moderator';
                    else if (user.role === 'admin') roleClass += ' role-admin';
                    
                    // Déterminer la classe du statut
                    let statusClass = 'status-badge';
                    if (user.status === 'active') statusClass += ' status-active';
                    else if (user.status === 'inactive') statusClass += ' status-inactive';
                    else if (user.status === 'banned') statusClass += ' status-banned';
                    else if (user.status === 'pending') statusClass += ' status-pending';
                    
                    // Texte du statut
                    let statusText = user.status;
                    if (user.status === 'active') statusText = 'Actif';
                    else if (user.status === 'inactive') statusText = 'Inactif';
                    else if (user.status === 'banned') statusText = 'Banni';
                    else if (user.status === 'pending') statusText = 'En attente';
                    
                    // Texte du rôle
                    let roleText = user.role;
                    if (user.role === 'user') roleText = 'Utilisateur';
                    else if (user.role === 'moderator') roleText = 'Modérateur';
                    else if (user.role === 'admin') roleText = 'Administrateur';
                    
                    row.innerHTML = `
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar" style="background: ${user.avatarColor};">
                                    ${user.firstName.charAt(0)}${user.lastName.charAt(0)}
                                </div>
                                <div class="user-info">
                                    <div class="user-name">${user.firstName} ${user.lastName}</div>
                                    <div class="user-email">${user.email}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="${roleClass}">${roleText}</span></td>
                        <td><span class="${statusClass}">${statusText}</span></td>
                        <td>${user.joined}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn view" data-action="view" data-id="${user.id}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="action-btn edit" data-action="edit" data-id="${user.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn delete" data-action="delete" data-id="${user.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button class="action-btn ban" data-action="ban" data-id="${user.id}">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </div>
                        </td>
                    `;
                    
                    usersTableBody.appendChild(row);
                });
                
                // Ajouter les événements aux boutons d'action
                document.querySelectorAll('[data-action="view"]').forEach(button => {
                    button.addEventListener('click', function() {
                        const userId = parseInt(this.dataset.id);
                        const user = demoUsers.find(u => u.id === userId);
                        if (user) {
                            alert(`Vue détaillée de ${user.firstName} ${user.lastName}\n\nEmail: ${user.email}\nRôle: ${user.role}\nStatut: ${user.status}\nInscrit le: ${user.joined}\n\nNotes: ${user.notes || "Aucune note"}`);
                        }
                    });
                });
                
                document.querySelectorAll('[data-action="edit"]').forEach(button => {
                    button.addEventListener('click', function() {
                        const userId = parseInt(this.dataset.id);
                        const user = demoUsers.find(u => u.id === userId);
                        if (user) {
                            openUserModal(user);
                        }
                    });
                });
                
                document.querySelectorAll('[data-action="delete"]').forEach(button => {
                    button.addEventListener('click', function() {
                        const userId = parseInt(this.dataset.id);
                        const user = demoUsers.find(u => u.id === userId);
                        
                        if (user && confirm(`Êtes-vous sûr de vouloir supprimer l'utilisateur ${user.firstName} ${user.lastName} ? Cette action est irréversible.`)) {
                            const userIndex = demoUsers.findIndex(u => u.id === userId);
                            if (userIndex !== -1) {
                                demoUsers.splice(userIndex, 1);
                                loadUsersTable();
                                showNotification("Utilisateur supprimé avec succès");
                            }
                        }
                    });
                });
                
                document.querySelectorAll('[data-action="ban"]').forEach(button => {
                    button.addEventListener('click', function() {
                        const userId = parseInt(this.dataset.id);
                        const user = demoUsers.find(u => u.id === userId);
                        
                        if (user) {
                            const action = user.status === 'banned' ? 'débannir' : 'bannir';
                            if (confirm(`Êtes-vous sûr de vouloir ${action} l'utilisateur ${user.firstName} ${user.lastName} ?`)) {
                                const userIndex = demoUsers.findIndex(u => u.id === userId);
                                if (userIndex !== -1) {
                                    demoUsers[userIndex].status = user.status === 'banned' ? 'active' : 'banned';
                                    loadUsersTable();
                                    showNotification(`Utilisateur ${action} avec succès`);
                                }
                            }
                        }
                    });
                });
            }
            
            function getRandomGradient() {
                const gradients = [
                    "linear-gradient(135deg, #00d9ff, #0099cc)",
                    "linear-gradient(135deg, #8a2be2, #4b0082)",
                    "linear-gradient(135deg, #ff6b6b, #ff4757)",
                    "linear-gradient(135deg, #00b09b, #96c93d)",
                    "linear-gradient(135deg, #654ea3, #da98b4)",
                    "linear-gradient(135deg, #ff416c, #ff4b2b)",
                    "linear-gradient(135deg, #f46b45, #eea849)",
                    "linear-gradient(135deg, #5f2c82, #49a09d)",
                    "linear-gradient(135deg, #ff5e62, #ff9966)"
                ];
                
                return gradients[Math.floor(Math.random() * gradients.length)];
            }
            
            function showNotification(message, type = "success") {
                // Créer une notification
                const notification = document.createElement('div');
                notification.style.position = 'fixed';
                notification.style.bottom = '20px';
                notification.style.right = '20px';
                notification.style.background = type === "error" ? 'var(--error)' : 'var(--success)';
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
                    <i class="fas fa-${type === "error" ? "exclamation-triangle" : "check-circle"}"></i>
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