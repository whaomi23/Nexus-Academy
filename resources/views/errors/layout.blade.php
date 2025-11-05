<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Error') | KIBI</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/kibbi-images/kibi-icono.ico">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'kibi': {
                            'primary': '#02AFC9',
                            'secondary': '#6D9F3E',
                            'accent': '#0087AD',
                            'highlight': '#F5C234'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Fuente Personalizada Piala -->
    <style>
        @font-face {
            font-family: 'Piala';
            src: url('/kibbi-fonts/Piala/Web-PS/Piala-Regular.woff2') format('woff2'),
                 url('/kibbi-fonts/Piala/Web-TT/Piala-Regular.woff') format('woff'),
                 url('/kibbi-fonts/Piala/OpenType-PS/Piala-Regular.otf') format('opentype'),
                 url('/kibbi-fonts/Piala/OpenType-TT/Piala-Regular.ttf') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        
        * {
            font-family: 'Piala', sans-serif !important;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen flex items-center justify-center">
    @yield('content')
</body>
</html>

