<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>

    <!-- Vite CSS -->
    @vite(['resources/css/app.css'])

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        /* ===== BASE STYLES ===== */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
            margin: 0;
        }

        /* ===== ANIMATED BACKGROUND ELEMENTS ===== */
        .bg-blur-1, .bg-blur-2, .bg-blur-3 {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.3;
            z-index: 0;
        }

        .bg-blur-1 {
            width: 300px;
            height: 300px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            top: -150px;
            left: -150px;
            animation: float 20s infinite ease-in-out;
        }

        .bg-blur-2 {
            width: 400px;
            height: 400px;
            background: linear-gradient(45deg, #4c51bf, #9f7aea);
            bottom: -200px;
            right: -200px;
            animation: float 25s infinite ease-in-out reverse;
        }

        .bg-blur-3 {
            width: 200px;
            height: 200px;
            background: linear-gradient(45deg, #ed64a6, #f56565);
            top: 50%;
            right: 20%;
            animation: float 15s infinite ease-in-out;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes float {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
            }
            33% {
                transform: translate(30px, -30px) rotate(120deg);
            }
            66% {
                transform: translate(-20px, 20px) rotate(240deg);
            }
        }

        /* ===== GLASS CONTAINER ===== */
        .glass-container {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3),
                        inset 0 1px 0 rgba(255, 255, 255, 0.2),
                        0 0 0 1px rgba(255, 255, 255, 0.1);
            padding: 50px 40px;
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 1;
            transition: transform 0.4s ease;
        }

        .glass-container:hover {
            transform: translateY(-5px);
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .alert-error {
            background: rgba(254, 215, 215, 0.15);
            color: #fc8181;
            border-left: 4px solid #fc8181;
        }

        .alert-success {
            background: rgba(198, 246, 213, 0.15);
            color: #68d391;
            border-left: 4px solid #68d391;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 520px) {
            .glass-container {
                padding: 40px 30px;
                max-width: 90%;
            }

            .bg-blur-1,
            .bg-blur-2,
            .bg-blur-3 {
                display: none;
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    <!-- Background Elements -->
    <div class="bg-blur-1" aria-hidden="true"></div>
    <div class="bg-blur-2" aria-hidden="true"></div>
    <div class="bg-blur-3" aria-hidden="true"></div>

    <!-- Main Content -->
    @yield('content')

    <!-- Scripts -->
    @yield('scripts')
</body>
</html>
