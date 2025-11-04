<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Articulo;

class MarketingController extends Controller
{
    /**
     * Obtener categorías predefinidas
     */
    public function getCategorias()
    {
        return [
            'educacion' => 'Educación',
            'tecnologia' => 'Tecnología',
            'noticias' => 'Noticias',
            'tutoriales' => 'Tutoriales',
            'recursos' => 'Recursos',
        ];
    }

    /**
     * Mostrar catálogo de artículos de KIBI
     */
    public function catalogo(Request $request)
    {
        $articulos = Articulo::query();

        if ($request->filled('categoria')) {
            $articulos->where('categoria', $request->categoria);
        }

        if ($request->filled('search')) {
            $articulos->where(function($q) use ($request) {
                $q->where('titulo', 'like', '%' . $request->search . '%')
                  ->orWhere('contenido', 'like', '%' . $request->search . '%');
            });
        }

        $articulos = $articulos->where('publicado', true)
                                ->latest()
                                ->paginate(12);

        return view('KIBI.articulos.catalogo', [
            'articulos' => $articulos,
            'categorias' => $this->getCategorias(),
        ]);
    }

    /**
     * Mostrar un artículo específico
     */
    public function ver($articulo)
    {
        $articulo = Articulo::where('slug', $articulo)->firstOrFail();

        return view('KIBI.articulos.ver', [
            'articulo' => $articulo,
        ]);
    }

    /**
     * Mostrar página de administración de artículos
     */
    public function adminIndex(Request $request)
    {
        $articulos = Articulo::query();

        if ($request->filled('categoria')) {
            $articulos->where('categoria', $request->categoria);
        }

        if ($request->filled('search')) {
            $articulos->where(function($q) use ($request) {
                $q->where('titulo', 'like', '%' . $request->search . '%')
                  ->orWhere('contenido', 'like', '%' . $request->search . '%');
            });
        }

        $articulos = $articulos->latest()->paginate(15);

        return view('KIBI.admin.articulos.index', [
            'articulos' => $articulos,
            'categorias' => $this->getCategorias(),
        ]);
    }

    /**
     * Crear un nuevo artículo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:articulos'],
            'categoria' => ['required', 'string'],
            'contenido' => ['required', 'string'],
            'imagen_portada' => ['nullable', 'image', 'max:2048'],
            'publicado' => ['boolean'],
        ]);

        if ($request->hasFile('imagen_portada')) {
            $validated['imagen_portada'] = $request->file('imagen_portada')->store('articulos', 'public');
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['titulo']);
        }

        $validated['tiempo_lectura'] = $this->calcularTiempoLectura($validated['contenido']);
        $validated['autor_id'] = auth('kibi')->id();

        $articulo = Articulo::create($validated);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Artículo creado correctamente']);
        }

        return redirect()->route('kibi.articulos.admin')
            ->with('success', 'Artículo creado correctamente');
    }

    /**
     * Obtener datos de un artículo para edición
     */
    public function edit($articulo)
    {
        $articulo = Articulo::findOrFail($articulo);

        return view('KIBI.admin.articulos.edit', [
            'articulo' => $articulo,
            'categorias' => $this->getCategorias(),
        ]);
    }

    /**
     * Actualizar un artículo
     */
    public function update(Request $request, $articulo)
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:articulos,slug,' . $articulo],
            'categoria' => ['required', 'string'],
            'contenido' => ['required', 'string'],
            'imagen_portada' => ['nullable', 'image', 'max:2048'],
            'publicado' => ['boolean'],
        ]);

        $articulo = Articulo::findOrFail($articulo);

        if ($request->hasFile('imagen_portada')) {
            if ($articulo->imagen_portada) {
                Storage::disk('public')->delete($articulo->imagen_portada);
            }
            $validated['imagen_portada'] = $request->file('imagen_portada')->store('articulos', 'public');
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['titulo']);
        }

        $validated['tiempo_lectura'] = $this->calcularTiempoLectura($validated['contenido']);

        $articulo->update($validated);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Artículo actualizado correctamente']);
        }

        return back()->with('success', 'Artículo actualizado correctamente');
    }

    /**
     * Eliminar un artículo
     */
    public function destroy($articulo)
    {
        $articulo = Articulo::findOrFail($articulo);

        if ($articulo->imagen_portada) {
            Storage::disk('public')->delete($articulo->imagen_portada);
        }

        $articulo->delete();

        return back()->with('success', 'Artículo eliminado correctamente');
    }

    /**
     * Subir imagen desde Summernote
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'max:2048'],
        ]);

        $path = $request->file('image')->store('articulos', 'public');
        $url = asset('storage/' . $path);

        return response()->json([
            'url' => $url,
        ]);
    }

    /**
     * Eliminar imagen desde Summernote
     */
    public function deleteImage(Request $request)
    {
        $request->validate([
            'url' => ['required', 'string'],
        ]);

        $path = str_replace(asset('storage/'), '', $request->url);

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Calcular tiempo de lectura estimado
     */
    private function calcularTiempoLectura($contenido)
    {
        // Eliminar HTML y contar palabras
        $texto = strip_tags($contenido);
        $palabras = str_word_count($texto);

        // Promedio de lectura: 200 palabras por minuto
        $minutos = ceil($palabras / 200);

        return max(1, $minutos); // Mínimo 1 minuto
    }
}

