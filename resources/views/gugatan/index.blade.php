@extends('layouts.app')

@section('title', 'Pilih Jenis Draft Gugatan')

@section('content')
<style>
    .hero-section {
        min-height: calc(100vh - 80px - 100px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1rem;
        background-image: url('{{ asset('2.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(0px);
    }

    .hero-container {
        max-width: 1200px;
        width: 100%;
        position: relative;
        z-index: 1;
    }

    .hero-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .hero-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%);
        border-radius: 50%;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 30px rgba(8, 145, 178, 0.4);
    }

    .hero-icon svg {
        width: 40px;
        height: 40px;
        stroke: white;
        fill: none;
    }

    .hero-title {
        font-size: 2rem;
        font-weight: bold;
        color: #0f172a;
        margin-bottom: 1rem;
        text-shadow: 0 2px 4px rgba(255, 255, 255, 0.8);
    }

    .hero-subtitle {
        font-size: 1.125rem;
        color: #475569;
        max-width: 600px;
        margin: 0 auto;
        text-shadow: 0 1px 2px rgba(255, 255, 255, 0.8);
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .choice-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 1.5rem;
        padding: 2.5rem;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        text-decoration: none;
        display: block;
    }

    .choice-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        background: rgba(255, 255, 255, 0.98);
    }

    .choice-card.blue-card {
        background: linear-gradient(135deg, rgba(239, 246, 255, 0.95) 0%, rgba(219, 234, 254, 0.95) 100%);
    }

    .choice-card.blue-card:hover {
        border-color: #3b82f6;
        background: linear-gradient(135deg, rgba(239, 246, 255, 0.98) 0%, rgba(219, 234, 254, 0.98) 100%);
    }

    .choice-card.amber-card {
        background: linear-gradient(135deg, rgba(255, 251, 235, 0.95) 0%, rgba(254, 243, 199, 0.95) 100%);
    }

    .choice-card.amber-card:hover {
        border-color: #f59e0b;
        background: linear-gradient(135deg, rgba(255, 251, 235, 0.98) 0%, rgba(254, 243, 199, 0.98) 100%);
    }

    .card-icon-wrapper {
        display: flex;
        justify-content: center;
        margin-bottom: 1.5rem;
    }

    .card-icon {
        width: 80px;
        height: 80px;
        border-radius: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
    }

    .choice-card:hover .card-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .blue-card .card-icon {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .amber-card .card-icon {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .card-icon svg {
        width: 40px;
        height: 40px;
        stroke: white;
        fill: none;
    }

    .card-title {
        font-size: 1.5rem;
        font-weight: bold;
        color: #1f2937;
        text-align: center;
        margin-bottom: 1rem;
        transition: color 0.3s ease;
    }

    .blue-card:hover .card-title {
        color: #2563eb;
    }

    .amber-card:hover .card-title {
        color: #d97706;
    }

    .card-description {
        color: #6b7280;
        text-align: center;
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .card-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-weight: 600;
        opacity: 0;
        transform: translateX(-10px);
        transition: all 0.3s ease;
    }

    .blue-card .card-arrow {
        color: #2563eb;
    }

    .amber-card .card-arrow {
        color: #d97706;
    }

    .choice-card:hover .card-arrow {
        opacity: 1;
        transform: translateX(0);
    }

    .card-arrow svg {
        width: 20px;
        height: 20px;
        stroke: currentColor;
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 1.5rem;
        }

        .hero-subtitle {
            font-size: 1rem;
        }

        .choice-card {
            padding: 2rem;
        }

        .card-title {
            font-size: 1.25rem;
        }
    }
</style>

<div class="hero-section">
    <div class="hero-container">
        <!-- Header -->
        <div class="hero-header animate-fade-in">
            <div class="hero-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h2 class="hero-title">Pilih Jenis Draft Gugatan</h2>
            <p class="hero-subtitle">Pilih jenis gugatan yang sesuai dengan kebutuhan Anda</p>
        </div>

        <!-- Cards -->
        <div class="card-grid">
            <!-- Draft dengan Kuasa Hukum -->
            <a href="{{ route('gugatan.create', 'kuasa_hukum') }}" class="choice-card blue-card">
                <div class="card-icon-wrapper">
                    <div class="card-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="card-title">Draft Gugatan dengan Kuasa Hukum</h3>
                <p class="card-description">Untuk gugatan yang diwakili oleh advokat atau kuasa hukum resmi</p>
                <div class="card-arrow">
                    <span>Pilih</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <!-- Draft Perorangan -->
            <a href="{{ route('gugatan.create', 'perorangan') }}" class="choice-card amber-card">
                <div class="card-icon-wrapper">
                    <div class="card-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="card-title">Draft Gugatan Perorangan</h3>
                <p class="card-description">Untuk gugatan yang diajukan langsung oleh penggugat tanpa kuasa hukum</p>
                <div class="card-arrow">
                    <span>Pilih</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection