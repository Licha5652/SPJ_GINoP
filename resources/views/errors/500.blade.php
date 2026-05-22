@include('errors._error-template', [
    'code' => '500',
    'title' => 'Error interno del servidor',
    'heading' => 'Error 500',
    'message' => 'Ocurrió un problema interno al procesar la solicitud.',
    'details' => 'El incidente puede haber sido temporal. Si persiste, informe al área técnica.'
])