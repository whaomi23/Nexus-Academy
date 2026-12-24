<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\NexusAcademyContact;

class NexusAcademyWhatsAppController extends Controller
{
    /**
     * Mostrar formulario de envío de WhatsApp
     */
    public function show($contacto)
    {
        $contacto = NexusAcademyContact::findOrFail($contacto);
        
        $templates = $this->getMessageTemplates();
        
        return view('NexusAcademy.admin.dashboard.contactos-solicitudes.send-whatsapp', [
            'contacto' => $contacto,
            'templates' => $templates,
        ]);
    }

    /**
     * Enviar mensaje de WhatsApp
     */
    public function send(Request $request, $contacto)
    {
        $validated = $request->validate([
            'mensaje' => ['required', 'string', 'max:1000'],
            'template' => ['nullable', 'string'],
        ]);

        $contacto = NexusAcademyContact::findOrFail($contacto);
        
        $phoneNumber = $this->formatPhoneNumber($contacto->telefono);
        $message = $this->prepareMessage($validated['mensaje'], $contacto, $validated['template'] ?? null);
        
        $result = $this->sendWhatsAppMessage($phoneNumber, $message);
        
        if ($result['success']) {
            // Marcar como contactado
            $contacto->update([
                'status' => 'contactado',
                'contacted_at' => now(),
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Mensaje de WhatsApp enviado correctamente']);
        }

        return back()->with('success', 'Mensaje de WhatsApp enviado correctamente');
    }

    /**
     * Formatear número de teléfono
     */
    private function formatPhoneNumber($phone)
    {
        // Eliminar caracteres no numéricos
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Agregar código de país si no lo tiene (asumiendo México)
        if (strlen($phone) === 10) {
            $phone = '52' . $phone;
        }
        
        return $phone;
    }

    /**
     * Preparar mensaje según plantilla
     */
    private function prepareMessage($message, $contacto, $template = null)
    {
        if ($template) {
            $templates = $this->getMessageTemplates();
            if (isset($templates[$template])) {
                $message = $templates[$template];
            }
        }

        // Reemplazar variables en el mensaje
        $message = str_replace('{nombre}', $contacto->nombre ?? 'Cliente', $message);
        $message = str_replace('{asunto}', $contacto->asunto ?? '', $message);
        
        return $message;
    }

    /**
     * Obtener plantillas de mensajes
     */
    private function getMessageTemplates()
    {
        return [
            'bienvenida' => '¡Hola {nombre}! Gracias por contactarnos. Nos pondremos en contacto contigo pronto.',
            'seguimiento' => 'Hola {nombre}, queríamos hacer seguimiento a tu consulta sobre {asunto}. ¿Hay algo más en lo que podamos ayudarte?',
            'resolucion' => 'Hola {nombre}, hemos resuelto tu consulta sobre {asunto}. ¿Hay algo más en lo que podamos ayudarte?',
        ];
    }

    /**
     * Enviar mensaje usando WhatsApp Business API
     */
    private function sendWhatsAppMessage($phoneNumber, $message)
    {
        // TODO: Implementar integración con WhatsApp Business API
        // Ejemplo usando Meta WhatsApp Business API
        /*
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('WHATSAPP_API_TOKEN'),
            'Content-Type' => 'application/json',
        ])->post('https://graph.facebook.com/v18.0/' . env('WHATSAPP_PHONE_NUMBER_ID') . '/messages', [
            'messaging_product' => 'whatsapp',
            'to' => $phoneNumber,
            'type' => 'text',
            'text' => [
                'body' => $message,
            ],
        ]);

        return [
            'success' => $response->successful(),
            'response' => $response->json(),
        ];
        */

        // Placeholder
        return [
            'success' => true,
            'message' => 'Mensaje enviado (implementación pendiente)',
        ];
    }
}

