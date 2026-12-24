<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $articulo->titulo }} - Nexus Academy</title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 20px;
            }
            .no-print {
                display: none;
            }
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
        }
        .header {
            border-bottom: 3px solid #7C3AED;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #7C3AED;
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .header .meta {
            color: #666;
            font-size: 14px;
        }
        .content {
            margin-top: 30px;
        }
        .content h2 {
            color: #7C3AED;
            border-bottom: 2px solid #7C3AED;
            padding-bottom: 10px;
            margin-top: 30px;
        }
        .content h3 {
            color: #333;
            margin-top: 25px;
        }
        .content p {
            margin-bottom: 15px;
            text-align: justify;
        }
        .content img {
            max-width: 100%;
            height: auto;
            margin: 20px 0;
            border-radius: 8px;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .print-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #7C3AED;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .print-button:hover {
            background: #016a8a;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $articulo->titulo }}</h1>
        @if($articulo->subtitulo)
            <p style="font-size: 18px; color: #666; margin: 10px 0;">{{ $articulo->subtitulo }}</p>
        @endif
        <div class="meta">
            @if($articulo->autor)
                <strong>Autor:</strong> {{ $articulo->autor->name }}<br>
            @endif
            <strong>Fecha:</strong> {{ $articulo->created_at->format('d/m/Y') }}<br>
            @if($articulo->categoria)
                <strong>Categoría:</strong> {{ $articulo->categoria }}<br>
            @endif
            @if($articulo->nivel_dificultad)
                <strong>Nivel:</strong> {{ $articulo->nivel_dificultad }}
            @endif
        </div>
    </div>

    <div class="content">
        @if(!empty($introHtml))
            <div>{!! $introHtml !!}</div>
        @endif

        @if(!empty($sections))
            @foreach($sections as $section)
                <h2>{{ $section['title'] ?? 'Sección' }}</h2>
                @if(!empty($section['bodyHtml']))
                    <div>{!! $section['bodyHtml'] !!}</div>
                @endif
            @endforeach
        @endif

        @if(!empty($outroHtml))
            <div>{!! $outroHtml !!}</div>
        @endif
    </div>

    <div class="footer">
        <p>Documento generado desde <strong>Nexus Academy</strong></p>
        <p>Para más información, visita nuestro sitio web</p>
    </div>

    <button class="print-button no-print" onclick="window.print()">Imprimir / Guardar como PDF</button>

    <script>
        // Auto-trigger print dialog when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>

