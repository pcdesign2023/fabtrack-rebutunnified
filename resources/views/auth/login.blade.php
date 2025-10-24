@extends('layouts.master2')

@section('title')
    PC Design - Gestion De Production
@stop

@section('css')
    <!-- Sidemenu-respoansive-tabs css -->
    <link href="{{URL::asset('assets/plugins/sidemenu-responsive-tabs/css/sidemenu-responsive-tabs.css')}}" rel="stylesheet">
    
    <style>
        .login-container {
            min-height: 100vh;
            position: relative;
        }
        
        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
        }
        
        .brand-section {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .brand-logo {
            width: 100px;
            height: auto;
            margin-bottom: 1rem;
        }
        
        .brand-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 0.5rem;
        }
        
        .brand-subtitle {
            color: #6b7280;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .form-group {
            margin-bottom: 1.25rem;
        }
        
        .form-group label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            display: block;
            font-size: 0.9rem;
        }
        
        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            width: 100%;
        }
        
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }
        
        .form-control.is-invalid {
            border-color: #ef4444;
        }
        
        .invalid-feedback {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .remember-section {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            padding-left: 1rem;
        }
        
        .form-check-input {
            margin-right: 0.75rem;
            accent-color: #3b82f6;
            margin-left: 0;
            transform: scale(1.1);
        }
        
        .form-check-label {
            color: #374151;
            font-weight: 500;
            cursor: pointer;
        }
        
        .btn-login {
            background: #3b82f6;
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: background-color 0.3s ease;
            cursor: pointer;
        }
        
        .btn-login:hover {
            background: #2563eb;
        }
        
        .right-section {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }
        
        .right-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.1);
            opacity: 0.3;
        }
        
        .illustration-container {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        
        .main-illustration {
            max-width: 70%;
            height: auto;
            margin-bottom: 2rem;
        }
        
        .feature-list {
            position: relative;
            z-index: 2;
            color: white;
            margin-top: 3rem;
            padding: 0 1rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            font-weight: 500;
            color: white;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 1rem 1.25rem;
            transition: all 0.4s ease;
            animation: slideInLeft 0.6s ease-out;
            position: relative;
            overflow: hidden;
        }
        
        .feature-item:nth-child(1) { animation-delay: 0.2s; }
        .feature-item:nth-child(2) { animation-delay: 0.4s; }
        .feature-item:nth-child(3) { animation-delay: 0.6s; }
        
        .feature-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.6s;
        }
        
        .feature-item:hover {
            transform: translateX(10px);
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .feature-item:hover::before {
            left: 100%;
        }
        
        .feature-icon {
            width: 40px;
            height: 40px;
            background: white;
            color: #3b82f6;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .feature-item:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 6px 20px rgba(255, 255, 255, 0.2);
        }
        
        .feature-text {
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        
        /* Animations d'entrée */
        @keyframes slideInLeft {
            0% {
                opacity: 0;
                transform: translateX(-50px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Animation de pulsation pour les icônes */
        .feature-icon::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-radius: 12px;
            transform: translate(-50%, -50%) scale(0);
            animation: iconPulse 3s ease-in-out infinite;
        }
        
        @keyframes iconPulse {
            0%, 100% { 
                transform: translate(-50%, -50%) scale(0);
                opacity: 1;
            }
            50% { 
                transform: translate(-50%, -50%) scale(1.3);
                opacity: 0;
            }
        }
        
        .welcome-text {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .welcome-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: white;
        }
        
        .welcome-subtitle {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
        }
        
        /* Logo FabTrack animé */
        .fabtrack-logo {
            margin: 2rem 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .logo-circle {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            position: relative;
            min-width: 280px;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            animation: logoFloat 4s ease-in-out infinite;
        }
        
        .logo-icon {
            position: relative;
            margin-bottom: 1rem;
        }
        
        .gear {
            font-size: 2rem;
            position: absolute;
            animation: rotate 4s linear infinite;
        }
        
        .gear-1 {
            top: -10px;
            left: -15px;
            animation-direction: normal;
        }
        
        .gear-2 {
            top: -10px;
            right: -15px;
            animation-direction: reverse;
            animation-duration: 3s;
        }
        
        .production-dots {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin: 1rem 0;
        }
        
        .dot {
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }
        
        .dot-1 { animation-delay: 0s; }
        .dot-2 { animation-delay: 0.3s; }
        .dot-3 { animation-delay: 0.6s; }
        
        .logo-text {
            color: white;
        }
        
        .brand-name {
            font-size: 2.2rem;
            font-weight: 800;
            margin: 0.5rem 0;
            background: linear-gradient(45deg, #ffffff, #e0e7ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .brand-tagline {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
            font-weight: 500;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            padding-top: 0.5rem;
        }
        
        /* Animations */
        @keyframes logoFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes pulse {
            0%, 100% { 
                opacity: 0.4; 
                transform: scale(1);
            }
            50% { 
                opacity: 1; 
                transform: scale(1.2);
            }
        }
        
        @media (max-width: 768px) {
            .login-card {
                padding: 2rem;
                margin: 1rem;
            }
            
            .brand-title {
                font-size: 1.5rem;
            }
            
            .right-section {
                padding: 1rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="login-container">
        <div class="container-fluid h-100">
            <div class="row h-100 no-gutters">
                <!-- Formulaire de connexion -->
                <div class="col-md-8 col-lg-7 col-xl-7 d-flex align-items-center justify-content-center p-4" style="background: white; min-height: 100vh;">
                    <div class="login-card">
                        <div class="brand-section">
                            <img src="https://www.dreamjob.ma/wp-content/uploads/2021/11/PC-Design-Perfumes-Emploi-Recrutement.png" 
                                 alt="PC Design Logo" class="brand-logo">
                            <h1 class="brand-title">PC Design</h1>
                            <p class="brand-subtitle">Gestion de Production de Parfums</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="form-group">
                                <label for="name">Nom d'utilisateur/email</label>
                                <input id="name" 
                                       type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required 
                                       autocomplete="name" 
                                       autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Mot de passe</label>
                                <input id="password" 
                                       type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       name="password" 
                                       required 
                                       autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="remember-section">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="remember" 
                                       id="remember" 
                                       {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    {{ __('Remember me') }}
                                </label>
                            </div>

                            <button type="submit" class="btn-login">
                                {{ __('Se connecter') }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Section illustration -->
                <div class="col-md-4 col-lg-5 col-xl-5 d-none d-md-flex right-section">
                    <div class="illustration-container">
                        <div class="welcome-text">
                            <h2 class="welcome-title">Bienvenue</h2>
                            <p class="welcome-subtitle">Système de gestion de production</p>
                        </div>
                        
                        <!-- Logo FabTrack animé -->
                        <div class="fabtrack-logo">
                            <div class="logo-circle">
                                <div class="logo-icon">
                                    <div class="gear gear-1">⚙️</div>
                                    <div class="gear gear-2">⚙️</div>
                                    <div class="production-dots">
                                        <div class="dot dot-1"></div>
                                        <div class="dot dot-2"></div>
                                        <div class="dot dot-3"></div>
                                    </div>
                                </div>
                                <div class="logo-text">
                                    <h3 class="brand-name">FabTrack</h3>
                                    <p class="brand-tagline">Suivez, Analysez, Optimisez</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-icon">📊</div>
                                <span class="feature-text">Suivi de production en temps réel</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">🏭</div>
                                <span class="feature-text">Gestion des commandes et stocks</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">📦</div>
                                <span class="feature-text">Contrôle qualité et traçabilité</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
@endsection