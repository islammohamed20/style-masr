@extends('layouts.admin')

@section('title', 'تقرير النظام الشامل')

@push('styles')
<style>
    .sysinfo-container {
        padding: 1.5rem;
        background: #f8f9fa;
        min-height: 100vh;
    }

    .page-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
        border-radius: 1.25rem;
        padding: 2rem 2.5rem;
        color: white;
        box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.4);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(ellipse at center, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
        pointer-events: none;
    }

    .page-header h1 {
        font-size: 1.75rem;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-header h1 i {
        color: #818CF8;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.25rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 0.9rem;
        background: rgba(255,255,255,0.12);
        color: white;
        border: 1px solid rgba(255,255,255,0.15);
        text-decoration: none;
        transition: all 0.25s ease;
        backdrop-filter: blur(5px);
    }

    .back-btn:hover {
        background: rgba(255,255,255,0.2);
        color: white;
        transform: translateX(3px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    /* Summary health cards */
    .health-card {
        background: white;
        border-radius: 1.25rem;
        padding: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04), 0 2px 4px -1px rgba(0,0,0,0.02);
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
        height: 100%;
    }

    .health-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.08);
    }

    .health-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .health-value { font-size: 1.4rem; font-weight: 800; color: #111827; }
    .health-label { font-size: 0.8rem; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }

    /* Info section card */
    .info-section {
        background: white;
        border-radius: 1.25rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .info-section-header {
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 700;
        font-size: 1rem;
        color: #1f2937;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-section-header .section-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.875rem 1.5rem;
        border-bottom: 1px solid #f9fafb;
        transition: background 0.15s;
    }

    .info-row:last-child { border-bottom: none; }
    .info-row:hover { background: #fafafa; }

    .info-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-label i { width: 16px; text-align: center; }

    .info-value {
        font-size: 0.9rem;
        font-weight: 700;
        color: #111827;
        text-align: left;
        direction: ltr;
    }

    code.path-code {
        background: #f1f5f9;
        color: #475569;
        padding: 0.25rem 0.6rem;
        border-radius: 0.4rem;
        font-size: 0.8rem;
        direction: ltr;
        display: inline-block;
    }

    /* Extension pills */
    .ext-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 0.75rem;
        padding: 1.5rem;
    }

    .ext-pill {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .ext-pill.installed {
        background: #F0FDF4;
        color: #16A34A;
        border: 1px solid #BBF7D0;
    }

    .ext-pill.installed:hover {
        background: #DCFCE7;
        transform: scale(1.03);
    }

    .ext-pill.not-installed {
        background: #FFF1F2;
        color: #BE123C;
        border: 1px solid #FECDD3;
    }

    .ext-pill .pill-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.65rem;
    }

    .ext-pill.installed .pill-icon { background: #16A34A; color: white; }
    .ext-pill.not-installed .pill-icon { background: #BE123C; color: white; }

    /* Disk usage bar */
    .disk-bar-wrap {
        padding: 1rem 1.5rem;
    }

    .disk-bar-track {
        height: 10px;
        background: #f1f5f9;
        border-radius: 99px;
        overflow: hidden;
    }

    .disk-bar-fill {
        height: 100%;
        border-radius: 99px;
        background: linear-gradient(90deg, #10B981, #059669);
        transition: width 1s ease;
    }

    .disk-bar-fill.warning { background: linear-gradient(90deg, #F59E0B, #D97706); }
    .disk-bar-fill.danger { background: linear-gradient(90deg, #EF4444, #DC2626); }

    /* Status badges */
    .env-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.3rem 0.75rem;
        border-radius: 99px;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .env-production { background: #DCFCE7; color: #15803D; }
    .env-local, .env-development { background: #FEF9C3; color: #854D0E; }

    .debug-on { background: #FEE2E2; color: #991B1B; }
    .debug-off { background: #DCFCE7; color: #166534; }

    /* Pulse indicator */
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    .status-dot.green { background: #10B981; box-shadow: 0 0 0 3px rgba(16,185,129,0.2); }
    .status-dot.red { background: #EF4444; box-shadow: 0 0 0 3px rgba(239,68,68,0.2); }
</style>
@endpush

@section('content')
<div class="sysinfo-container">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1><i class="fas fa-server"></i> تقرير صحة النظام</h1>
            <p class="mt-2 mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">نظرة شاملة على مواصفات وإعدادات البيئة</p>
        </div>
        <a href="{{ route('control-style.maintenance.index') }}" class="back-btn">
            <i class="fas fa-arrow-right"></i> العودة إلى الصيانة
        </a>
    </div>

    <!-- Health Summary -->
    <div class="row g-3 mb-4">
        <div class="col-xl col-md-6">
            <div class="health-card">
                <div class="health-icon" style="background: rgba(79, 70, 229, 0.1); color: #4F46E5;">
                    <i class="fab fa-php"></i>
                </div>
                <div>
                    <div class="health-label">PHP</div>
                    <div class="health-value">{{ $info['server']['php_version'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6">
            <div class="health-card">
                <div class="health-icon" style="background: rgba(244, 63, 94, 0.1); color: #F43F5E;">
                    <i class="fab fa-laravel"></i>
                </div>
                <div>
                    <div class="health-label">Laravel</div>
                    <div class="health-value">{{ $info['server']['laravel_version'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6">
            <div class="health-card">
                <div class="health-icon" style="background: rgba(16, 185, 129, 0.1); color: #10B981;">
                    <i class="fas fa-database"></i>
                </div>
                <div>
                    <div class="health-label">{{ strtoupper($info['database']['type']) }}</div>
                    <div class="health-value">{{ $info['database']['version'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6">
            <div class="health-card">
                <div class="health-icon" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                    <i class="fas fa-hdd"></i>
                </div>
                <div>
                    <div class="health-label">مساحة متاحة</div>
                    <div class="health-value">{{ $info['storage']['disk_free'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6">
            <div class="health-card">
                <div class="health-icon" style="background: rgba(14, 165, 233, 0.1); color: #0EA5E9;">
                    <i class="fas fa-memory"></i>
                </div>
                <div>
                    <div class="health-label">Memory Limit</div>
                    <div class="health-value">{{ $info['php_config']['memory_limit'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column -->
        <div class="col-lg-6">

            <!-- Server Info -->
            <div class="info-section">
                <div class="info-section-header">
                    <div class="section-icon" style="background: rgba(79, 70, 229, 0.1); color: #4F46E5;">
                        <i class="fas fa-server"></i>
                    </div>
                    معلومات السيرفر
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-terminal"></i> نظام التشغيل</div>
                    <div class="info-value">{{ $info['server']['os'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fab fa-php"></i> إصدار PHP</div>
                    <div class="info-value">{{ $info['server']['php_version'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fab fa-laravel"></i> إصدار Laravel</div>
                    <div class="info-value">{{ $info['server']['laravel_version'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-globe"></i> خادم الويب</div>
                    <div class="info-value">{{ $info['server']['server_software'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-folder"></i> المسار الجذري</div>
                    <div class="info-value"><code class="path-code">{{ $info['server']['document_root'] }}</code></div>
                </div>
            </div>

            <!-- Database Info -->
            <div class="info-section">
                <div class="info-section-header">
                    <div class="section-icon" style="background: rgba(16, 185, 129, 0.1); color: #10B981;">
                        <i class="fas fa-database"></i>
                    </div>
                    قاعدة البيانات
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-tag"></i> النوع</div>
                    <div class="info-value">{{ strtoupper($info['database']['type']) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-code-branch"></i> الإصدار</div>
                    <div class="info-value">{{ $info['database']['version'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-weight-hanging"></i> الحجم الإجمالي</div>
                    <div class="info-value">{{ $info['database']['size'] }}</div>
                </div>
            </div>

            <!-- Environment -->
            <div class="info-section">
                <div class="info-section-header">
                    <div class="section-icon" style="background: rgba(15, 23, 42, 0.08); color: #1e293b;">
                        <i class="fas fa-code"></i>
                    </div>
                    بيئة التطبيق
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-flag"></i> بيئة التشغيل</div>
                    <div class="info-value">
                        <span class="env-badge env-{{ config('app.env') }}">
                            <span class="status-dot {{ config('app.env') === 'production' ? 'green' : 'red' }}"></span>
                            {{ strtoupper(config('app.env')) }}
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-bug"></i> وضع التصحيح (Debug)</div>
                    <div class="info-value">
                        <span class="env-badge {{ config('app.debug') ? 'debug-on' : 'debug-off' }}">
                            <i class="fas {{ config('app.debug') ? 'fa-exclamation-circle' : 'fa-check-circle' }}"></i>
                            {{ config('app.debug') ? 'مفعّل' : 'معطّل' }}
                        </span>
                        @if(config('app.debug') && config('app.env') === 'production')
                            <span class="text-danger small fw-bold me-2">
                                <i class="fas fa-exclamation-triangle"></i> خطر في الإنتاج!
                            </span>
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-link"></i> URL الأساسي</div>
                    <div class="info-value"><code class="path-code">{{ config('app.url') }}</code></div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-clock"></i> المنطقة الزمنية</div>
                    <div class="info-value">{{ config('app.timezone') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-language"></i> اللغة الافتراضية</div>
                    <div class="info-value">{{ config('app.locale') }}</div>
                </div>
            </div>

        </div>

        <!-- Right Column -->
        <div class="col-lg-6">

            <!-- Storage / Disk -->
            <div class="info-section">
                <div class="info-section-header">
                    <div class="section-icon" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="fas fa-hdd"></i>
                    </div>
                    التخزين والمساحة
                </div>
                @php
                    // Calculate disk usage percentage for the bar
                    $totalStr  = $info['storage']['disk_total'];
                    $freeStr   = $info['storage']['disk_free'];
                    // Raw values from PHP (bytes)
                    $totalBytes = disk_total_space(base_path());
                    $freeBytes  = disk_free_space(base_path());
                    $usedPct    = $totalBytes > 0 ? round((($totalBytes - $freeBytes) / $totalBytes) * 100, 1) : 0;
                    $barClass   = $usedPct >= 90 ? 'danger' : ($usedPct >= 70 ? 'warning' : '');
                @endphp
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-database"></i> إجمالي المساحة</div>
                    <div class="info-value">{{ $info['storage']['disk_total'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-check-circle text-success"></i> المساحة المتاحة</div>
                    <div class="info-value">{{ $info['storage']['disk_free'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-folder"></i> حجم ملفات التطبيق</div>
                    <div class="info-value">{{ $info['storage']['storage_size'] }}</div>
                </div>
                <div class="disk-bar-wrap">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small fw-bold text-muted">استخدام القرص</span>
                        <span class="small fw-bold {{ $usedPct >= 90 ? 'text-danger' : ($usedPct >= 70 ? 'text-warning' : 'text-success') }}">{{ $usedPct }}%</span>
                    </div>
                    <div class="disk-bar-track">
                        <div class="disk-bar-fill {{ $barClass }}" style="width: {{ $usedPct }}%"></div>
                    </div>
                </div>
            </div>

            <!-- PHP Configuration -->
            <div class="info-section">
                <div class="info-section-header">
                    <div class="section-icon" style="background: rgba(14, 165, 233, 0.1); color: #0EA5E9;">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                    إعدادات PHP
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-memory"></i> حد الذاكرة</div>
                    <div class="info-value">{{ $info['php_config']['memory_limit'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-stopwatch"></i> وقت التنفيذ الأقصى</div>
                    <div class="info-value">{{ $info['php_config']['max_execution_time'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-upload"></i> أقصى حجم ملف للرفع</div>
                    <div class="info-value">{{ $info['php_config']['upload_max_filesize'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-paper-plane"></i> أقصى حجم POST</div>
                    <div class="info-value">{{ $info['php_config']['post_max_size'] }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fas fa-list-ol"></i> Max Input Vars</div>
                    <div class="info-value">{{ $info['php_config']['max_input_vars'] }}</div>
                </div>
            </div>

            <!-- PHP Extensions -->
            <div class="info-section">
                <div class="info-section-header">
                    <div class="section-icon" style="background: rgba(139, 92, 246, 0.1); color: #8B5CF6;">
                        <i class="fas fa-puzzle-piece"></i>
                    </div>
                    امتدادات PHP المطلوبة
                </div>
                <div class="ext-grid">
                    @foreach($info['extensions'] as $extension => $status)
                        <div class="ext-pill {{ $status === 'Installed' ? 'installed' : 'not-installed' }}">
                            <div class="pill-icon">
                                <i class="fas {{ $status === 'Installed' ? 'fa-check' : 'fa-times' }}"></i>
                            </div>
                            <span>{{ strtoupper($extension) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
