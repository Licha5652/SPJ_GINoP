@include('errors._error-template', [
    'code' => '401',
    'title' => 'No autorizado',
    'heading' => 'Error 401',
    'message' => 'Debe autenticarse correctamente para acceder a este recurso.',
    'details' => 'Inicie sesión nuevamente para continuar.'
])