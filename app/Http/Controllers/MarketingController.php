<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Articulo;

class MarketingController extends Controller
{
    /**
     * Obtener categorías predefinidas (usando las mismas que ArticuloController)
     */
    public static function getCategorias()
    {
        return [
            'Desarrollo Web',
            'Inteligencia Artificial',
            'Ciberseguridad',
            'Cloud Computing',
            'DevOps',
            'Mobile Development',
            'Data Science',
            'Blockchain',
            'IoT',
            'UI/UX Design',
            'Gaming',
            'Redes',
            'Base de Datos',
            'Testing',
            'Microservicios',
            'API Development'
        ];
    }

    /**
     * Mostrar página de Blog y Descargas (Pública)
     */
    public function blogDescargas(Request $request)
    {
        // Obtener artículos destacados (los 6 más recientes)
        $articulosDestacados = Articulo::query()
            ->where('status', 'publicado')
            ->with('autor')
            ->latest()
            ->limit(6)
            ->get();

        $query = Articulo::query()
            ->where('status', 'publicado')
            ->with('autor')
            ->latest();

        // Filtro por categoría
        if ($request->filled('categoria')) {
            $query->where('categoria', 'LIKE', '%' . $request->get('categoria') . '%');
        }

        // Filtro por búsqueda de texto
        if ($request->filled('search') || $request->filled('busqueda')) {
            $busqueda = $request->input('search') ?: $request->input('busqueda');
            $query->where(function($q) use ($busqueda) {
                $q->where('titulo', 'LIKE', '%' . $busqueda . '%')
                  ->orWhere('subtitulo', 'LIKE', '%' . $busqueda . '%')
                  ->orWhere('contenido', 'LIKE', '%' . $busqueda . '%')
                  ->orWhere('categoria', 'LIKE', '%' . $busqueda . '%');
            });
        }

        $articulos = $query->paginate(9);
        $categorias = self::getCategorias();

        return view('NexusAcademy.blog-descargas', [
            'articulos' => $articulos,
            'articulosDestacados' => $articulosDestacados,
            'categorias' => $categorias,
        ]);
    }

    /**
     * Mostrar catálogo de artículos de KIBI
     */
    public function catalogo(Request $request)
    {
        $query = Articulo::query()
            ->where('status', 'publicado')
            ->with('autor')
            ->latest();

        // Filtro por categoría
        if ($request->filled('categoria')) {
            $query->where('categoria', 'LIKE', '%' . $request->get('categoria') . '%');
        }

        // Filtro por búsqueda de texto
        if ($request->filled('search') || $request->filled('busqueda')) {
            $busqueda = $request->input('search') ?: $request->input('busqueda');
            $query->where(function($q) use ($busqueda) {
                $q->where('titulo', 'LIKE', '%' . $busqueda . '%')
                  ->orWhere('subtitulo', 'LIKE', '%' . $busqueda . '%')
                  ->orWhere('contenido', 'LIKE', '%' . $busqueda . '%')
                  ->orWhere('categoria', 'LIKE', '%' . $busqueda . '%');
            });
        }

        $articulos = $query->paginate(9);
        $categorias = self::getCategorias();

        return view('NexusAcademy.admin.articulos.catalogo', [
            'articulos' => $articulos,
            'categorias' => $categorias,
        ]);
    }

    /**
     * Mostrar un artículo específico
     */
    public function ver(Articulo $articulo)
    {
        // Verificar que el artículo esté publicado (para usuarios no autenticados)
        if (!auth('nexus_academy')->check() && $articulo->status !== 'publicado') {
            abort(404, 'Artículo no encontrado');
        }

        // Si el usuario está autenticado pero no es el autor ni admin, solo puede ver artículos publicados
        if (auth('nexus_academy')->check()) {
            $user = auth('nexus_academy')->user();
            if ($articulo->status !== 'publicado' && $articulo->autor_id !== $user->id && !$user->isAdmin()) {
                abort(404, 'Artículo no encontrado');
            }
        }

        $articulo->load('autor');

        // Parsear contenido para mostrar secciones
        [$introHtml, $sections, $outroHtml] = $this->parseContenido($articulo->contenido);
        $lecturaMin = $this->computeReadingTime($articulo->contenido);

        // Obtener artículos relacionados
        $articulosRelacionados = Articulo::where('id', '!=', $articulo->id)
            ->where('status', 'publicado')
            ->where(function($query) use ($articulo) {
                $query->where('categoria', $articulo->categoria)
                      ->orWhere('autor_id', $articulo->autor_id);
            })
            ->with('autor')
            ->latest()
            ->limit(5)
            ->get();

        return view('NexusAcademy.admin.articulos.ver', compact('articulo', 'introHtml', 'sections', 'outroHtml', 'lecturaMin', 'articulosRelacionados'));
    }

