@extends('layouts.web')

@section('content')
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Ajuste de mi cuenta</h1>
        </div>
    </div>

    <section id="account" class="account section">

        <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">

            <!-- Mobile Menu Toggle -->
            <div class="mobile-menu d-lg-none mb-4">
                <button class="mobile-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#profileMenu">
                    <i class="bi bi-grid"></i>
                    <span>Menu</span>
                </button>
            </div>

            <div class="row g-4">
                <!-- Profile Menu -->
                <div class="col-lg-3">
                    <div class="profile-menu collapse d-lg-block" id="profileMenu">
                        <!-- User Info -->
                        <div class="user-info aos-init aos-animate" data-aos="fade-right">
                            <div class="user-avatar">
                                <img src="{{ asset('storage/' . $ajuste->logo_tipo) }}" alt="Profile" loading="lazy">
                                <span class="status-badge"><i class="bi bi-shield-check"></i></span>
                            </div>
                            <h4>{{ Auth::user()->nombre . ' ' . Auth::user()->apellido }}</h4>
                            <div class="user-status">
                                <i class="bi bi-award"></i>
                                <span>{{ Auth::user()->roles()->pluck('name')->implode(', ') }}</span>
                            </div>
                        </div>

                        <!-- Navigation Menu -->
                        <nav class="menu-nav">
                            <ul class="nav flex-column" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#orders" aria-selected="true"
                                        role="tab">
                                        <i class="bi bi-gear"></i>
                                        <span>Ajuste</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="col-lg-9">
                    <div class="content-area">
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="settings" role="tabpanel">
                                <div class="section-header aos-init aos-animate" data-aos="fade-up">
                                    <h2>Ajuste de mi cuenta</h2>
                                </div>

                                <div class="settings-content">
                                    <!-- Personal Information -->
                                    <div class="settings-section aos-init aos-animate" data-aos="fade-up">
                                        <h3>Información personal</h3>
                                        <form class="settings-form" action="{{url('/ajustes/actualizar_informacion')}}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="firstName" class="form-label">Nombre del usuario</label>
                                                    <input type="text" class="form-control" name="nombre" id="firstName" value="{{ Auth::user()->nombre }}">
                                                    @error('nombre')
                                                        <small style="color: red">{{$message}}</small>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="lastName" class="form-label">Apellido del usuario</label>
                                                    <input type="text" class="form-control" name="apellido" id="lastName" value="{{ Auth::user()->apellido }}">
                                                    @error('apellido')
                                                        <small style="color: red">{{$message}}</small>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="email" class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="email" id="email" value="{{ Auth::user()->email }}">
                                                    @error('email')
                                                        <small style="color: red">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-buttons">
                                                <button type="submit" class="btn-save">Guardar cambios</button>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- Security Settings -->
                                    <div class="settings-section aos-init aos-animate" data-aos="fade-up"
                                        data-aos-delay="200">
                                        <h3>Seguridad</h3>
                                        <form class="settings-form" action="{{url('/ajustes/actualizar_password')}}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="row g-3">
                                                <div class="col-md-12">
                                                    <label for="currentPassword" class="form-label">Contraseña actual</label>
                                                    <input type="password" class="form-control" name="current_password" id="currentPassword">
                                                    @error('current_password')
                                                        <small style="color: red">{{$message}}</small>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="newPassword" class="form-label">Nueva contraseña</label>
                                                    <input type="password" class="form-control" name="password" id="newPassword">
                                                    @error('password')
                                                        <small style="color: red">{{$message}}</small>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="confirmPassword" class="form-label">Confirmación de la contraseña</label>
                                                    <input type="password" class="form-control" name="password_confirmation" id="confirmPassword">
                                                    @error('password_confirmation')
                                                        <small style="color: red">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-buttons">
                                                <button type="submit" class="btn-save">Actualizar contraseña</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection
