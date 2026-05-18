<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin Panel — {{ config('app.name', 'RAESIGNATURE') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .admin-gradient {
                background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }
            .glow-border {
                box-shadow: 0 0 15px rgba(124, 58, 237, 0.3), inset 0 0 15px rgba(124, 58, 237, 0.05);
            }
            .admin-input {
                background: rgba(255, 255, 255, 0.08);
                border: 1px solid rgba(255, 255, 255, 0.15);
                color: #fff;
                transition: all 0.3s ease;
            }
            .admin-input:focus {
                border-color: rgba(139, 92, 246, 0.6);
                box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
                background: rgba(255, 255, 255, 0.12);
                outline: none;
            }
            .admin-input::placeholder {
                color: rgba(255, 255, 255, 0.4);
            }
            .admin-btn {
                background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
            }
            .admin-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 20px rgba(124, 58, 237, 0.5);
            }
            .admin-label {
                color: rgba(255, 255, 255, 0.7);
            }
            .admin-link {
                color: rgba(167, 139, 250, 0.9);
                transition: color 0.2s ease;
            }
            .admin-link:hover {
                color: #a78bfa;
            }
            .pulse-dot {
                animation: pulse 2s infinite;
            }
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }
        </style>
    </head>
    <body class="font-sans antialiased admin-gradient min-h-screen">
        {{ $slot }}
    </body>
</html>
