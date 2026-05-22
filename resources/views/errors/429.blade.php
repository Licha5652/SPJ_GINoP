@include('errors._error-template', [
    'code' => '429',
    'title' => 'Demasiadas solicitudes',
    'heading' => 'Error 429',
    'message' => 'Se detectaron demasiados intentos en un período corto de tiempo.',
    'details' => 'Espere unos instantes antes de volver a intentarlo.'
])