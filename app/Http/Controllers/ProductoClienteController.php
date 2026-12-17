<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\GestionaArchivos;
use App\Models\ProductoCliente;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;

class ProductoClienteController extends Controller
{
    use GestionaArchivos;

    /** Cada video es un archivo subido o un link de YouTube (según 'fuente'); la miniatura es opcional en los dos */
    private const VIDEOS = ['titulo' => 'string', 'fuente' => 'string', 'youtube' => 'string', 'archivo' => 'video', 'miniatura' => 'imagen'];
    private const DOCUMENTOS = ['titulo' => 'string', 'tipo' => 'string', 'archivo' => 'archivo'];

    public function index()
    {
        $items = ProductoCliente::orderBy('orden')->orderBy('nombre')->get();

        return view('content.admin.producto-cliente', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        return view('content.admin.producto-cliente-creador', [
            'item' => new ProductoCliente(),
        ]);
    }

    public function store(Request $request)
    {
        $this->validar($request);

        $item = new ProductoCliente();
        $this->completar($item, $request);
        $item->save();

        return redirect()->route('adm.producto-cliente')
            ->with('success', 'Producto creado correctamente.');
    }

    public function show($id)
    {
        return view('content.admin.producto-cliente-editor', [
            'item' => ProductoCliente::findOrFail($id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validar($request);

        $item = ProductoCliente::findOrFail($id);
        $this->completar($item, $request);
        $item->save();

        return redirect()->route('adm.producto-cliente')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy($id)
    {
        $item = ProductoCliente::findOrFail($id);
        $this->borrarArchivosDe($item, ['foto'], ['videos' => self::VIDEOS, 'documentos' => self::DOCUMENTOS]);
        $item->delete();

        return redirect()->route('adm.producto-cliente')
            ->with('success', 'Producto eliminado correctamente.');
    }

    public function switch($id)
    {
        $item = ProductoCliente::findOrFail($id);
        $item->active = !$item->active;
        $item->save();

        return redirect()->route('adm.producto-cliente')
            ->with('success', 'Estado actualizado correctamente.');
    }

    public function reordenar(Request $request)
    {
        foreach ($request->orden as $fila) {
            ProductoCliente::where('id', $fila['id'])->update(['orden' => $fila['orden']]);
        }

        return response()->json(['success' => true]);
    }

    private function validar(Request $request): void
    {
        $validador = Validator::make($request->all(), [
            'orden' => 'nullable|string|max:20',
            'nombre' => 'required|string|max:255',
            'foto' => 'nullable|image|max:5120',
            'descripcion' => 'nullable|string|max:2000',
            'modelos' => 'nullable|string|max:255',
            'videos.*.titulo' => 'nullable|string|max:255',
            'videos.*.fuente' => 'nullable|in:archivo,youtube',
            'videos.*.youtube' => 'nullable|string|max:255',
            'videos.*.archivo' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:204800',
            'videos.*.miniatura' => 'nullable|image|max:5120',
            'documentos.*.titulo' => 'nullable|string|max:255',
            'documentos.*.tipo' => 'nullable|string|max:60',
            'documentos.*.archivo' => 'nullable|file|max:20480',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'videos.*.archivo.mimetypes' => 'Los videos tienen que ser MP4, WebM o MOV.',
            'videos.*.archivo.max' => 'Cada video puede pesar hasta 200 MB.',
            'foto.max' => 'La foto puede pesar hasta 5 MB.',
            'videos.*.miniatura.max' => 'Cada miniatura puede pesar hasta 5 MB.',
            'documentos.*.archivo.max' => 'Cada archivo puede pesar hasta 20 MB.',
        ]);

        // Video de YouTube: el link tiene que ser válido y no se puede subir un archivo en la misma fila
        $validador->after(function ($validador) use ($request) {
            foreach (array_values($request->input('videos', [])) as $n => $video) {
                if (ProductoCliente::fuenteDe($video) !== 'youtube') {
                    continue;
                }
                $i = array_keys($request->input('videos', []))[$n];
                $numero = $n + 1;

                if (!ProductoCliente::youtubeId($video['youtube'] ?? null)) {
                    $validador->errors()->add("videos.$i.youtube", "Video $numero: pegá un link de YouTube válido (por ejemplo https://www.youtube.com/watch?v=...).");
                }
                if ($request->file("videos.$i.archivo") instanceof UploadedFile) {
                    $validador->errors()->add("videos.$i.archivo", "Video $numero: si usás un link de YouTube no podés subir también un archivo de video.");
                }
            }
        });

        $validador->validate();
    }

    private function completar(ProductoCliente $item, Request $request): void
    {
        $item->orden = $request->input('orden');
        $item->nombre = $request->input('nombre');
        $item->foto = $this->procesarArchivo($request, 'foto', $item->foto, 'area-clientes/lineas');
        $item->descripcion = $request->input('descripcion');
        $item->modelos = $request->input('modelos');
        $item->videos = $this->limpiarFuentes($this->procesarLista($request, 'videos', self::VIDEOS, $item->videos, 'area-clientes/videos'));
        $item->documentos = $this->procesarLista($request, 'documentos', self::DOCUMENTOS, $item->documentos, 'area-clientes/documentos');
    }

    /** Deja en cada video solo su fuente: si es de YouTube se borra el archivo que tuviera, y viceversa */
    private function limpiarFuentes(array $videos): array
    {
        foreach ($videos as &$video) {
            $video['fuente'] = ProductoCliente::fuenteDe($video);

            if ($video['fuente'] === 'youtube') {
                $this->borrarArchivo($video['archivo'] ?? null);
                $video['archivo'] = null;
                $video['youtube'] = trim($video['youtube'] ?? '');
            } else {
                $video['youtube'] = null;
            }
        }

        return $videos;
    }
}
