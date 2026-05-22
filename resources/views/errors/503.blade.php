@include('errors._error-template', [
    'code' => '503',
    'title' => 'Sistema en mantenimiento',
    'heading' => 'Mantenimiento programado',
    'message' => 'El sistema se encuentra temporalmente fuera de servicio por tareas de mantenimiento.',
    'details' => 'Estamos realizando tareas de actualización y mejora. Intente nuevamente en unos minutos.'
])