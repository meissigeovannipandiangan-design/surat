<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PTUN Batam - @yield('title')</title>
    
    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    color: #1f2937;
    line-height: 1.6;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* ============================================
   NAVBAR - MODERN FLOATING STYLE
   ============================================ */
.navbar {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 50;
    border-bottom: 1px solid rgba(8, 145, 178, 0.1);
}

.navbar-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 85px;
}

.navbar-brand {
    display: flex;
    align-items: center;
    gap: 1rem;
    text-decoration: none;
    transition: transform 0.3s ease;
}

.navbar-brand:hover {
    transform: translateY(-2px);
}

.navbar-logo {
    background: white;
    border-radius: 16px;
    padding: 0.75rem;
    width: 65px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.navbar-logo svg {
    width: 35px;
    height: 35px;
    fill: white;
}

.navbar-title h1 {
    font-size: 1.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #0891b2 0%, #22d3ee 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.navbar-title p {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
}

/* ============================================
   CONTENT SPACING
   ============================================ */
.content-spacer {
    height: 85px;
}

.main-content {
    flex: 1;
    padding-top: 0;
}

/* ============================================
   CONTAINER - WIDER & BETTER SPACING
   ============================================ */
.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2.5rem 2rem;
}

/* ============================================
   CARDS - MODERN DESIGN
   ============================================ */
.card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-bottom: 2rem;
    margin-top: 1.5rem;
    border: 1px solid rgba(0, 0, 0, 0.05);
    animation: slideUp 0.5s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card-header {
    background: linear-gradient(135deg, #0891b2 0%, #22d3ee 100%);
    padding: 2rem 2.5rem;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h2 {
    font-size: 1.75rem;
    font-weight: 700;
    letter-spacing: -0.5px;
}

.card-header a {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.card-header a:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

.card-body {
    padding: 2rem 2.5rem;
}

/* ============================================
   BUTTONS - MODERN & INTERACTIVE
   ============================================ */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    text-align: center;
    cursor: pointer;
    border: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    transform: translate(-50%, -50%);
    transition: width 0.5s, height 0.5s;
}

.btn:hover::before {
    width: 300px;
    height: 300px;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
}

.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
}

.btn-secondary {
    background: #f1f5f9;
    color: #475569;
    border: 2px solid #e2e8f0;
}

.btn-secondary:hover {
    background: #e2e8f0;
    border-color: #cbd5e1;
}

.btn-block {
    display: flex;
    width: 100%;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

/* ============================================
   GRID SYSTEM
   ============================================ */
.grid {
    display: grid;
    gap: 1.5rem;
}

.grid-2 {
    grid-template-columns: repeat(2, 1fr);
}

@media (max-width: 768px) {
    .grid-2 {
        grid-template-columns: 1fr;
    }
}

/* ============================================
   FORM ELEMENTS - CLEAN & MODERN
   ============================================ */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #1e293b;
    font-size: 0.9rem;
}

.form-label .required {
    color: #ef4444;
    margin-left: 0.25rem;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: white;
}

.form-control:focus {
    outline: none;
    border-color: #0891b2;
    background: white;
    box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.1);
}

.form-control:hover {
    border-color: #cbd5e1;
}

textarea.form-control {
    resize: vertical;
    min-height: 100px;
    line-height: 1.5;
}

input.form-control {
    height: 42px;
}

/* ============================================
   TABS - MODERN NAVIGATION
   ============================================ */
.tabs {
    display: flex;
    gap: 0.5rem;
    padding: 1.5rem 2.5rem 0;
    background: white;
    overflow-x: auto;
    scrollbar-width: thin;
    border-bottom: 2px solid #e2e8f0;
}

.tabs::-webkit-scrollbar {
    height: 6px;
}

.tabs::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.tab-btn {
    padding: 1rem 1.75rem;
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-bottom: none;
    cursor: pointer;
    font-weight: 600;
    color: #64748b;
    border-radius: 12px 12px 0 0;
    white-space: nowrap;
    transition: all 0.3s ease;
    position: relative;
    margin-bottom: -2px;
}

.tab-btn:hover {
    background: #f1f5f9;
    color: #475569;
}

