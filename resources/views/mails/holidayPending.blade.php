<h1>SOLICITUD DE VACACIONES</h1>

<p>
    El usuario {{ $data['name'] ?? '' }}
    con correo {{ $data['email'] ?? '' }}
    ha solicitado el siguiente día de vacaciones
</p>

<p>
    <strong>{{ $data['day'] ?? '' }}</strong>
</p>
