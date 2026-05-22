@include('errors._error-template', [
    'code' => '505',
    'title' => 'Versión HTTP no soportada',
    'heading' => 'Error 505',
    'message' => 'La versión del protocolo HTTP utilizada en la solicitud no es compatible.',
    'details' => 'Verifique la configuración del navegador o del cliente que realiza la petición.'
])