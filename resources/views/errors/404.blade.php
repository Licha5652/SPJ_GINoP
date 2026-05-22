@include('errors._error-template', [
    'code' => '404',
    'title' => 'Página no encontrada',
    'heading' => 'Error 404',
    'message' => 'La página o el recurso solicitado no existe o fue movido.',
    'details' => 'Verifique la dirección ingresada o regrese al panel principal.'
])