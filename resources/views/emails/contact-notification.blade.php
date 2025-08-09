<p>Nuevo mensaje desde el formulario de contacto:</p>

<ul>
    <li><strong>Nombre:</strong> {{ $data['nombre'] }}</li>
    <li><strong>Email:</strong> {{ $data['email'] }}</li>
    <li><strong>Empresa:</strong> {{ $data['empresa'] ?? 'No especificada' }}</li>
</ul>

<p><strong>Mensaje:</strong></p>
<p>{{ $data['mensaje'] }}</p>
