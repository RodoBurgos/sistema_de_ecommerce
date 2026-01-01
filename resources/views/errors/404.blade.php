@extends('layouts.web')

@section('content')
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0" _msttexthash="15808" _msthash="286">404</h1>
      </div>
    </div>

    <section id="error-404" class="error-404 section">

      <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">

        <div class="text-center">
          <div class="error-icon mb-4 aos-init aos-animate" data-aos="zoom-in" data-aos-delay="200">
            <i class="bi bi-exclamation-circle"></i>
          </div>

          <h1 class="error-code mb-4 aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">404</h1>

          <h2 class="error-title mb-3 aos-init aos-animate" data-aos="fade-up" data-aos-delay="400">¡Ups! Página No encontrada</h2>

          <p class="error-text mb-4 aos-init aos-animate" data-aos="fade-up" data-aos-delay="500">
            La página que buscas puede haber sido eliminada, que se haya cambiado su nombre o que esté temporalmente inaccesible.
          </p>

          <div class="error-action aos-init aos-animate" data-aos="fade-up" data-aos-delay="700">
            <a href="{{url('/')}}" class="btn btn-primary">Volver al inicio</a>
          </div>
        </div>

      </div>

    </section>
@endsection