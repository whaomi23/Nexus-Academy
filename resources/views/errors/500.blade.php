<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>500 - Error del servidor | Nexus Academy</title>
    
    <!-- Favicon -->

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'nexus_academy': {
                            'primary': '#7C3AED',
                            'secondary': '#FACC15',
                            'accent': '#5B21B6',
                            'highlight': '#FACC15'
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
            src: url('/nexus-academy-fonts/Piala/Web-PS/Piala-Regular.woff2') format('woff2'),
                 url('/nexus-academy-fonts/Piala/Web-TT/Piala-Regular.woff') format('woff'),
                 url('/nexus-academy-fonts/Piala/OpenType-PS/Piala-Regular.otf') format('opentype'),
                 url('/nexus-academy-fonts/Piala/OpenType-TT/Piala-Regular.ttf') format('truetype');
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
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Logo Nexus Academy -->
        <div class="mb-8">
            <span class="w-20 h-20 mx-auto rounded-[1.75rem] bg-gradient-to-br from-[#7C3AED] to-[#5B21B6] text-white flex items-center justify-center text-4xl font-black shadow-xl">N</span>
        </div>
        
        <!-- Código de error -->
        <h1 class="text-9xl md:text-[12rem] font-bold text-red-600 mb-4" style="font-family: 'Piala', sans-serif; font-style: italic;">
            500
        </h1>
        
        <!-- Título -->
        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6" style="font-family: 'Piala', sans-serif; font-style: italic;">
            Error del servidor
        </h2>
        
        <!-- Descripción -->
        <p class="text-xl md:text-2xl text-gray-600 mb-8 max-w-2xl mx-auto" style="font-family: 'Piala', sans-serif;">
            Algo salió mal en nuestro servidor. Por favor, intenta nuevamente en unos momentos.
        </p>
        
        <!-- Botones de acción -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="{{ route('nexus_academy.home') }}" 
               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-kibi-primary to-kibi-accent hover:from-kibi-accent hover:to-kibi-primary text-white font-semibold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Ir al Inicio
            </a>
            
            <button onclick="window.location.reload();" 
                    class="inline-flex items-center px-8 py-4 bg-white border-2 border-kibi-primary text-kibi-primary hover:bg-kibi-primary hover:text-white font-semibold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Recargar Página
            </button>
        </div>
    </div>
</body>
</html>

