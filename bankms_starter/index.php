<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
session_start();
if (isset($_SESSION['user'])) {
  header("Location: dashboard.php");
  exit;
}
$err = $_GET['err'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlobalTrust Bank - Secure Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: #000;
        color: #fff;
        min-height: 100vh;
        overflow: hidden;
        position: relative;
    }

    /* Advanced Background with multiple layers */
    .background-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -3;
        background:
            radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.08) 0%, transparent 50%),
            radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.15) 0%, transparent 50%),
            linear-gradient(rgba(0, 0, 0, 0.92), rgba(0, 10, 30, 0.95)),
            url('https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2073&q=80') center/cover no-repeat;
    }

    /* Animated grid background */
    .grid-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -2;
        background-image:
            linear-gradient(rgba(0, 234, 255, 0.1) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 234, 255, 0.1) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: gridMove 20s linear infinite;
        opacity: 0.3;
    }

    @keyframes gridMove {
        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(50px, 50px);
        }
    }

    /* Advanced floating elements */
    .floating-elements {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
    }

    .floating-element {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(0, 234, 255, 0.15), transparent 70%);
        animation: floatAdvanced 20s infinite linear;
        filter: blur(1px);
    }

    .floating-element:nth-child(1) {
        width: 120px;
        height: 120px;
        top: 10%;
        left: 20%;
        animation-delay: 0s;
        background: radial-gradient(circle, rgba(0, 234, 255, 0.2), transparent 70%);
    }

    .floating-element:nth-child(2) {
        width: 80px;
        height: 80px;
        top: 60%;
        left: 80%;
        animation-delay: -5s;
        background: radial-gradient(circle, rgba(120, 119, 198, 0.15), transparent 70%);
    }

    .floating-element:nth-child(3) {
        width: 150px;
        height: 150px;
        top: 80%;
        left: 10%;
        animation-delay: -10s;
        background: radial-gradient(circle, rgba(255, 119, 198, 0.1), transparent 70%);
    }

    .floating-element:nth-child(4) {
        width: 100px;
        height: 100px;
        top: 30%;
        left: 85%;
        animation-delay: -2s;
        background: radial-gradient(circle, rgba(120, 219, 255, 0.2), transparent 70%);
    }

    .floating-element:nth-child(5) {
        width: 60px;
        height: 60px;
        top: 70%;
        left: 50%;
        animation-delay: -7s;
    }

    @keyframes floatAdvanced {

        0%,
        100% {
            transform: translateY(0) translateX(0) rotate(0deg) scale(1);
            opacity: 0.7;
        }

        25% {
            transform: translateY(-50px) translateX(30px) rotate(90deg) scale(1.1);
            opacity: 0.4;
        }

        50% {
            transform: translateY(-100px) translateX(-20px) rotate(180deg) scale(1.2);
            opacity: 0.7;
        }

        75% {
            transform: translateY(-50px) translateX(-30px) rotate(270deg) scale(1.1);
            opacity: 0.4;
        }
    }

    /* Main Container */
    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
        position: relative;
        z-index: 10;
    }

    /* Enhanced Glass Form */
    .glass-form {
        background: rgba(0, 20, 40, 0.3);
        backdrop-filter: blur(25px);
        border-radius: 25px;
        padding: 50px 40px;
        box-shadow:
            0 8px 32px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.1),
            inset 0 -1px 0 rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(0, 234, 255, 0.2);
        width: 100%;
        max-width: 450px;
        position: relative;
        overflow: hidden;
        z-index: 1;
        transform: translateY(50px);
        opacity: 0;
        animation: formEntrance 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards 0.5s;
    }

    @keyframes formEntrance {
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .glass-form::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(0, 234, 255, 0.1), transparent);
        transition: left 0.8s ease;
        z-index: -1;
    }

    .glass-form:hover::before {
        left: 100%;
    }

    .glass-form::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0, 234, 255, 0.1) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.6s ease;
        z-index: -1;
    }

    .glass-form:hover {
        transform: translateY(-10px);
        box-shadow:
            0 25px 50px rgba(0, 234, 255, 0.3),
            0 0 80px rgba(0, 234, 255, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(0, 234, 255, 0.5);
    }

    .glass-form:hover::after {
        opacity: 1;
    }

    /* Logo and Title */
    .logo {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .logo i {
        font-size: 36px;
        color: #00eaff;
        text-shadow: 0 0 20px #00eaff, 0 0 40px #0088cc;
        animation: logoPulse 4s ease-in-out infinite;
    }

    @keyframes logoPulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    .logo h1 {
        font-size: 28px;
        font-weight: 700;
        background: linear-gradient(135deg, #00eaff, #a8faff, #0088cc);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 0 15px rgba(0, 234, 255, 0.5);
        animation: textShine 3s ease-in-out infinite alternate;
    }

    @keyframes textShine {
        0% {
            filter: brightness(1);
        }

        100% {
            filter: brightness(1.3);
        }
    }

    .glass-form h2 {
        font-size: 32px;
        margin-bottom: 30px;
        text-align: center;
        background: linear-gradient(135deg, #00eaff, #a8faff, #0088cc);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 0 15px rgba(0, 234, 255, 0.5);
        position: relative;
    }

    .glass-form h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 25%;
        width: 50%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #00eaff, transparent);
        box-shadow: 0 0 10px #00eaff;
        animation: linePulse 2s ease-in-out infinite;
    }

    @keyframes linePulse {

        0%,
        100% {
            opacity: 0.7;
        }

        50% {
            opacity: 1;
        }
    }

    /* Error Message */
    .danger {
        background: rgba(255, 107, 107, 0.2);
        color: #ff6b6b;
        padding: 12px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        text-align: center;
        border: 1px solid rgba(255, 107, 107, 0.3);
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-5px);
        }

        75% {
            transform: translateX(5px);
        }
    }

    /* Input Groups */
    .input-group {
        margin-bottom: 25px;
        position: relative;
        opacity: 0;
        transform: translateX(-30px);
        animation: slideInRight 0.6s forwards;
    }

    .input-group:nth-child(1) {
        animation-delay: 0.8s;
    }

    .input-group:nth-child(2) {
        animation-delay: 1s;
    }

    @keyframes slideInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .input-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.9);
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-group input {
        width: 100%;
        padding: 15px 20px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: #fff;
        font-size: 16px;
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .input-group input:focus {
        outline: none;
        border-color: #00eaff;
        box-shadow: 0 0 0 2px rgba(0, 234, 255, 0.2);
        background: rgba(255, 255, 255, 0.08);
    }

    .input-group input::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    /* Enhanced Submit Button */
    .btn {
        width: 100%;
        padding: 18px;
        background: linear-gradient(135deg, #00eaff, #0088cc);
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        text-shadow: 0 0 8px #00eaff;
        box-shadow:
            0 5px 15px rgba(0, 234, 255, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        position: relative;
        overflow: hidden;
        z-index: 1;
        opacity: 0;
        transform: translateY(20px);
        animation: btnEntrance 0.6s forwards 1.2s;
    }

    @keyframes btnEntrance {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.6s ease;
        z-index: -1;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow:
            0 10px 25px rgba(0, 234, 255, 0.6),
            0 0 40px rgba(0, 234, 255, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }

    .btn:hover::before {
        left: 100%;
    }

    /* Alternatives Section */
    .alternatives {
        margin-top: 30px;
        text-align: center;
        opacity: 0;
        animation: fadeIn 0.6s forwards 1.4s;
    }

    @keyframes fadeIn {
        to {
            opacity: 1;
        }
    }

    .alternatives span {
        display: block;
        margin-bottom: 15px;
        color: rgba(255, 255, 255, 0.7);
        font-size: 14px;
    }

    .social-login {
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    .social-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .social-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transition: left 0.5s ease;
    }

    .social-btn:hover {
        transform: translateY(-3px);
        background: rgba(255, 255, 255, 0.1);
    }

    .social-btn:hover::before {
        left: 100%;
    }

    .social-btn i {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.7);
        transition: all 0.3s ease;
    }

    .social-btn:hover i {
        color: #00eaff;
        text-shadow: 0 0 10px #00eaff;
    }

    /* Back Button */
    .back-btn {
        position: fixed;
        top: 30px;
        left: 30px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 20px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        transition: all 0.3s ease;
        z-index: 100;
        opacity: 0;
        animation: fadeIn 0.6s forwards 0.8s;
    }

    .back-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateX(-5px);
        color: #00eaff;
    }

    /* Ripple Effect */
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple 0.6s linear;
        pointer-events: none;
    }

    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    /* Footer */
    .footer {
        position: fixed;
        bottom: 20px;
        left: 0;
        width: 100%;
        text-align: center;
        color: rgba(255, 255, 255, 0.5);
        font-size: 12px;
        z-index: 10;
        opacity: 0;
        animation: fadeIn 0.6s forwards 1.6s;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            padding: 15px;
        }

        .glass-form {
            padding: 40px 30px;
        }

        .back-btn {
            top: 20px;
            left: 20px;
        }

        .logo h1 {
            font-size: 24px;
        }

        .glass-form h2 {
            font-size: 28px;
        }
    }

    @media (max-width: 480px) {
        .glass-form {
            padding: 30px 20px;
        }

        .social-login {
            gap: 10px;
        }

        .social-btn {
            width: 45px;
            height: 45px;
        }
    }
    </style>
