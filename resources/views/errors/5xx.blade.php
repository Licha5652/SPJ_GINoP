@include('errors._error-template', [
    'code' => '5XX',
    'title' => 'Error del servidor',
    'heading' => 'Error del sistema',
    'message' => 'Se produjo un error inesperado en el servidor.',
    'details' => 'Por favor, intente nuevamente más tarde.'
])