.tab-btn.active {
    background: white;
    color: #0891b2;
    border-color: #0891b2;
    border-bottom-color: white;
    box-shadow: 0 -2px 8px rgba(8, 145, 178, 0.15);
    z-index: 1;
}

.tab-btn.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #0891b2 0%, #22d3ee 100%);
}

.tab-content {
    display: none;
    animation: fadeInUp 0.4s ease-out;
}

.tab-content.active {
    display: block;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ============================================
   INFO BOX & ALERTS
   ============================================ */
.info-box {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    border-left: 5px solid #3b82f6;
    padding: 1.5rem;
    border-radius: 12px;
    margin: 1.5rem 0;
}

.info-box h4 {
    color: #1e40af;
    margin-bottom: 0.75rem;
    font-weight: 700;
}

.info-box p {
    color: #1e3a8a;
    font-size: 0.95rem;
    line-height: 1.6;
}

.alert {
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    border-left: 5px solid;
}

.alert-success {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #065f46;
    border-color: #10b981;
}

.alert-error {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #991b1b;
    border-color: #ef4444;
}

.alert strong {
    font-weight: 700;
}

/* ============================================
   MODAL - CLEAN OVERLAY
   ============================================ */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 100;
    animation: fadeIn 0.3s ease;
}

.modal-content {
    background: white;
    padding: 3rem;
    border-radius: 20px;
    max-width: 550px;
    width: 90%;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    animation: scaleIn 0.3s ease;
}

@keyframes scaleIn {
    from {
        transform: scale(0.9);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.modal-header {
    text-align: center;
    margin-bottom: 2rem;
}

.modal-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}

.modal-icon svg {
    width: 40px;
    height: 40px;
    stroke: #3b82f6;
}

.modal-header h3 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
}

.modal-content p {
    text-align: center;
    line-height: 1.8;
    color: #64748b;
    font-size: 1.05rem;
}

/* ============================================
   FOOTER - COMPACT & STICKY
   ============================================ */
.footer {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: white;
    text-align: center;
    padding: 1.5rem 2rem;
    margin-top: 0;
    border-top: 3px solid #0891b2;
}

.footer p {
    margin: 0.25rem 0;
    font-size: 0.875rem;
}

.footer .text-sm {
    font-size: 0.75rem;
    color: #94a3b8;
    margin-top: 0.25rem;
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */
@media (max-width: 768px) {
    .navbar-container {
        padding: 0 1rem;
        height: 75px;
    }

    .navbar-title h1 {
        font-size: 1.25rem;
    }

    .navbar-title p {
        font-size: 0.75rem;
    }

    .navbar-logo {
        width: 55px;
        height: 55px;
    }

    .container {
        padding: 1.5rem 1rem;
    }

    .card-header {
        padding: 1.5rem 1.25rem;
    }

    .card-header h2 {
        font-size: 1.25rem;
    }

    .card-body {
        padding: 1.5rem 1.25rem;
    }

    .tabs {
        padding: 0 1.25rem;
    }

    .grid-2 {
        grid-template-columns: 1fr;
    }

    .btn {
        padding: 0.75rem 1.5rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }
    
    .footer p {
        font-size: 0.75rem;
    }
    
    .footer .text-sm {
        font-size: 0.7rem;
    }
}

/* ============================================
   UTILITIES
   ============================================ */
.spinner {
    width: 50px;
    height: 50px;
    border: 4px solid rgba(8, 145, 178, 0.2);
    border-top-color: #0891b2;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Selection color */
::selection {
    background: #0891b2;
    color: white;
}
    </style>
</head>
<body>
     <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('gugatan.index') }}" class="navbar-brand">
                <div class="navbar-logo">
                    <img src="{{ asset('1.png') }}" alt="PTUN Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <div class="navbar-title">
                    <h1>PTUN Batam</h1>
                    <p>SIGASKU MANDIRI</p>
                </div>
            </a>
        </div>
    </nav>

    <!-- Content Spacer -->
    <div class="content-spacer"></div>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 SIGASKU MANDIRI - Pengadilan Tata Usaha Negara Batam</p>
        <p class="text-sm">© Meissi Genovanni Pandiangan</p>
    </footer>

    @stack('scripts')
</body>
</html>