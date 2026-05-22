@include('errors._error-template', [
    'code' => '4XX',
    'title' => 'Error de solicitud',
    'heading' => 'Error del cliente',
    'message' => 'La solicitud enviada no pudo ser procesada correctamente.',
    'details' => 'Revise los datos ingresados o intente nuevamente.'
])