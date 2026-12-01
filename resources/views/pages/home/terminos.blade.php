@extends('layouts.landing')

@section('title', 'Términos de uso | Prácticas Profesionales CUCSH')

@section('content')
  @include('pages.home.partials.legal-estilos')

  <div class="hero">
    <h1>Términos de uso</h1>
    <p>Reglas para usar el Sistema de Prácticas Profesionales del CUCSH</p>
  </div>

  <main class="legal-wrap">
    <p class="legal-meta">Última actualización: 30 de noviembre de 2026</p>

    <h2>1. Para qué sirve el sistema</h2>
    <p>La plataforma gestiona las prácticas profesionales y los convenios de vinculación del Centro Universitario de
      Ciencias Sociales y Humanidades (CUCSH) de la Universidad de Guadalajara. Estos términos solo regulan el uso del
      sistema; no sustituyen la normatividad universitaria ni los convenios firmados.</p>

    <h2>2. Quién puede usarlo</h2>
    <ul>
      <li><strong>Alumnos</strong> del CUCSH, con su código de alumno y su carrera.</li>
      <li><strong>Organizaciones</strong> que solicitan o tienen un convenio, a través de su persona de contacto.</li>
      <li><strong>Personal universitario</strong>, cuyas cuentas crea la Coordinación.</li>
    </ul>

    <h2>3. Tu cuenta y tus credenciales</h2>
    <ul>
      <li>Tu cuenta y tu contraseña son personales e intransferibles: no las compartas.</li>
      <li>Si sospechas que alguien más usa tu cuenta, cambia tu contraseña y avisa a la Coordinación.</li>
      <li>Mantén tus datos verdaderos y actualizados.</li>
      <li>La Coordinación puede desactivar una cuenta que se use de forma indebida.</li>
      <li>Las acciones en el sistema quedan registradas en una bitácora para dar seguimiento a cada trámite.</li>
    </ul>

    <h2>4. Veracidad de documentos y datos</h2>
    <ul>
      <li>Eres responsable de que los documentos que subes sean auténticos, legibles y en el formato pedido.</li>
      <li>Un documento que no cumple se devuelve para corregirlo; lo validado ya no se cambia.</li>
      <li>Presentar documentos o datos falsos o alterados cancela el trámite y puede dar lugar a las medidas que prevea
        la normatividad universitaria.</li>
    </ul>

    <h2>5. Uso adecuado</h2>
    <ul>
      <li>No suplantes a otra persona ni intentes ver información de otros usuarios.</li>
      <li>No subas contenido ilícito, malicioso o ajeno al trámite.</li>
      <li>No intentes alterar el funcionamiento del sistema.</li>
    </ul>

    <h2>6. Trámites y plazos</h2>
    <ul>
      <li>Cada trámite avanza por pasos y lo resuelve la instancia que corresponde (Coordinación, Vinculación, Unidad
        Jurídica, Rectoría).</li>
      <li>Enviar una solicitud no garantiza su aprobación.</li>
      <li>Los plazos que se muestran son estimados y pueden variar.</li>
    </ul>

    <h2>7. Disponibilidad</h2>
    <p>Procuramos que el sistema esté disponible, pero puede interrumpirse por mantenimiento o causas ajenas.</p>

    <h2>8. Protección de datos personales</h2>
    <p>El tratamiento de tus datos personales se rige por el
      <a href="{{ config('practicas.udg.aviso_integral') }}" target="_blank" rel="noopener noreferrer">Aviso de Privacidad
        Integral de la Universidad de Guadalajara</a>, a cargo de la Coordinación de Transparencia y Archivo General
      (CTAG). Para ejercer tus derechos de acceso, rectificación, cancelación u oposición (ARCO), usa la
      <a href="{{ config('practicas.udg.derechos_arco') }}" target="_blank" rel="noopener noreferrer">solicitud de
        protección de datos de la CTAG</a>.</p>

    <h2>9. Cambios</h2>
    <p>Estos términos pueden actualizarse. La versión vigente es la publicada en esta página, con su fecha.</p>

    <h2>10. Contacto</h2>
    <p>Para dudas sobre el uso del sistema escribe a <a
        href="{{ App\Support\Correo::gmail(config('practicas.contacto.correo')) }}" target="_blank" rel="noopener">{{ config('practicas.contacto.correo') }}</a> o visita la
      <a href="{{ route('contacto') }}">página de contacto</a>.</p>

    <div class="legal-nav">
      <a href="{{ config('practicas.udg.aviso_integral') }}" target="_blank" rel="noopener noreferrer">Aviso de Privacidad Integral (UdeG)</a>
      <a href="{{ route('inicio') }}">Volver al inicio</a>
    </div>
  </main>
@endsection
