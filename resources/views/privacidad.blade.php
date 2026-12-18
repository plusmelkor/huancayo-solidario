@extends('layouts.app')

@section('titulo', 'Privacidad')

@section('contenido')
<div class="row justify-content-center">
    <article class="col-lg-9">
        <h1 class="h3">Política de privacidad y tratamiento de datos personales</h1>
        <p class="text-muted">Conforme a la Ley N.º 29733, Ley de Protección de Datos Personales, y su Reglamento.</p>

        <h2 class="h5 mt-4">1. Qué datos pedimos</h2>
        <p>Nombre, correo electrónico y, de forma opcional, celular, distrito y habilidades. A las organizaciones se les pide
            además su nombre, tipo, descripción y, si tienen, su RUC. No pedimos DNI, dirección de domicilio ni datos de salud.</p>

        <h2 class="h5 mt-4">2. Para qué los usamos</h2>
        <p>Únicamente para coordinar actividades de voluntariado: postular, recibir la respuesta de la organización,
            registrar la asistencia y emitir constancias. No vendemos ni cedemos datos a terceros ni los usamos con fines publicitarios.</p>

        <h2 class="h5 mt-4">3. Quién los ve</h2>
        <ul>
            <li>El público solo ve las actividades y los datos institucionales de las organizaciones verificadas.</li>
            <li>Una organización ve el nombre de quien postula a sus actividades; el correo y el celular solo cuando acepta la postulación.</li>
            <li>La verificación pública de constancias muestra solo lo que ya figura en la constancia.</li>
        </ul>

        <h2 class="h5 mt-4">4. Tus derechos</h2>
        <p>Puedes acceder a tus datos y rectificarlos desde «Mis datos». Para cancelar tu cuenta u oponerte al tratamiento,
            escribe al administrador del sistema.</p>

        <h2 class="h5 mt-4">5. Seguridad</h2>
        <p>Las contraseñas se guardan cifradas, las sesiones se protegen contra falsificación de solicitudes (CSRF) y el acceso
            a cada panel depende del rol del usuario.</p>

        <p class="small text-muted mt-4">Proyecto académico. Las organizaciones y personas de los datos de demostración son ficticias.</p>
    </article>
</div>
@endsection
