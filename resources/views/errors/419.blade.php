@include('errors._error-template', [
    'code' => '419',
    'title' => 'Sesión expirada',
    'heading' => 'Error 419',
    'message' => 'La sesión o el formulario expiró antes de completar la operación.',
    'details' => 'Por favor, vuelva a cargar la página e intente nuevamente.'
])