</head>

<body>
    <!-- Advanced Background Elements -->
    <div class="background-container"></div>
    <div class="grid-background"></div>

    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>


    <!-- Main Container -->
    <div class="container">
        <div class="glass-form">
            <!-- Logo -->
            <div class="logo">
                <i class="fas fa-university"></i>
                <h1>GlobalTrust Bank</h1>
            </div>

            <h2>Secure Login</h2>

            <!-- Error Message -->
            <?php if ($err): ?>
            <div class="danger small"><?php echo htmlspecialchars($err); ?></div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="post" action="login.php" id="loginForm">
                <div class="input-group">
                    <label for="username">Email</label>
                    <input type="text" name="username" required id="email" placeholder="Enter your email">
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input id="password" placeholder="Enter your password" type="password" name="password" required>
                </div>

                <button type="submit" class="btn">
                    <i class="fas fa-lock"></i>
                    Secure Login
                </button>
            </form>

            <!-- Social Login Alternatives -->
            <div class="alternatives">
                <span>Or login with</span>
                <div class="social-login">
                    <div class="social-btn">
                        <i class="fab fa-google"></i>
                    </div>
                    <div class="social-btn">
                        <i class="fab fa-facebook-f"></i>
                    </div>
                    <div class="social-btn">
                        <i class="fab fa-twitter"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>GlobalTrust Bank &copy; 2023 | Secure Banking Solutions</p>
    </div>

    <script>
    // Advanced Interactive Animations
    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced ripple effect
        const buttons = document.querySelectorAll('.btn, .social-btn');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const ripple = document.createElement('span');
                ripple.classList.add('ripple');
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';

                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Advanced parallax effect
        document.addEventListener('mousemove', (e) => {
            const floatingElements = document.querySelectorAll('.floating-element');
            const x = e.clientX / window.innerWidth - 0.5;
            const y = e.clientY / window.innerHeight - 0.5;

            floatingElements.forEach((element, index) => {
                const speed = (index + 1) * 0.8;
                const xPos = -(x * speed * 40);
                const yPos = -(y * speed * 40);

                element.style.transform = `translate(${xPos}px, ${yPos}px)`;
            });
        });

        // Form submission animation
        const loginForm = document.getElementById('loginForm');
        loginForm.addEventListener('submit', function(e) {
            const btn = this.querySelector('.btn');
            const originalText = btn.innerHTML;

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Authenticating...';
            btn.disabled = true;

            // Simulate authentication delay
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 2000);
        });

        // Input focus effects
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Particle explosion on form hover
        const glassForm = document.querySelector('.glass-form');
        glassForm.addEventListener('mouseenter', function() {
            const particles = 6;
            for (let i = 0; i < particles; i++) {
                const particle = document.createElement('div');
                particle.style.cssText = `
            position: absolute;
            width: 4px;
            height: 4px;
            background: #00eaff;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1000;
          `;

                const angle = (i / particles) * Math.PI * 2;
                const distance = 30;
                const x = Math.cos(angle) * distance;
                const y = Math.sin(angle) * distance;

                particle.style.left = '50%';
                particle.style.top = '50%';
                particle.style.transform = `translate(-50%, -50%)`;

                glassForm.appendChild(particle);

                particle.animate([{
                        transform: `translate(-50%, -50%) scale(1)`,
                        opacity: 1
                    },
                    {
                        transform: `translate(${x}px, ${y}px) scale(0)`,
                        opacity: 0
                    }
                ], {
                    duration: 800,
                    easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
                }).onfinish = () => particle.remove();
            }
        });

        // Audio feedback for interactions
        const audioContext = new(window.AudioContext || window.webkitAudioContext)();

        function playClickSound(frequency = 800) {
            if (audioContext.state === 'suspended') {
                audioContext.resume();
            }

            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            oscillator.frequency.value = frequency;
            oscillator.type = 'sine';

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.1);
        }

        buttons.forEach(button => {
            button.addEventListener('click', () => playClickSound(600));
        });

        inputs.forEach(input => {
            input.addEventListener('focus', () => playClickSound(400));
        });
    });

    // Performance optimization
    window.addEventListener('load', function() {
        const background = document.querySelector('.background-container');
        background.style.willChange = 'auto';
    });
    </script>
</body>

</html>