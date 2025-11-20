<!DOCTYPE html>
<?php
// Tentukan halaman mana yang akan ditampilkan
$page = isset($_GET['page']) ? $_GET['page'] : 'welcome';
?>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>
        <?php if ($page == 'welcome'): ?>
            Welcome to Izzudin Ali's Portfolio
        <?php else: ?>
            Izzudin Ali - Designer & Developer Portfolio
        <?php endif; ?>
    </title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    
    <!-- YouTube Music Player Styles -->
    <style>
        .music-player {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
            background: rgba(79, 70, 229, 0.9);
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .music-player:hover {
            background: rgba(79, 70, 229, 1);
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .music-player.playing {
            background: rgba(6, 214, 160, 0.9);
            animation: pulse 2s infinite;
        }

        .music-player.playing:hover {
            background: rgba(6, 214, 160, 1);
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(6, 214, 160, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(6, 214, 160, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(6, 214, 160, 0);
            }
        }

        /* Hidden YouTube Player */
        .youtube-hidden {
            position: fixed;
            top: -1000px;
            left: -1000px;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }
    </style>
    
    <?php if ($page == 'welcome'): ?>
    <!-- Styles untuk Welcome Page -->
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#4F46E5",
                        "background-light": "#f6f6f8",
                        "background-dark": "#121212",
                    },
                    fontFamily: {
                        "display": ["Space Grotesk", "sans-serif"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        
        .slide-in {
            animation: slideIn 1s ease-out;
        }
        
        .pulse-glow {
            animation: pulseGlow 2s infinite;
        }
        
        .float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideIn {
            from { 
                opacity: 0;
                transform: translateY(30px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulseGlow {
            0% {
                box-shadow: 0 0 5px rgba(79, 70, 229, 0.4);
            }
            50% {
                box-shadow: 0 0 20px rgba(79, 70, 229, 0.8);
            }
            100% {
                box-shadow: 0 0 5px rgba(79, 70, 229, 0.4);
            }
        }
        
        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
            100% {
                transform: translateY(0px);
            }
        }
        
        .bg-pattern {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(79, 70, 229, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(79, 70, 229, 0.05) 0%, transparent 50%);
        }
    </style>
    <?php else: ?>
    <!-- Styles untuk Portfolio Page -->
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#8B5CF6",
                        "primary-light": "#A78BFA",
                        "background-light": "#0F172A",
                        "background-dark": "#0A0F1C",
                        "card-dark": "#1E293B",
                        "accent": "#06D6A0"
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.75rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "full": "9999px"
                    },
                    boxShadow: {
                        "glow": "0 0 20px rgba(139, 92, 246, 0.3)",
                        "glow-hover": "0 0 30px rgba(139, 92, 246, 0.5)"
                    }
                },
            },
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        /* Custom gradient backgrounds */
        .gradient-bg {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #8B5CF6 0%, #06D6A0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.2);
        }
        
        .skill-icon {
            background: linear-gradient(135deg, #8B5CF6, #06D6A0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Animated background elements */
        .floating-shapes::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(6, 214, 160, 0.1) 100%);
            top: 10%;
            left: 5%;
            z-index: -1;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-shapes::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.05) 0%, rgba(6, 214, 160, 0.05) 100%);
            bottom: 10%;
            right: 5%;
            z-index: -1;
            animation: float 8s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        /* Section dividers */
        .section-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #8B5CF6 50%, transparent 100%);
            margin: 3rem 0;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #0F172A;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #8B5CF6;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #A78BFA;
        }

        /* 3D Grey Visual Effects */
        .particle-3d {
            position: fixed;
            z-index: 0;
            pointer-events: none;
            opacity: 0.8;
            filter: blur(0.5px);
        }
        
        .cube-3d {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #6B7280, #9CA3AF, #D1D5DB);
            transform-style: preserve-3d;
            animation: cube-rotate 20s linear infinite;
            box-shadow: 
                0 0 20px rgba(156, 163, 175, 0.3),
                inset 0 0 20px rgba(255, 255, 255, 0.1);
        }
        
        .sphere-3d {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #9CA3AF, #6B7280, #4B5563);
            animation: sphere-pulse 15s ease-in-out infinite;
            box-shadow: 
                0 0 25px rgba(156, 163, 175, 0.4),
                inset 0 0 15px rgba(255, 255, 255, 0.1);
        }
        
        .pyramid-3d {
            width: 0;
            height: 0;
            border-left: 25px solid transparent;
            border-right: 25px solid transparent;
            border-bottom: 45px solid #6B7280;
            position: relative;
            animation: pyramid-rotate 25s linear infinite;
            filter: drop-shadow(0 0 10px rgba(107, 114, 128, 0.3));
        }
        
        .pyramid-3d::before {
            content: '';
            position: absolute;
            width: 0;
            height: 0;
            border-left: 25px solid transparent;
            border-right: 25px solid transparent;
            border-bottom: 45px solid #9CA3AF;
            transform: rotateY(180deg) rotateX(60deg);
            left: -25px;
            top: 15px;
        }
        
        .diamond-3d {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #9CA3AF, #6B7280);
            transform: rotate(45deg);
            animation: diamond-spin 18s linear infinite;
            box-shadow: 
                0 0 20px rgba(156, 163, 175, 0.3),
                inset 0 0 15px rgba(255, 255, 255, 0.1);
        }
        
        .cylinder-3d {
            width: 35px;
            height: 60px;
            background: linear-gradient(to bottom, #9CA3AF, #6B7280, #9CA3AF);
            border-radius: 50% / 10%;
            animation: cylinder-move 22s ease-in-out infinite;
            box-shadow: 
                0 0 20px rgba(156, 163, 175, 0.3),
                inset 0 0 15px rgba(255, 255, 255, 0.1);
        }
        
        .torus-3d {
            width: 60px;
            height: 60px;
            border: 8px solid #9CA3AF;
            border-radius: 50%;
            position: relative;
            animation: torus-spin 30s linear infinite;
            box-shadow: 
                0 0 25px rgba(156, 163, 175, 0.3),
                inset 0 0 15px rgba(255, 255, 255, 0.1);
        }
        
        .torus-3d::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: #6B7280;
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* 3D Animations */
        @keyframes cube-rotate {
            0% { 
                transform: translate(0, 0) rotateX(0deg) rotateY(0deg) rotateZ(0deg); 
            }
            25% { 
                transform: translate(30px, -40px) rotateX(90deg) rotateY(45deg) rotateZ(45deg); 
            }
            50% { 
                transform: translate(60px, 20px) rotateX(180deg) rotateY(90deg) rotateZ(90deg); 
            }
            75% { 
                transform: translate(20px, 50px) rotateX(270deg) rotateY(135deg) rotateZ(135deg); 
            }
            100% { 
                transform: translate(0, 0) rotateX(360deg) rotateY(180deg) rotateZ(180deg); 
            }
        }
        
        @keyframes sphere-pulse {
            0%, 100% { 
                transform: translate(0, 0) scale(1);
                opacity: 0.7;
            }
            25% { 
                transform: translate(-40px, -30px) scale(1.2);
                opacity: 0.9;
            }
            50% { 
                transform: translate(50px, 20px) scale(0.8);
                opacity: 0.6;
            }
            75% { 
                transform: translate(-20px, 40px) scale(1.1);
                opacity: 0.8;
            }
        }
        
        @keyframes pyramid-rotate {
            0% { 
                transform: translate(0, 0) rotateX(0deg) rotateY(0deg); 
            }
            33% { 
                transform: translate(50px, -25px) rotateX(60deg) rotateY(120deg); 
            }
            66% { 
                transform: translate(-30px, 35px) rotateX(120deg) rotateY(240deg); 
            }
            100% { 
                transform: translate(0, 0) rotateX(180deg) rotateY(360deg); 
            }
        }
        
        @keyframes diamond-spin {
            0% { 
                transform: translate(0, 0) rotate(45deg) scale(1); 
            }
            25% { 
                transform: translate(-35px, 25px) rotate(135deg) scale(1.3); 
            }
            50% { 
                transform: translate(45px, -15px) rotate(225deg) scale(0.8); 
            }
            75% { 
                transform: translate(15px, 40px) rotate(315deg) scale(1.2); 
            }
            100% { 
                transform: translate(0, 0) rotate(405deg) scale(1); 
            }
        }
        
        @keyframes cylinder-move {
            0%, 100% { 
                transform: translate(0, 0) rotateX(0deg); 
            }
            25% { 
                transform: translate(40px, -20px) rotateX(90deg); 
            }
            50% { 
                transform: translate(-25px, 30px) rotateX(180deg); 
            }
            75% { 
                transform: translate(-40px, -15px) rotateX(270deg); 
            }
        }
        
        @keyframes torus-spin {
            0% { 
                transform: translate(0, 0) rotate(0deg) scale(1); 
            }
            25% { 
                transform: translate(35px, 25px) rotate(90deg) scale(1.2); 
            }
            50% { 
                transform: translate(-40px, -20px) rotate(180deg) scale(0.9); 
            }
            75% { 
                transform: translate(20px, -35px) rotate(270deg) scale(1.1); 
            }
            100% { 
                transform: translate(0, 0) rotate(360deg) scale(1); 
            }
        }

        /* Particle positions */
        .particle-1 { top: 15%; left: 8%; animation-delay: 0s; }
        .particle-2 { top: 25%; right: 12%; animation-delay: 2s; }
        .particle-3 { bottom: 20%; left: 15%; animation-delay: 4s; }
        .particle-4 { bottom: 30%; right: 8%; animation-delay: 6s; }
        .particle-5 { top: 45%; left: 20%; animation-delay: 8s; }
        .particle-6 { top: 60%; right: 18%; animation-delay: 10s; }
        .particle-7 { bottom: 45%; left: 5%; animation-delay: 12s; }
        .particle-8 { top: 35%; right: 5%; animation-delay: 14s; }

        /* Ensure content stays above particles */
        .layout-container,
        header,
        main,
        footer {
            position: relative;
            z-index: 10;
        }

        /* Portrait image styling */
        .portrait-image {
            aspect-ratio: 3/4;
            object-fit: cover;
        }
        
        .portrait-container {
            aspect-ratio: 3/4;
        }

        /* Rocket Animations */
        .rocket-container {
            position: fixed;
            z-index: 5;
            pointer-events: none;
        }

        .rocket {
            width: 80px;
            height: 180px;
            position: relative;
            animation: rocket-fly 6s linear infinite;
        }

        .rocket-left {
            left: 8%;
        }

        .rocket-right {
            right: 8%;
        }

        /* Rocket Body */
        .rocket-body {
            width: 60px;
            height: 140px;
            background: linear-gradient(45deg, #ff4444, #ff6b35, #ff8e53);
            border-radius: 50% 50% 40% 40%;
            position: relative;
            transform: rotate(180deg);
            margin: 0 auto;
            box-shadow: 0 0 20px rgba(255, 107, 53, 0.5);
        }

        /* Rocket Fins */
        .rocket-fin {
            position: absolute;
            bottom: -15px;
            width: 20px;
            height: 30px;
            background: linear-gradient(45deg, #ff6b35, #ff4444);
            clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
        }

        .rocket-fin.left {
            left: 5px;
            transform: rotate(-30deg);
        }

        .rocket-fin.right {
            right: 5px;
            transform: rotate(30deg);
        }

        /* Rocket Window */
        .rocket-window {
            position: absolute;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 20px;
            background: #87CEEB;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 10px rgba(135, 206, 235, 0.8);
        }

        /* Rocket Flame */
        .rocket-flame {
            position: absolute;
            bottom: -40px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 60px;
            background: linear-gradient(to bottom, #ffff00, #ff8c00, #ff4500);
            border-radius: 50% 50% 20% 20%;
            filter: blur(2px);
            animation: flame-flicker 0.3s ease-in-out infinite alternate;
        }

        .flame-spark {
            position: absolute;
            bottom: -50px;
            width: 8px;
            height: 8px;
            background: #ffff00;
            border-radius: 50%;
            animation: spark-float 1s ease-in infinite;
            filter: blur(1px);
        }

        .spark-1 {
            left: 35%;
            animation-delay: 0s;
        }

        .spark-2 {
            left: 50%;
            animation-delay: 0.2s;
        }

        .spark-3 {
            left: 65%;
            animation-delay: 0.4s;
        }

        /* Smoke Trail */
        .smoke-trail {
            position: absolute;
            bottom: -80px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 100px;
        }

        .smoke-particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 50%;
            animation: smoke-rise 3s ease-out infinite;
            filter: blur(3px);
        }

        @keyframes rocket-fly {
            0% {
                transform: translateY(100vh) scale(0.8);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            80% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) scale(1.2);
                opacity: 0;
            }
        }

        @keyframes flame-flicker {
            0% {
                height: 60px;
                opacity: 1;
            }
            100% {
                height: 70px;
                opacity: 0.8;
            }
        }

        @keyframes spark-float {
            0% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
            100% {
                transform: translateY(-20px) scale(0.5);
                opacity: 0;
            }
        }

        @keyframes smoke-rise {
            0% {
                transform: translateY(0) scale(1) rotate(0deg);
                opacity: 0.8;
            }
            100% {
                transform: translateY(-80px) scale(3) rotate(180deg);
                opacity: 0;
            }
        }

        /* Delay for right rocket */
        .rocket-right {
            animation-delay: 3s;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(10px);
        }

        .modal-content {
            position: relative;
            margin: auto;
            display: block;
            width: 90%;
            max-width: 900px;
            max-height: 90vh;
            margin-top: 5vh;
            border-radius: 1rem;
            box-shadow: 0 0 50px rgba(139, 92, 246, 0.3);
            animation: zoomIn 0.3s ease;
        }

        .project-modal-content {
            background: #1E293B;
            border-radius: 1rem;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            max-height: 90vh;
        }

        /* Profile Modal Specific Styles */
        .profile-modal-content {
            max-width: 400px;
            max-height: 80vh;
            width: auto;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 0 50px rgba(139, 92, 246, 0.3);
            animation: zoomIn 0.3s ease;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .profile-image {
            width: 100%;
            height: auto;
            max-height: 70vh;
            object-fit: contain;
            border-radius: 1rem;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
            z-index: 101;
        }

        .close:hover,
        .close:focus {
            color: #8B5CF6;
            text-decoration: none;
            cursor: pointer;
        }

        /* Sound effect button */
        .sound-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 50;
            background: rgba(139, 92, 246, 0.8);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .sound-toggle:hover {
            background: rgba(139, 92, 246, 1);
            transform: scale(1.1);
        }

        .sound-toggle.muted {
            background: rgba(107, 114, 128, 0.8);
        }

        .sound-toggle.muted:hover {
            background: rgba(107, 114, 128, 1);
        }

        /* Project Modal Specific Styles */
        .project-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .project-details {
            padding: 2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .project-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: white;
        }

        .project-description {
            color: #94A3B8;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex: 1;
        }

        .project-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }

        /* Social Media Icons */
        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .instagram-icon {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
        }

        .whatsapp-icon {
            background: #25D366;
        }

        .social-icon:hover {
            transform: scale(1.1);
            box-shadow: 0 0 15px rgba(139, 92, 246, 0.5);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .profile-modal-content {
                max-width: 90%;
                max-height: 85vh;
            }
        }

        @media (min-width: 768px) {
            .project-modal-content {
                flex-direction: row;
                max-height: 600px;
            }
            
            .project-image {
                width: 50%;
                height: auto;
            }
            
            .project-details {
                width: 50%;
            }
        }
    </style>
    <?php endif; ?>
</head>

<body class="<?php echo $page == 'welcome' ? 'bg-background-light dark:bg-background-dark font-display text-[#E5E5E5]' : 'gradient-bg font-display text-[#F5F5F5]'; ?> overflow-x-hidden">
    <!-- YouTube Music Player (Hidden) -->
    <div class="youtube-hidden">
        <iframe 
            width="1" 
            height="1" 
            src="https://www.youtube.com/embed/loGBdncnR1M?enablejsapi=1&controls=0&showinfo=0&rel=0&autoplay=0&loop=1&playlist=loGBdncnR1M" 
            frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen
            id="youtubeIframe">
        </iframe>
    </div>

    <!-- Music Control Button -->
    <div class="music-player" id="musicToggle" title="Toggle Music">
        <span class="material-symbols-outlined text-white" id="musicIcon">play_arrow</span>
    </div>

    <?php if ($page == 'welcome'): ?>
    <!-- WELCOME PAGE CONTENT -->
    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-hidden bg-pattern">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-primary rounded-full opacity-30 float" style="animation-delay: 0s;"></div>
            <div class="absolute top-1/3 right-1/3 w-3 h-3 bg-primary rounded-full opacity-20 float" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-1/4 left-1/3 w-4 h-4 bg-primary rounded-full opacity-25 float" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-1/3 right-1/4 w-2 h-2 bg-primary rounded-full opacity-30 float" style="animation-delay: 3s;"></div>
        </div>
        
        <!-- Background Spiderweb -->
        <div class="absolute inset-0 z-0 opacity-20">
            <img class="h-full w-full object-cover" data-alt="An intricate, glowing spiderweb against a dark background, creating a mysterious digital noir aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAF-mXDnNiwlD19aXcn35ND9nT__Gc4tE_gNLqFQPw9Q7caS3odcI3iEi1HVR-sWDftbvN6E8PXk05cVDaBAr_2WDbqTCm8xK4O41TQm8zuIUIpi-i-RpveGCNkjKdjESTERKTMm8i_QAD3fz3ja3r3Ak9HJ3pFFP2YvqocbBh5OmXGzW7L2yMgwEB_Pm8MWl07n74MkLDKJSATUAZQdjSs4188R1jTlyjr3xdDoykiExO1b7rezNs84iJv-8llOlYPe_5lYS434V2M"/>
        </div>
        
        <div class="relative z-10 flex h-full grow flex-col">
            <div class="flex flex-1 items-center justify-center px-4 py-5 sm:px-6 md:px-8">
                <div class="flex w-full max-w-2xl flex-col items-center">
                    <div class="w-full rounded-xl border border-white/10 bg-black/30 p-8 text-center backdrop-blur-md md:p-12 fade-in">
                        <div class="flex flex-col items-center gap-6">
                            <!-- Animated Logo -->
                            <div class="flex h-20 w-20 items-center justify-center rounded-full border border-white/10 bg-background-dark pulse-glow float">
                                <span class="material-symbols-outlined text-4xl text-primary">
                                    hub
                                </span>
                            </div>
                            
                            <div class="flex flex-col gap-4 slide-in">
                                <h1 class="text-4xl font-bold leading-tight tracking-tight text-white md:text-5xl">
                                    <span class="text-primary">SELAMAT DATANG</span>
                                </h1>
                                <h2 class="text-base font-normal text-white/70 md:text-lg">
                                    Selamat datang di Portofolio Izzudin Ali - Owner Brand Crackxuit Brand
                                </h2>
                            </div>
                            
                            <div class="flex w-full flex-col gap-4 sm:flex-row sm:justify-center slide-in" style="animation-delay: 0.2s;">
                                <a href="?page=portfolio" class="flex h-12 min-w-[84px] max-w-[480px] flex-1 cursor-pointer items-center justify-center overflow-hidden rounded-lg bg-primary px-5 text-base font-bold leading-normal tracking-[0.015em] text-white transition-all hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 focus:ring-offset-background-dark transform hover:-translate-y-1 hover:shadow-lg">
                                    <span class="truncate">Explore Portofolio</span>
                                </a>
                            </div>
                            
                            <!-- Quick Info Cards -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 w-full mt-4 slide-in" style="animation-delay: 0.4s;">
                                <div class="bg-black/20 rounded-lg p-4 border border-white/5">
                                    <span class="material-symbols-outlined text-primary text-xl mb-2">desain</span>
                                </div>
                                <div class="bg-black/20 rounded-lg p-4 border border-white/5">
                                    <span class="material-symbols-outlined text-primary text-xl mb-2">artikel</span>
                                </div>
                                <div class="bg-black/20 rounded-lg p-4 border border-white/5">
                                    <span class="material-symbols-outlined text-primary text-xl mb-2">sosmed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer Note -->
            <div class="pb-6 text-center text-white/40 text-sm fade-in">
                <p>Click "Explore Portfolio" to continue to Izzudin Ali's full portfolio</p>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- PORTFOLIO PAGE CONTENT -->
    <!-- Sound Toggle Button -->
    <button id="soundToggle" class="sound-toggle" title="Toggle Sound Effects">
        <span class="material-symbols-outlined text-white">volume_up</span>
    </button>

    <!-- Profile Photo Modal -->
    <div id="profileModal" class="modal">
        <span class="close">&times;</span>
        <div class="profile-modal-content modal-content">
            <img class="profile-image" id="modalImage" src="/uploads/profile/ali.jpg" alt="Portrait of Izzudin Ali">
        </div>
    </div>

    <!-- Project Modals -->
    <div id="tshirtModal" class="modal">
        <span class="close">&times;</span>
        <div class="project-modal-content modal-content">
            <img class="project-image" src="/uploads/projek/baju.jpg" alt="T-SHIRT CRACKXUIT CREW">
            <div class="project-details">
                <div>
                    <h3 class="project-title">T-SHIRT CRACKXUIT CREW</h3>
                    <p class="project-description">
                        Crackxuit merilis sebuah artikel T-shirt khusus untuk crew only, T-shirt ini menggunakan bahan cotton 20s yang sangat nyaman dan tidak terlalu tebal akan tetapi tidak tipis juga.
                    </p>
                    <!-- HARGA T-SHIRT -->
                    <p class="text-accent text-xl font-bold mt-4">Rp.150.000</p>
                </div>
                <div class="project-actions">
                    <a href="#" target="_blank" 
                       class="flex items-center justify-center overflow-hidden rounded-xl h-12 px-6 bg-gradient-to-r from-primary to-primary-light text-white text-sm font-bold shadow-glow hover:shadow-glow-hover transition-all duration-300">
                        <span>View Project</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="crewneckModal" class="modal">
        <span class="close">&times;</span>
        <div class="project-modal-content modal-content">
            <img class="project-image" src="/uploads/projek/crewneck.jpg" alt="CREWNECK FULL PRINT">
            <div class="project-details">
                <div>
                    <h3 class="project-title">CREWNECK FULL PRINT</h3>
                    <p class="project-description">
                        Crewneck menggunakan bahan 330gsm dengan desain full print super elegan dan sangat nyaman ketika dipakai ketika cuaca dingin.
                    </p>
                    <!-- HARGA CREWNECK -->
                    <p class="text-accent text-xl font-bold mt-4">Rp.350.000</p>
                </div>
                <div class="project-actions">
                    <a href="#" target="_blank" 
                       class="flex items-center justify-center overflow-hidden rounded-xl h-12 px-6 bg-gradient-to-r from-primary to-primary-light text-white text-sm font-bold shadow-glow hover:shadow-glow-hover transition-all duration-300">
                        <span>View Project</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Rocket Animations -->
    <div class="rocket-container rocket-left">
        <div class="rocket">
            <div class="rocket-body">
                <div class="rocket-fin left"></div>
                <div class="rocket-fin right"></div>
                <div class="rocket-window"></div>
                <div class="rocket-flame"></div>
                <div class="flame-spark spark-1"></div>
                <div class="flame-spark spark-2"></div>
                <div class="flame-spark spark-3"></div>
            </div>
            <div class="smoke-trail">
                <div class="smoke-particle" style="left: 10px; width: 12px; height: 12px; animation-delay: 0s;"></div>
                <div class="smoke-particle" style="left: 20px; width: 8px; height: 8px; animation-delay: 0.5s;"></div>
                <div class="smoke-particle" style="left: 30px; width: 15px; height: 15px; animation-delay: 1s;"></div>
                <div class="smoke-particle" style="left: 5px; width: 10px; height: 10px; animation-delay: 1.5s;"></div>
                <div class="smoke-particle" style="left: 25px; width: 6px; height: 6px; animation-delay: 2s;"></div>
            </div>
        </div>
    </div>

    <div class="rocket-container rocket-right">
        <div class="rocket">
            <div class="rocket-body">
                <div class="rocket-fin left"></div>
                <div class="rocket-fin right"></div>
                <div class="rocket-window"></div>
                <div class="rocket-flame"></div>
                <div class="flame-spark spark-1"></div>
                <div class="flame-spark spark-2"></div>
                <div class="flame-spark spark-3"></div>
            </div>
            <div class="smoke-trail">
                <div class="smoke-particle" style="left: 10px; width: 12px; height: 12px; animation-delay: 0s;"></div>
                <div class="smoke-particle" style="left: 20px; width: 8px; height: 8px; animation-delay: 0.5s;"></div>
                <div class="smoke-particle" style="left: 30px; width: 15px; height: 15px; animation-delay: 1s;"></div>
                <div class="smoke-particle" style="left: 5px; width: 10px; height: 10px; animation-delay: 1.5s;"></div>
                <div class="smoke-particle" style="left: 25px; width: 6px; height: 6px; animation-delay: 2s;"></div>
            </div>
        </div>
    </div>

    <!-- 3D Grey Visual Effects -->
    <div class="particle-3d particle-1">
        <div class="cube-3d"></div>
    </div>
    <div class="particle-3d particle-2">
        <div class="sphere-3d"></div>
    </div>
    <div class="particle-3d particle-3">
        <div class="pyramid-3d"></div>
    </div>
    <div class="particle-3d particle-4">
        <div class="diamond-3d"></div>
    </div>
    <div class="particle-3d particle-5">
        <div class="cylinder-3d"></div>
    </div>
    <div class="particle-3d particle-6">
        <div class="torus-3d"></div>
    </div>
    <div class="particle-3d particle-7">
        <div class="cube-3d"></div>
    </div>
    <div class="particle-3d particle-8">
        <div class="sphere-3d"></div>
    </div>

    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden floating-shapes">
        <div class="layout-container flex h-full grow flex-col">
            <div class="px-4 md:px-10 lg:px-20 xl:px-40 flex flex-1 justify-center py-5">
                <div class="layout-content-container flex flex-col w-full max-w-[1200px] flex-1">
                    <!-- TopNavBar -->
                    <header class="sticky top-5 z-50 flex items-center justify-between whitespace-nowrap border border-[#334155] bg-background-dark/90 backdrop-blur-lg rounded-xl px-6 py-4 shadow-lg">
                        <a class="flex items-center gap-3 text-white group" href="?page=welcome">
                            <div class="size-6 bg-gradient-to-r from-primary to-accent rounded-lg flex items-center justify-center transform group-hover:scale-110 transition-transform">
                            </div>
                            <h2 class="text-white text-xl font-bold leading-tight tracking-tight">Izzudin Ali</h2>
                        </a>
                        <div class="hidden md:flex flex-1 justify-end gap-8">
                            <div class="flex items-center gap-8">
                                <a class="text-[#CBD5E1] hover:text-primary transition-all duration-300 text-sm font-medium hover:font-semibold" href="#projects">Projects</a>
                                <a class="text-[#CBD5E1] hover:text-primary transition-all duration-300 text-sm font-medium hover:font-semibold" href="#skills">Available</a>
                                <a class="text-[#CBD5E1] hover:text-primary transition-all duration-300 text-sm font-medium hover:font-semibold" href="#education">Education</a>
                            </div>
                            <a class="flex min-w-[100px] cursor-pointer items-center justify-center overflow-hidden rounded-xl h-11 px-5 bg-gradient-to-r from-primary to-primary-light text-white text-sm font-bold shadow-glow hover:shadow-glow-hover transition-all duration-300" href="#">
                                <span class="truncate">Resume</span>
                            </a>
                        </div>
                    </header>

                    <main class="flex flex-col gap-16 md:gap-20 lg:gap-24 mt-8">
                        <!-- HeroSection -->
                        <section class="mt-8 md:mt-16" id="home">
                            <div class="@container">
                                <div class="flex flex-col-reverse gap-12 px-4 py-12 @[864px]:flex-row @[864px]:items-center">
                                    <div class="flex flex-col gap-8 text-center @[864px]:text-left @[864px]:justify-center">
                                        <div class="flex flex-col gap-4">
                                            <h1 class="text-white text-5xl font-black leading-tight tracking-tight @[480px]:text-6xl">
                                                Hello, I'm <span class="hero-gradient">Izzudin Ali</span>
                                            </h1>
                                            <h2 class="text-[#94A3B8] text-lg font-normal leading-relaxed max-w-2xl @[480px]:text-xl">
                                                Saya adalah Owner dari brand Crackxuit, Saya mengembangkan dan memproduksi outfit untuk gaya anak muda jaman sekarang, saya juga mengembangkan identitas visual brand agar tetap relevan dan memiliki karakter kuat untuk bersaing di pasar fashion lokal. Saya memimpin seluruh proses kreatif mulai dari riset trend, desain produk, produksi, hingga strategi pemasaran digital.
                                            </h2>
                                            <!-- Email Section -->
                                            <div class="flex items-center justify-center @[864px]:justify-start gap-2 mt-2">
                                                <span class="material-symbols-outlined text-primary text-lg">mail</span>
                                                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=izzudinali90@gmail.com&su=Contact%20from%20Portfolio&body=Hello%20Izzudin,%20I%20would%20like%20to%20get%20in%20touch%20with%20you." 
                                                   target="_blank" 
                                                   class="text-[#94A3B8] hover:text-primary transition-colors duration-300 text-sm font-medium">
                                                    izzudinali90@gmail.com
                                                </a>
                                            </div>
                                        </div>
                                        <div class="flex-wrap gap-4 flex justify-center @[864px]:justify-start">
                                            <a class="flex min-w-[140px] cursor-pointer items-center justify-center overflow-hidden rounded-xl h-14 px-6 bg-gradient-to-r from-primary to-primary-light text-white text-base font-bold shadow-glow hover:shadow-glow-hover transition-all duration-300 transform hover:-translate-y-1" href="#projects">
                                                <span class="truncate">View My Project</span>
                                            </a>
                                        </div>
                                    </div>
                                    <!-- Profile Photo - Made Clickable -->
                                    <div class="w-full mx-auto max-w-[320px] bg-center bg-no-repeat aspect-square bg-cover rounded-2xl border-4 border-[#334155] shadow-2xl @[864px]:min-w-[320px] @[864px]:w-[320px] overflow-hidden card-hover cursor-pointer" 
                                         data-alt="A portrait of Izzudin Ali, a designer and developer." 
                                         style='background-image: url("/uploads/profile/ali.jpg");'
                                         onclick="openModal('profileModal')">
                                        <div class="w-full h-full bg-gradient-to-t from-background-dark/50 to-transparent"></div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="section-divider"></div>

                        <!-- Projects Section -->
                        <section id="projects">
                            <h2 class="text-white text-3xl font-bold text-center mb-4">My <span class="hero-gradient">Projects</span></h2>
                            <p class="text-[#94A3B8] text-center max-w-2xl mx-auto mb-12 px-4">Berikut adalah beberapa produk crackxuit yang sudah saya buat</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-4 max-w-4xl mx-auto">
                                <!-- Project T-Shirt -->
                                <div class="flex flex-col bg-card-dark rounded-2xl border border-[#334155] card-hover group overflow-hidden">
                                    <!-- Portrait Image Container - Made Clickable -->
                                    <div class="portrait-container w-full overflow-hidden cursor-pointer" 
                                         onclick="openModal('tshirtModal')">
                                        <div class="w-full h-full bg-center bg-no-repeat bg-cover relative"
                                             style="background-image: url('/uploads/projek/baju.jpg'); background-color: #374151;">
                                             
                                            <div class="absolute inset-0 bg-gradient-to-t from-background-dark/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-start p-6">
                                                <div class="text-white">
                                                    <span class="text-sm font-medium block mb-2">Click to View Details</span>
                                                    <div class="flex items-center gap-2 text-primary">
                                                        <span class="text-sm font-semibold">Explore More</span>
                                                        <span class="material-symbols-outlined text-base transform group-hover:translate-x-1 transition-transform">arrow_forward</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Content -->
                                    <div class="p-6 flex flex-col flex-1">
                                        <h3 class="text-white text-xl font-bold leading-normal group-hover:text-primary transition-colors mb-3">
                                            T-SHIRT CRACKXUIT CREW
                                        </h3>
                                        <p class="text-[#94A3B8] text-sm font-normal leading-relaxed flex-1 mb-4">
                                            Crackxuit merilis sebuah artikel T-shirt khusus untuk crew only, T-shirt ini menggunakan bahan cotton 20s yang sangat nyaman dan tidak terlalu tebal akan tetapi tidak tipis juga.
                                        </p>
                                        <!-- HARGA T-SHIRT -->
                                        <p class="text-accent text-lg font-bold mt-2">Rp.150.000</p>
                                        <div class="flex items-center justify-between pt-4 border-t border-[#334155]">
                                            <a href="#" target="_blank" 
                                               class="text-primary text-sm font-medium inline-flex items-center gap-2 group-hover:gap-3 transition-all hover:text-primary-light">
                                                View Project
                                                <span class="material-symbols-outlined text-base transform group-hover:translate-x-0.5 transition-transform">arrow_outward</span>
                                            </a>
                                            <div class="flex items-center gap-2 text-[#94A3B8] text-xs cursor-pointer" onclick="openModal('tshirtModal')">
                                                <span class="material-symbols-outlined text-sm">visibility</span>
                                                <span>View Details</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Project Crewneck -->
                                <div class="flex flex-col bg-card-dark rounded-2xl border border-[#334155] card-hover group overflow-hidden">
                                    <!-- Portrait Image Container - Made Clickable -->
                                    <div class="portrait-container w-full overflow-hidden cursor-pointer" 
                                         onclick="openModal('crewneckModal')">
                                        <div class="w-full h-full bg-center bg-no-repeat bg-cover relative"
                                             style="background-image: url('/uploads/projek/crewneck.jpg'); background-color: #374151;">
                                             
                                            <div class="absolute inset-0 bg-gradient-to-t from-background-dark/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-start p-6">
                                                <div class="text-white">
                                                    <span class="text-sm font-medium block mb-2">Click to View Details</span>
                                                    <div class="flex items-center gap-2 text-primary">
                                                        <span class="text-sm font-semibold">Explore More</span>
                                                        <span class="material-symbols-outlined text-base transform group-hover:translate-x-1 transition-transform">arrow_forward</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Content -->
                                    <div class="p-6 flex flex-col flex-1">
                                        <h3 class="text-white text-xl font-bold leading-normal group-hover:text-primary transition-colors mb-3">
                                            CREWNECK FULL PRINT
                                        </h3>
                                        <p class="text-[#94A3B8] text-sm font-normal leading-relaxed flex-1 mb-4">
                                            Crewneck menggunakan bahan 330gsm dengan desain full print super elegan dan sangat nyaman ketika dipakai ketika cuaca dingin.
                                        </p>
                                        <!-- HARGA CREWNECK -->
                                        <p class="text-accent text-lg font-bold mt-2">Rp.350.000</p>
                                        <div class="flex items-center justify-between pt-4 border-t border-[#334155]">
                                            <a href="#" target="_blank" 
                                               class="text-primary text-sm font-medium inline-flex items-center gap-2 group-hover:gap-3 transition-all hover:text-primary-light">
                                                View Project
                                                <span class="material-symbols-outlined text-base transform group-hover:translate-x-0.5 transition-transform">arrow_outward</span>
                                            </a>
                                            <div class="flex items-center gap-2 text-[#94A3B8] text-xs cursor-pointer" onclick="openModal('crewneckModal')">
                                                <span class="material-symbols-outlined text-sm">visibility</span>
                                                <span>View Details</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="section-divider"></div>

                        <!-- Skills Section -->
                        <section id="skills">
                            <h2 class="text-white text-3x2 font-bold text-center mb-4"><span class="hero-gradient">CRACKXUIT</span></h2>
                            <p class="text-[#94A3B8] text-center max-w-2xl mx-auto mb-12 px-4">Berbagai macam yang sudah ada di brand crackxuit:</p>
                            <div class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                                <div class="bg-card-dark rounded-2xl p-6 border border-[#334155] card-hover">
                                    <h3 class="text-white text-xl font-bold mb-6 flex items-center gap-2">
                                        Desain
                                    </h3>
                                    <ul class="space-y-4 text-[#94A3B8]">
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Hardcore</span>
                                        </li>
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Grafitty</span>
                                        </li>
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Horror</span>
                                        </li>
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Puff 3D</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="bg-card-dark rounded-2xl p-6 border border-[#334155] card-hover">
                                    <h3 class="text-white text-xl font-bold mb-6 flex items-center gap-2">
                                        Artikel
                                    </h3>
                                    <ul class="space-y-4 text-[#94A3B8]">
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">T-shirt</span>
                                        </li>
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Hoodie</span>
                                        </li>
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Baggy Jeans</span>
                                        </li>
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Crewneck</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="bg-card-dark rounded-2xl p-6 border border-[#334155] card-hover">
                                    <h3 class="text-white text-xl font-bold mb-6 flex items-center gap-2">
                                        Marketplace/Sosial Media
                                    </h3>
                                    <ul class="space-y-4 text-[#94A3B8]">
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Instagram</span>
                                        </li>
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Facebook</span>
                                        </li>
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Shopee</span>
                                        </li>
                                        <li class="flex items-center gap-3 group">
                                            <span class="material-symbols-outlined skill-icon text-xl transition-transform group-hover:scale-110">chevron_right</span>
                                            <span class="group-hover:text-white transition-colors">Tokopedia</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </section>

                        <div class="section-divider"></div>

                        <!-- Education Section -->
                        <section id="education" class="p-4 max-w-4xl mx-auto">
                            <h2 class="text-white text-3xl font-bold text-center mb-4">Pendidikan</h2>
                            <div class="bg-card-dark rounded-2xl p-6 border border-[#334155]">
                                <div class="mb-6 pb-6 border-b border-[#334155] last:border-0 last:mb-0 last:pb-0">
                                    <p class="font-semibold text-lg text-white">SMAN 1 CISAAT (2020 - 2023)</p>
                                    <p class="text-[#94A3B8] mt-1">IPS</p>
                                </div>
                                <div class="mb-6 pb-6 border-b border-[#334155] last:border-0 last:mb-0 last:pb-0">
                                    <p class="font-semibold text-lg text-white">UNIVERSITAS MUHAMMADIYAH SUKABUMI (2023 - 2027)</p>
                                    <p class="text-[#94A3B8] mt-1">Teknik Informatika</p>
                                </div>
                            </div>
                        </section>

                        <div class="section-divider"></div>

                        <!-- Experience Section -->
                        <section id="experience" class="p-4 max-w-4xl mx-auto">
                            <h2 class="text-white text-3xl font-bold text-center mb-4">Pengalaman</h2>
                            <div class="space-y-6">
                                <div class="bg-card-dark rounded-2xl p-6 border border-[#334155] card-hover">
                                    <p class="font-semibold text-lg text-white">Mengikuti event pasar fashion lokal - Event U.S.S</p>
                                    <p class="text-primary text-sm font-medium mt-1">2022 - 2023</p>
                                    <p class="text-[#94A3B8] mt-3">Mendisplay seluruh produk crackxuit di event fashion yang diselenggarakan oleh U.S.S di jakarta</p>
                                </div>
                                <div class="bg-card-dark rounded-2xl p-6 border border-[#334155] card-hover">
                                    <p class="font-semibold text-lg text-white">Kerja sama dengan brand lokal yang mendunia - Snsb</p>
                                    <p class="text-primary text-sm font-medium mt-1">2023 - 2025</p>
                                    <p class="text-[#94A3B8] mt-3">Melakukan collaboration dengan brand snsb yang sudah mendunia.</p>
                                </div>
                            </div>
                        </section>

                        <div class="section-divider"></div>

                        <!-- Skills List Section -->
                        <section id="skills-list" class="p-4 max-w-4xl mx-auto">
                            <h2 class="text-white text-3xl font-bold text-center mb-4">Keahlian</h2>
                            <div class="bg-card-dark rounded-2xl p-6 border border-[#334155]">
                                <div class="flex flex-wrap gap-3">
                                    <span class="px-4 py-2 bg-gradient-to-r from-primary/20 to-accent/20 text-primary rounded-full text-sm font-medium border border-primary/30">
                                        DESAINER <span class="text-accent">(Expert)</span>
                                    </span>
                                    <span class="px-4 py-2 bg-gradient-to-r from-primary/20 to-accent/20 text-primary rounded-full text-sm font-medium border border-primary/30">
                                        PEMASARAN <span class="text-accent">(Expert)</span>
                                    </span>
                                    <span class="px-4 py-2 bg-gradient-to-r from-primary/20 to-accent/20 text-primary rounded-full text-sm font-medium border border-primary/30">
                                        PHOTOSHOOT <span class="text-accent">(Expert)</span>
                                    </span>
                                    <span class="px-4 py-2 bg-gradient-to-r from-primary/20 to-accent/20 text-primary rounded-full text-sm font-medium border border-primary/30">
                                        EDITOR <span class="text-accent">(Expert)</span>
                                    </span>
                                </div>
                            </div>
                        </section>

                        <div class="section-divider"></div>

                    </main>

                    <!-- Footer -->
                    <footer class="border-t border-[#334155] mt-16 py-8 px-4">
                        <div class="flex flex-col md:flex-row items-center justify-between gap-6 max-w-6xl mx-auto">
                            <p class="text-sm text-[#94A3B8]">© 2024 Izzudin Ali. All rights reserved.</p>
                            <div class="flex items-center gap-5">
                                <!-- Instagram Icon -->
                                <a href="https://www.instagram.com/zzdnali.e/" target="_blank" class="social-icon instagram-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                </a>
                                
                                <!-- WhatsApp Icon -->
                                <a href="https://wa.me/6283811185668" target="_blank" class="social-icon whatsapp-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893                                         0 6.548 11.893 11.893 11.893 6.548 0 11.893-5.335 11.893-11.893 0-3.176-1.24-6.16-3.495-8.404-2.245-2.244-5.22-3.484-8.399-3.484"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </footer>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sound effect functionality
        let soundEnabled = true;
        const soundToggle = document.getElementById('soundToggle');
        const soundIcon = soundToggle.querySelector('span');

        // iPhone typing sound effect using Web Audio API
        function playTypingSound() {
            if (!soundEnabled) return;
            
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            // iPhone-like typing sound
            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
            oscillator.frequency.exponentialRampToValueAtTime(600, audioContext.currentTime + 0.1);
            
            gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.1);
        }

        // Toggle sound on/off
        soundToggle.addEventListener('click', function() {
            soundEnabled = !soundEnabled;
            if (soundEnabled) {
                soundIcon.textContent = 'volume_up';
                soundToggle.classList.remove('muted');
                // Play a confirmation sound when enabling
                playTypingSound();
            } else {
                soundIcon.textContent = 'volume_off';
                soundToggle.classList.add('muted');
            }
        });

        // Add click sound to interactive elements
        document.addEventListener('click', function(event) {
            const target = event.target;
            
            // Play sound for specific interactive elements
            if (target.tagName === 'A' || 
                target.tagName === 'BUTTON' ||
                target.classList.contains('card-hover') ||
                target.closest('.card-hover') ||
                target.classList.contains('cursor-pointer')) {
                playTypingSound();
            }
        });

        // Add keyboard sound for typing
        document.addEventListener('keydown', function(event) {
            // Play sound for alphanumeric keys, space, enter, etc.
            if (event.key.length === 1 || 
                event.key === 'Enter' || 
                event.key === 'Space' || 
                event.key === 'Tab' ||
                event.key === 'Backspace' ||
                event.key === 'Delete') {
                playTypingSound();
            }
        });

        // Modal functionality
        function openModal(modalId) {
            document.getElementById(modalId).style.display = "block";
            playTypingSound();
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = "none";
            playTypingSound();
        }

        // Close all modals when clicking on X
        document.querySelectorAll('.close').forEach(closeBtn => {
            closeBtn.addEventListener('click', function() {
                const modal = this.closest('.modal');
                modal.style.display = "none";
                playTypingSound();
            });
        });

        // Close modal when clicking outside the content
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(event) {
                if (event.target === this) {
                    this.style.display = "none";
                    playTypingSound();
                }
            });
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.style.display = "none";
                });
                playTypingSound();
            }
        });
    </script>
    <?php endif; ?>

    <!-- YouTube Music Player Script -->
    <script>
        // YouTube Music Player Functionality
        const musicToggle = document.getElementById('musicToggle');
        const musicIcon = document.getElementById('musicIcon');
        const youtubeIframe = document.getElementById('youtubeIframe');
        
        let isMusicPlaying = false;
        let youtubePlayer = null;
        
        // Initialize YouTube Player
        function onYouTubeIframeAPIReady() {
            youtubePlayer = new YT.Player('youtubeIframe', {
                events: {
                    'onReady': onPlayerReady,
                    'onStateChange': onPlayerStateChange
                }
            });
        }
        
        function onPlayerReady(event) {
            // Player is ready
            console.log("YouTube Player Ready");
        }
        
        function onPlayerStateChange(event) {
            // Track player state changes if needed
        }
        
        // Toggle music player
        musicToggle.addEventListener('click', function() {
            if (!isMusicPlaying) {
                // Start music
                musicToggle.classList.add('playing');
                musicIcon.textContent = 'pause';
                isMusicPlaying = true;
                
                // Change iframe src to start playing
                youtubeIframe.src = "https://www.youtube.com/embed/loGBdncnR1M?autoplay=1&enablejsapi=1&controls=0&showinfo=0&rel=0&loop=1&playlist=loGBdncnR1M";
            } else {
                // Pause music
                musicToggle.classList.remove('playing');
                musicIcon.textContent = 'play_arrow';
                isMusicPlaying = false;
                
                // Stop the video by changing src (this will stop playback)
                youtubeIframe.src = "https://www.youtube.com/embed/loGBdncnR1M?enablejsapi=1&controls=0&showinfo=0&rel=0";
            }
        });
        
        // Auto-start music on page load (optional)
        // Uncomment the line below if you want music to start automatically
        // setTimeout(() => musicToggle.click(), 1000);
    </script>
    
    <!-- Load YouTube IFrame API -->
    <script src="https://www.youtube.com/iframe_api"></script>
</body>
</html>