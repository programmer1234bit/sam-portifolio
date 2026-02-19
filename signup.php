<?php
session_start();
// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sam Tech Sign Up</title>
    <style>
        /*
        =============================
        BASE & VARIABLES
        =============================
        */
        :root {
            --glow-color: #00fffd; /* Bright Cyan */
            --dark-bg: #111;
            --form-width: 300px;
            --form-height: 350px; /* INCREASED HEIGHT for more fields */
            --liquid-color: #8a2be2; /* BlueViolet for liquid effect */
            --google-color: #db4437; /* Red */
            --github-color: #333;   /* Dark Grey */
        }

        body {
            background: linear-gradient(#000000, #0a0a0a);
            min-height: 100vh; 
            margin: 0;
            font-family: sans-serif;
            color: #fff;
            overflow: auto; 
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /*
        =============================
        LIQUID BACKGROUND EFFECT
        =============================
        */
        .liquid-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }

        .liquid-drop {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(
                circle at 30% 30%,
                var(--liquid-color),
                transparent
            );
            filter: blur(2px);
            animation: float-up 8s infinite ease-in-out;
        }

        .liquid-drop:nth-child(1) {
            width: 150px;
            height: 150px;
            left: 10%;
            animation-delay: 0s;
            animation-duration: 12s;
        }

        .liquid-drop:nth-child(2) {
            width: 100px;
            height: 100px;
            left: 70%;
            animation-delay: 2s;
            animation-duration: 10s;
        }

        .liquid-drop:nth-child(3) {
            width: 120px;
            height: 120px;
            left: 40%;
            animation-delay: 4s;
            animation-duration: 14s;
        }

        .liquid-drop:nth-child(4) {
            width: 80px;
            height: 80px;
            left: 85%;
            animation-delay: 6s;
            animation-duration: 9s;
        }

        @keyframes float-up {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.4;
            }
            90% {
                opacity: 0.4;
            }
            100% {
                transform: translateY(-100vh) rotate(720deg);
                opacity: 0;
            }
        }

        /*
        =============================
        HEXAGON PATTERN BACKGROUND
        =============================
        */
        .hexagon-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(30deg, transparent 40%, rgba(0, 255, 253, 0.03) 40%, rgba(0, 255, 253, 0.03) 60%, transparent 60%),
                linear-gradient(-30deg, transparent 40%, rgba(0, 255, 253, 0.03) 40%, rgba(0, 255, 253, 0.03) 60%, transparent 60%),
                linear-gradient(90deg, rgba(0, 255, 253, 0.03) 2px, transparent 2px),
                linear-gradient(0deg, rgba(0, 255, 253, 0.03) 2px, transparent 2px);
            background-size: 100px 100px, 100px 100px, 20px 20px, 20px 20px;
            z-index: 2;
            pointer-events: none;
        }

        /*
        =============================
        MAIN WRAPPER & CIRCUIT RING
        =============================
        */
        .tech-wrapper {
            position: relative;
            width: var(--form-width);
            z-index: 10;
            text-align: center;
        }

        .circuit-ring {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 450px;
            height: 450px;
            z-index: 5;
            pointer-events: none;
        }

        .circuit-path {
            fill: none;
            stroke: var(--glow-color);
            stroke-width: 2;
            opacity: 0.6;
            filter: drop-shadow(0 0 3px var(--glow-color));
            stroke-dasharray: 10 5;
            animation: rotate 10s linear infinite;
        }

        .circuit-node {
            fill: var(--glow-color);
            filter: drop-shadow(0 0 5px var(--glow-color));
            animation: pulse 2s ease-in-out infinite alternate;
        }

        @keyframes rotate {
            from { stroke-dashoffset: 0; }
            to { stroke-dashoffset: 100; }
        }

        @keyframes pulse {
            from { opacity: 0.6; }
            to { opacity: 1; }
        }

        /*
        =============================
        LIQUID FORM BORDER
        =============================
        */
        .tech-signup {
            position: relative;
            width: var(--form-width);
            height: var(--form-height);
            background: rgba(17, 17, 17, 0.85);
            border-radius: 8px;
            z-index: 20;
            padding: 20px;
            box-sizing: border-box;
            border: 1px solid rgba(0, 255, 253, 0.3);
            overflow: hidden;
        }

        .tech-signup::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(
                from 180deg at 50% 50%,
                var(--liquid-color) 0%,
                transparent 25%,
                var(--liquid-color) 50%,
                transparent 75%,
                var(--liquid-color) 100%
            );
            background-size: 400% 400%; 
            filter: blur(8px);
            
            animation: wave-shift 5s linear infinite;
        }
        
        .tech-title {
            position: relative;
            color: #fff;
            font-size: 2.2em;
            margin-bottom: 25px;
            padding: 8px 30px;
            text-shadow: 0 0 10px var(--glow-color);
            z-index: 30;
            background: rgba(17, 17, 17, 0.9);
            border-radius: 5px;
        }

        .tech-title::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            border: 2px solid var(--glow-color);
            border-radius: 8px;
            clip-path: polygon(0 0, 95% 0, 100% 50%, 95% 100%, 0% 100%);
            box-shadow: 0 0 15px var(--glow-color);
            z-index: -1;
        }

        /* Input & Submit Styles */
        .tech-input { margin-bottom: 15px; position: relative; z-index: 30; }

        .tech-input input {
            width: 100%;
            padding: 10px;
            background: #000000; 
            border: 1px solid rgba(0, 255, 253, 0.5); 
            border-radius: 3px;
            color: var(--glow-color); 
            font-size: 16px;
            box-sizing: border-box;
            outline: none;
            transition: all 0.3s;
            text-shadow: 0 0 5px var(--glow-color);
        }

        .tech-input input:focus {
            border-color: #ffffff; 
            box-shadow: 0 0 15px var(--glow-color), 0 0 10px var(--glow-color) inset;
            background: rgba(0, 0, 0, 0.8);
        }

        .tech-submit {
            padding: 10px;
            margin-top: 5px;
            background-color: var(--glow-color);
            color: var(--dark-bg);
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 0 5px var(--glow-color);
            position: relative;
            z-index: 30;
        }

        .tech-submit:hover {
            background-color: #fff;
            color: #000;
            box-shadow: 0 0 25px var(--glow-color), 0 0 40px var(--glow-color);
            transform: scale(1.02);
        }
        
        /* Sign In Link */
        .auth-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9em;
            position: relative;
            z-index: 30;
        }
        .auth-link a {
            color: var(--glow-color);
            text-decoration: none;
            text-shadow: 0 0 5px var(--glow-color);
            transition: color 0.3s;
        }
        .auth-link a:hover {
            color: white;
            text-shadow: 0 0 10px white;
        }

        /* Social Media Styles */
        .social-login {
            width: var(--form-width);
            padding: 10px 0;
            text-align: center;
            margin-top: 15px;
            border-top: 1px solid rgba(0, 255, 253, 0.1);
            position: relative;
            z-index: 20;
        }
        
        .social-login::before {
            content: 'or sign up with';
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: #111;
            padding: 0 10px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.8em;
        }

        .social-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 10px;
        }

        .social-btn {
            padding: 10px 15px;
            border: none;
            border-radius: 3px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            flex-grow: 1;
            font-size: 1em;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        }
        
        .social-btn.google {
            background-color: var(--google-color);
            color: white;
        }
        .social-btn.google:hover {
            background-color: #e85a50;
            box-shadow: 0 0 15px var(--google-color);
        }
        
        .social-btn.github {
            background-color: var(--github-color);
            color: white;
        }
        .social-btn.github:hover {
            background-color: #555;
            box-shadow: 0 0 15px var(--github-color);
        }

        @keyframes wave-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Message display */
        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
            position: relative;
            z-index: 30;
        }
        .message.success {
            background-color: rgba(39, 174, 96, 0.2);
            border: 1px solid #27ae60;
            color: #27ae60;
        }
        .message.error {
            background-color: rgba(231, 76, 60, 0.2);
            border: 1px solid #e74c3c;
            color: #e74c3c;
        }

        /* Password strength indicator */
        .password-strength {
            margin-top: 5px;
            height: 5px;
            border-radius: 3px;
            transition: all 0.3s;
        }
        .strength-weak { background-color: #e74c3c; width: 33%; }
        .strength-medium { background-color: #f39c12; width: 66%; }
        .strength-strong { background-color: #27ae60; width: 100%; }
    </style>
</head>
<body>

<!-- Liquid Background Effect -->
<div class="liquid-bg">
    <div class="liquid-drop"></div>
    <div class="liquid-drop"></div>
    <div class="liquid-drop"></div>
    <div class="liquid-drop"></div>
</div>

<div class="hexagon-pattern"></div>

<div class="tech-wrapper">
    <div class="circuit-ring">
        <svg viewBox="0 0 450 450">
            <circle class="circuit-path" cx="225" cy="225" r="190" />
            <circle class="circuit-path" cx="225" cy="225" r="200" style="stroke-width: 3; animation-duration: 2s; stroke-dasharray: 15 15;" />
            
            <rect class="circuit-node" x="220" y="32" width="10" height="10" rx="2" />
            <rect class="circuit-node" x="412" y="220" width="10" height="10" rx="2" />
            <rect class="circuit-node" x="220" y="408" width="10" height="10" rx="2" />
            <rect class="circuit-node" x="28" y="220" width="10" height="10" rx="2" />
            
            <circle class="circuit-node" cx="360" cy="90" r="3" />
            <circle class="circuit-node" cx="360" cy="360" r="3" />
            <circle class="circuit-node" cx="90" cy="360" r="3" />
            <circle class="circuit-node" cx="90" cy="90" r="3" />
            
            <line class="circuit-path" x1="225" y1="35" x2="225" y2="50" style="stroke-dasharray: 5 5; animation-duration: 0.8s;" />
            <line class="circuit-path" x1="415" y1="225" x2="400" y2="225" style="stroke-dasharray: 5 5; animation-duration: 0.8s;" />
            <line class="circuit-path" x1="225" y1="415" x2="225" y2="400" style="stroke-dasharray: 5 5; animation-duration: 0.8s;" />
            <line class="circuit-path" x1="35" y1="225" x2="50" y2="225" style="stroke-dasharray: 5 5; animation-duration: 0.8s;" />
        </svg>
    </div>

    <div class="tech-title">Sam Tech Sign Up</div>
    
    <?php if (isset($_SESSION['message'])): ?>
        <div class="message <?php echo $_SESSION['message_type'] ?? 'error'; ?>">
            <?php 
            echo htmlspecialchars($_SESSION['message']);
            unset($_SESSION['message'], $_SESSION['message_type']);
            ?>
        </div>
    <?php endif; ?>
    
    <form class="tech-signup" method="POST" action="auth.php">
        <input type="hidden" name="action_type" value="register">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <div class="tech-input">
            <input type="text" placeholder="Username" required name="username" minlength="3" maxlength="50">
        </div>
        <div class="tech-input">
            <input type="email" placeholder="Email" required name="email">
        </div>
        <div class="tech-input">
            <input type="password" placeholder="Password" required name="password" id="password" minlength="8">
            <div class="password-strength" id="password-strength"></div>
        </div>
        <div class="tech-input">
            <input type="password" placeholder="Confirm Password" required name="confirm_password">
        </div>
        
        <button type="submit" class="tech-submit">Sign Up</button>
    </form>
    
    <div class="social-login">
        <div class="social-buttons">
            <button class="social-btn google" onclick="alert('Google signup coming soon!')">Google</button>
            <button class="social-btn github" onclick="alert('GitHub signup coming soon!')">GitHub</button>
        </div>
    </div>
    
    <div class="auth-link">
        Already have an account? <a href="login.php">Sign In</a>
    </div>
</div>

<script>
// Password strength checker
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strengthBar = document.getElementById('password-strength');
    
    let strength = 0;
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[^a-zA-Z0-9]/)) strength++;
    
    strengthBar.className = 'password-strength';
    if (password.length > 0) {
        if (strength <= 1) strengthBar.classList.add('strength-weak');
        else if (strength === 2) strengthBar.classList.add('strength-medium');
        else strengthBar.classList.add('strength-strong');
    }
});
</script>

</body>
</html>
