@include('errors._error-template', [
    'code' => '403',
    'title' => 'Acceso denegado',
    'heading' => 'Error 403',
    'message' => 'No posee permisos suficientes para acceder a esta sección del sistema.',
    'details' => 'Si considera que se trata de un error, comuníquese con el administrador del sistema.'
])