    /**
     * Descargar artículo como PDF
     */
    public function descargarPDF(Articulo $articulo)
    {
        $articulo->load('autor');
        
        // Parsear contenido
        [$introHtml, $sections, $outroHtml] = $this->parseContenido($articulo->contenido);
        
        // Generar HTML para PDF
        $html = view('NexusAcademy.articulos.pdf', compact('articulo', 'introHtml', 'sections', 'outroHtml'))->render();
        
        // Usar la funcionalidad de impresión del navegador como PDF
        // Esto es una solución simple que funciona sin librerías adicionales
        return response()->streamDownload(function() use ($html) {
            echo $html;
        }, $articulo->slug . '.html', [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'attachment; filename="' . $articulo->slug . '.html"',
        ]);
    }

    /**
     * Mostrar página de administración de artículos
     */
    public function adminIndex(Request $request)
    {
        $query = Articulo::where('autor_id', auth('nexus_academy')->id())
            ->with(['autor'])
            ->latest();

        // Filtro por estado si se proporciona
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filtro por categoría
        if ($request->filled('categoria')) {
            $query->where('categoria', 'LIKE', '%' . $request->get('categoria') . '%');
        }

        // Filtro por búsqueda
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('titulo', 'like', "%{$searchTerm}%")
                  ->orWhere('contenido', 'like', "%{$searchTerm}%")
                  ->orWhere('subtitulo', 'like', "%{$searchTerm}%");
            });
        }

        $articulos = $query->paginate(12);
        $categorias = self::getCategorias();

        // Categorías disponibles para el modal (con iconos y colores)
        $categoriasDisponibles = [
            ['value' => 'Desarrollo Web', 'icon' => 'language', 'color' => 'blue'],
            ['value' => 'Inteligencia Artificial', 'icon' => 'smart_toy', 'color' => 'purple'],
            ['value' => 'Ciberseguridad', 'icon' => 'shield', 'color' => 'red'],
            ['value' => 'Cloud Computing', 'icon' => 'cloud_queue', 'color' => 'cyan'],
            ['value' => 'DevOps', 'icon' => 'build', 'color' => 'green'],
            ['value' => 'Mobile Development', 'icon' => 'smartphone', 'color' => 'orange'],
            ['value' => 'Data Science', 'icon' => 'bar_chart', 'color' => 'indigo'],
            ['value' => 'Blockchain', 'icon' => 'account_balance_wallet', 'color' => 'yellow'],
            ['value' => 'IoT', 'icon' => 'sensors', 'color' => 'teal'],
            ['value' => 'UI/UX Design', 'icon' => 'palette', 'color' => 'pink'],
            ['value' => 'Gaming', 'icon' => 'videogame_asset', 'color' => 'lime'],
            ['value' => 'Redes', 'icon' => 'hub', 'color' => 'amber'],
            ['value' => 'Base de Datos', 'icon' => 'storage', 'color' => 'emerald'],
            ['value' => 'Testing', 'icon' => 'bug_report', 'color' => 'rose'],
            ['value' => 'Microservicios', 'icon' => 'view_module', 'color' => 'violet'],
            ['value' => 'API Development', 'icon' => 'api', 'color' => 'sky'],
        ];

        $nivelesDificultad = Articulo::getNivelesDificultad();

        return view('NexusAcademy.admin.articulos.index', compact('articulos', 'categorias', 'categoriasDisponibles', 'nivelesDificultad'));
    }

    /**
     * Crear un nuevo artículo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo'            => 'required|string|max:255',
            'subtitulo'         => 'nullable|string|max:255',
            'nivel_dificultad'  => 'required|in:' . implode(',', Articulo::getNivelesDificultad()),
            'categorias'        => 'required|array|min:1',
            'categorias.*'      => 'required|string|max:120',
            'contenido'         => 'nullable|string',
            'url_imagen'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'url_imagen_banner' => 'nullable|url|max:255',
            'status'            => 'required|in:publicado,borrador,archivado',
        ]);

        $validated['autor_id'] = auth('nexus_academy')->id();

        // Convertir categorías múltiples a una cadena separada por comas
        $validated['categoria'] = implode(', ', $validated['categorias']);
        unset($validated['categorias']);

        // Definir carpeta base para almacenar imágenes del artículo
        $autorId = (int) ($validated['autor_id'] ?? auth('nexus_academy')->id());
        $categoriaPrincipal = trim(explode(',', $validated['categoria'])[0] ?? 'general');
        $categoriaSlug = Str::slug($categoriaPrincipal ?: 'general');
        $tituloSlug = Str::slug($request->input('titulo', 'articulo'));
        $imagenesDir = "articulos/{$autorId}/{$categoriaSlug}/{$tituloSlug}/imagenes";
        $bannerDir = "articulos/{$autorId}/{$categoriaSlug}/{$tituloSlug}/banner";

        // Manejar imagen banner subida
        if ($request->hasFile('url_imagen')) {
            $imagePath = $request->file('url_imagen')->store($bannerDir, 'public');
            $validated['url_imagen'] = $imagePath;
        }

        try {
            $articulo = Articulo::create($validated);
        } catch (\Throwable $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'No se pudo crear el artículo', 'error' => $e->getMessage()], 422);
            }
            throw $e;
        }

        // Si es una petición AJAX, devolver JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Artículo creado correctamente.',
                'articulo' => $articulo->load('autor')
            ]);
        }

        return redirect()
            ->route('nexus_academy.articulos.admin')
            ->with('success', 'Artículo creado correctamente.');
    }

    /**
     * Obtener datos de un artículo para edición
     */
    public function edit(Articulo $articulo)
    {
        // Verificar que el usuario sea el autor del artículo
        if ($articulo->autor_id !== auth('nexus_academy')->id()) {
            abort(403, 'No tienes permisos para editar este artículo.');
        }

        $articulo->load('autor');

        // Convertir categorías de string a array
        $categorias = $articulo->categoria ? array_map('trim', explode(',', $articulo->categoria)) : [];

        // Si es una petición AJAX, devolver JSON
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'articulo' => $articulo,
                'categorias' => $categorias
            ]);
        }

        // Fallback para peticiones no-AJAX
        return view('NexusAcademy.admin.articulos.edit', [
            'articulo' => $articulo,
            'categorias' => self::getCategorias(),
        ]);
    }

    /**
     * Actualizar un artículo
     */
    public function update(Request $request, Articulo $articulo)
    {
        // Verificar que el usuario sea el autor del artículo
        if ($articulo->autor_id !== auth('nexus_academy')->id()) {
            abort(403, 'No tienes permisos para editar este artículo.');
        }

        $validated = $request->validate([
            'titulo'            => 'required|string|max:255',
            'subtitulo'         => 'nullable|string|max:255',
            'nivel_dificultad'  => 'required|in:' . implode(',', Articulo::getNivelesDificultad()),
            'categorias'        => 'required|array|min:1',
            'categorias.*'      => 'required|string|max:120',
            'contenido'         => 'nullable|string',
            'status'            => 'required|in:publicado,borrador,archivado',
            'url_imagen'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'url_imagen_banner' => 'nullable|url|max:255',
        ]);

        // Convertir categorías múltiples a una cadena separada por comas
        $validated['categoria'] = implode(', ', $validated['categorias']);
        unset($validated['categorias']);

        // Recalcular rutas base (por si cambió el título o categoría)
        $autorId = (int) ($articulo->autor_id);
        $categoriaPrincipal = trim(explode(',', $validated['categoria'])[0] ?? 'general');
        $categoriaSlug = Str::slug($categoriaPrincipal ?: 'general');
        $tituloSlug = Str::slug($request->input('titulo', $articulo->titulo));
        $imagenesDir = "articulos/{$autorId}/{$categoriaSlug}/{$tituloSlug}/imagenes";
        $bannerDir = "articulos/{$autorId}/{$categoriaSlug}/{$tituloSlug}/banner";

        // Solo eliminar imagen banner si se solicita específicamente
        if ($request->boolean('remove_banner') && $articulo->url_imagen) {
            Storage::disk('public')->delete($articulo->url_imagen);
            $validated['url_imagen'] = null;
        }

        // Manejar nueva imagen principal
        if ($request->hasFile('url_imagen')) {
            // Eliminar imagen anterior si existe
            if ($articulo->url_imagen) {
                Storage::disk('public')->delete($articulo->url_imagen);
            }
            $imagePath = $request->file('url_imagen')->store($bannerDir, 'public');
            $validated['url_imagen'] = $imagePath;
        }

        $articulo->update($validated);

        // Recargar el artículo para obtener el slug actualizado (por si cambió el título)
        $articulo->refresh();

        // Si es una petición AJAX, devolver JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Artículo actualizado correctamente.',
                'articulo' => $articulo->load('autor')
            ]);
        }

        return redirect()
            ->route('nexus_academy.articulos.admin')
            ->with('success', 'Artículo actualizado correctamente.');
    }

    /**
     * Eliminar un artículo
     */
    public function destroy(Articulo $articulo)
    {
        // Verificar que el usuario sea el autor del artículo
        if ($articulo->autor_id !== auth('nexus_academy')->id()) {
            abort(403, 'No tienes permisos para eliminar este artículo.');
        }

        try {
            // Eliminar todas las imágenes asociadas antes de eliminar el artículo
            $this->deleteArticuloImages($articulo);

            $articulo->delete();
        } catch (\Throwable $e) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'No se pudo eliminar el artículo', 'error' => $e->getMessage()], 422);
            }
            throw $e;
        }

        // Si es una petición AJAX, devolver JSON
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Artículo eliminado correctamente.'
            ]);
        }

        return redirect()
            ->route('nexus_academy.articulos.admin')
            ->with('success', 'Artículo eliminado correctamente.');
    }

    /**
     * Subir imagen desde Summernote
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'articulo_id' => 'nullable',
            'articulo_slug' => 'nullable|string',
            'categoria' => 'nullable|string|max:120',
            'titulo' => 'nullable|string|max:255',
        ]);

        $autorId = auth('nexus_academy')->id();
        $articulo = null;

        // Intentar encontrar el artículo por ID o slug
        if ($request->has('articulo_id') && $request->articulo_id) {
            // Puede ser un ID numérico o un slug
            $articuloIdOrSlug = $request->articulo_id;

            // Intentar como ID primero
            if (is_numeric($articuloIdOrSlug)) {
                $articulo = Articulo::find($articuloIdOrSlug);
            }

            // Si no se encontró como ID, intentar como slug
            if (!$articulo) {
                $articulo = Articulo::where('slug', $articuloIdOrSlug)->first();
            }
        } elseif ($request->has('articulo_slug') && $request->articulo_slug) {
            $articulo = Articulo::where('slug', $request->articulo_slug)->first();
        }

        // Si se encontró el artículo, usar su estructura
        if ($articulo) {
            // Verificar que el usuario tenga permisos sobre este artículo
            if ($articulo->autor_id !== $autorId && !auth('nexus_academy')->user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'error' => 'No tienes permisos para subir imágenes a este artículo'
                ], 403);
            }

            // Usar la estructura del artículo específico
            $categoriaPrincipal = trim(explode(',', $articulo->categoria)[0] ?? 'general');
            $categoriaSlug = Str::slug($categoriaPrincipal ?: 'general');
            $tituloSlug = Str::slug($articulo->titulo);
            $imagenesDir = "articulos/{$autorId}/{$categoriaSlug}/{$tituloSlug}/imagenes";
        } else {
            // Para artículos nuevos, usar la categoría y título enviados desde el frontend
            $categoriaPrincipal = $request->input('categoria', 'general');
            $titulo = $request->input('titulo', 'articulo');
            $categoriaSlug = Str::slug($categoriaPrincipal);
            $tituloSlug = Str::slug($titulo);
            $imagenesDir = "articulos/{$autorId}/{$categoriaSlug}/{$tituloSlug}/imagenes";
        }

        // Asegurar que el directorio existe
        Storage::disk('public')->makeDirectory($imagenesDir);

        // Guardar la imagen
        try {
            $imagePath = $request->file('image')->store($imagenesDir, 'public');

            // Retornar la URL pública de la imagen
            $imageUrl = asset('storage/' . $imagePath);

            return response()->json([
                'success' => true,
                'url' => $imageUrl
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al guardar la imagen: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar imagen desde Summernote
     */
    public function deleteImage(Request $request)
    {
        $request->validate([
            'image_url' => 'required|string',
            'articulo_id' => 'nullable|integer|exists:articulos,id',
        ]);

        $autorId = auth('nexus_academy')->id();
        $imageUrl = $request->image_url;

        // Extraer la ruta del archivo desde la URL
        $parsedUrl = parse_url($imageUrl);
        if (!$parsedUrl || !isset($parsedUrl['path'])) {
            return response()->json(['error' => 'URL de imagen inválida'], 400);
        }

        // Remover '/storage/' del path para obtener la ruta relativa
        $relativePath = str_replace('/storage/', '', $parsedUrl['path']);

        // Verificar que la imagen pertenece a la estructura de artículos del usuario
        if (!str_starts_with($relativePath, "articulos/{$autorId}/")) {
            // Si hay un artículo específico, verificar permisos
            if ($request->has('articulo_id') && $request->articulo_id) {
                $articulo = Articulo::findOrFail($request->articulo_id);
                if ($articulo->autor_id !== $autorId && !auth('nexus_academy')->user()->isAdmin()) {
                    return response()->json(['error' => 'No tienes permisos para eliminar esta imagen'], 403);
                }
            } else {
                return response()->json(['error' => 'No tienes permisos para eliminar esta imagen'], 403);
            }
        }

        // Eliminar el archivo físico
        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
            return response()->json(['success' => true, 'message' => 'Imagen eliminada correctamente']);
        } else {
            return response()->json(['error' => 'La imagen no existe'], 404);
        }
    }

    /**
     * Parsear contenido del artículo en secciones
     */
    private function parseContenido(?string $contenido): array
    {
        $contenido = (string) ($contenido ?? '');
        if (trim($contenido) === '') {
            return ['', [], ''];
        }

        // Separar por encabezados: numerados (1. Título), markdown (## Título) y detectar "Conclusión"
        $lines = preg_split('/\r\n|\r|\n/', $contenido);
        $sections = [];
        $currentTitle = null;
        $currentBody = [];
        $introParts = [];
        $inOutro = false;

        foreach ($lines as $line) {
            $trimmed = trim($line);
            $isConclusion = preg_match('/^conclusi[óo]n\s*:?$/i', $trimmed) === 1;
            $isMarkdown = preg_match('/^##\s+(.*)$/', $line, $m1) === 1;
            $isNumbered = !$isMarkdown && preg_match('/^\s*\d+\.\s+(.*)$/', $line, $m2) === 1;

            if ($isConclusion) {
                // Cerrar sección previa si existe
                if ($currentTitle !== null) {
                    $sections[] = [
                        'title' => $currentTitle,
                        'bodyHtml' => trim(implode("\n", $currentBody)),
                        'imagePath' => null,
                    ];
                    $currentTitle = null;
                    $currentBody = [];
                } else {
                    // si no había título, lo acumulado pertenece al intro
                    if (!empty($currentBody)) {
                        $introParts = $currentBody;
                        $currentBody = [];
                    }
                }
                $inOutro = true;
                continue;
            }

            if ($inOutro) {
                $currentBody[] = $line;
                continue;
            }

            if ($isMarkdown || $isNumbered) {
                $title = $isMarkdown ? trim($m1[1]) : trim($m2[1]);
                if ($currentTitle !== null) {
                    $sections[] = [
                        'title' => $currentTitle,
                        'bodyHtml' => trim(implode("\n", $currentBody)),
                        'imagePath' => null,
                    ];
                } elseif (!empty($currentBody)) {
                    $introParts = $currentBody;
                }
                $currentTitle = $title;
                $currentBody = [];
            } else {
                $currentBody[] = $line;
            }
        }

        if ($inOutro) {
            $outroHtml = trim(implode("\n", $currentBody));
        } else {
            $outroHtml = '';
            if ($currentTitle !== null) {
                $sections[] = [
                    'title' => $currentTitle,
                    'bodyHtml' => trim(implode("\n", $currentBody)),
                    'imagePath' => null,
                ];
            } else {
                $introParts = array_merge($introParts, $currentBody);
            }
        }

        $introHtml = trim(implode("\n", $introParts));

        return [$introHtml, $sections, $outroHtml];
    }

    /**
     * Calcular tiempo de lectura estimado
     */
    private function computeReadingTime(?string $contenido): int
    {
        $text = strip_tags((string) ($contenido ?? ''));
        $words = str_word_count($text);
        return max(1, (int) ceil($words / 200));
    }

    /**
     * Eliminar todas las imágenes asociadas a un artículo
     */
    private function deleteArticuloImages(Articulo $articulo)
    {
        // Eliminar imagen principal si existe
        if ($articulo->url_imagen) {
            Storage::disk('public')->delete($articulo->url_imagen);
        }

        // Eliminar la carpeta completa del artículo
        $autorId = (int) $articulo->autor_id;
        $categoriaPrincipal = trim(explode(',', $articulo->categoria)[0] ?? 'general');
        $categoriaSlug = Str::slug($categoriaPrincipal ?: 'general');
        $tituloSlug = Str::slug($articulo->titulo);
        $articuloDir = "articulos/{$autorId}/{$categoriaSlug}/{$tituloSlug}";

        // Eliminar toda la carpeta del artículo (incluye banner/ e imagenes/)
        if (Storage::disk('public')->exists($articuloDir)) {
            Storage::disk('public')->deleteDirectory($articuloDir);
        }

        // También eliminar carpetas temporales si existen
        $temporalDir = "articulos/{$autorId}/temporal/nuevo-articulo";
        if (Storage::disk('public')->exists($temporalDir)) {
            Storage::disk('public')->deleteDirectory($temporalDir);
        }
    }
}

