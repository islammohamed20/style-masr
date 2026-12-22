@extends('layouts.admin')

@section('title', 'مركز الصيانة')

@push('styles')
<style>
/* ═══════════════════════════════════════════
   MAINTENANCE CENTER — UNIFIED SINGLE PAGE
   ═══════════════════════════════════════════ */
:root {
    --indigo: #4F46E5; --indigo-soft: rgba(79,70,229,.1);
    --emerald: #10B981; --emerald-soft: rgba(16,185,129,.1);
    --amber: #F59E0B;   --amber-soft: rgba(245,158,11,.1);
    --sky: #0EA5E9;     --sky-soft: rgba(14,165,233,.1);
    --rose: #F43F5E;    --rose-soft: rgba(244,63,94,.1);
    --violet: #8B5CF6;  --violet-soft: rgba(139,92,246,.1);
    --slate-900: #0f172a;
    --slate-800: #1e293b;
    --slate-700: #334155;
    --slate-100: #f1f5f9;
    --radius: 1rem;
    --shadow-sm: 0 2px 8px rgba(0,0,0,.05);
    --shadow-md: 0 8px 24px rgba(0,0,0,.08);
    --shadow-lg: 0 20px 40px rgba(0,0,0,.12);
}

.mc-page { padding: 1.5rem; background: #f3f4f6; min-height: 100vh; }

/* ── Hero Header ── */
.mc-hero {
    background: linear-gradient(135deg, var(--slate-900) 0%, #1e293b 60%, #0c1322 100%);
    border-radius: var(--radius);
    padding: 1.75rem 2rem;
    margin-bottom: 1.5rem;
    display: flex; align-items: center; justify-content: space-between;
    box-shadow: 0 10px 30px rgba(15,23,42,.35);
    position: relative; overflow: hidden;
}
.mc-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse at 80% 50%, rgba(79,70,229,.2) 0%, transparent 60%);
    pointer-events: none;
}
.mc-hero-title { font-size: 1.5rem; font-weight: 800; color: #fff; margin: 0; display: flex; align-items: center; gap: .75rem; }
.mc-hero-title i { color: #818CF8; }
.mc-hero-sub { color: rgba(255,255,255,.5); font-size: .875rem; margin-top: .25rem; }
.mc-hero-actions { display: flex; gap: .5rem; flex-shrink: 0; position: relative; z-index: 1; }

/* ── Stat Cards ── */
.stat-card {
    background: #fff; border-radius: var(--radius);
    border: none; overflow: hidden; position: relative;
    box-shadow: var(--shadow-sm);
    transition: transform .3s ease, box-shadow .3s ease;
}
.stat-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
.stat-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
    background: linear-gradient(90deg, var(--c1), var(--c2));
}
.stat-card .bg-ico {
    position: absolute; bottom: -12px; left: -10px;
    font-size: 5rem; opacity: .05; transform: rotate(-12deg);
    transition: all .5s ease; pointer-events: none;
}
.stat-card:hover .bg-ico { opacity: .1; transform: rotate(0deg) scale(1.15); }
.stat-body { padding: 1.25rem 1.25rem 1rem; position: relative; z-index: 1; }
.stat-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .07em; font-weight: 700; color: #6b7280; }
.stat-value { font-size: 1.6rem; font-weight: 800; color: #111827; margin-top: .25rem; line-height: 1.2; }

/* ── Panel (Glass Card) ── */
.panel {
    background: #fff; border-radius: var(--radius);
    border: 1px solid #e5e7eb; overflow: hidden;
    box-shadow: var(--shadow-sm);
}
.panel-header {
    padding: 1.1rem 1.4rem;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
}
.panel-header-left { display: flex; align-items: center; gap: .6rem; }
.panel-icon {
    width: 34px; height: 34px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center; font-size: 1rem;
    flex-shrink: 0;
}
.panel-title { font-weight: 700; font-size: .95rem; color: #111827; }
.panel-body { padding: 1.25rem; width: 100%; overflow-x: hidden; }

/* ── Backup Buttons ── */
.backup-btn-row { display: flex; gap: .5rem; flex-wrap: wrap; }
.bkp-btn {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .55rem 1.1rem; border-radius: .65rem;
    font-weight: 700; font-size: .85rem; border: none; cursor: pointer;
    transition: all .25s ease; color: #fff;
}
.bkp-btn:hover { transform: translateY(-2px); filter: brightness(1.1); }
.bkp-db   { background: var(--emerald); box-shadow: 0 4px 12px rgba(16,185,129,.3); }
.bkp-file { background: var(--indigo);  box-shadow: 0 4px 12px rgba(79,70,229,.3); }
.bkp-full { background: var(--amber);   box-shadow: 0 4px 12px rgba(245,158,11,.3); }
.bkp-clean { background: var(--rose-soft); color: var(--rose); border: 1px solid rgba(244,63,94,.2); }
.bkp-clean:hover { background: var(--rose); color: #fff; }

/* ── Backup Table ── */
.backup-table { width: 100%; border-collapse: separate; border-spacing: 0; table-layout: fixed; }
.backup-table thead th {
    padding: .5rem .8rem; font-size: .75rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .05em;
    color: #9ca3af; background: transparent; border: none;
}
.backup-table tbody tr {
    background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,.04);
    border-radius: .65rem; transition: all .2s;
    margin-bottom: 4px;
}
.backup-table tbody tr:hover { box-shadow: 0 4px 12px rgba(0,0,0,.08); transform: scale(1.005); }
.backup-table td {
    padding: .75rem .8rem; border: none; font-size: .85rem;
    vertical-align: middle;
}
.backup-table td:first-child { border-radius: .65rem 0 0 .65rem; }
.backup-table td:last-child  { border-radius: 0 .65rem .65rem 0; }

/* ── Modern Badge ── */
.mbadge {
    display: inline-flex; align-items: center; gap: .3rem;
    padding: .25rem .65rem; border-radius: 99px;
    font-size: .72rem; font-weight: 700;
}
.mbadge-db    { background: var(--emerald-soft); color: var(--emerald); }
.mbadge-files { background: var(--indigo-soft);  color: var(--indigo); }
.mbadge-full  { background: var(--amber-soft);   color: var(--amber); }

/* ── Action Buttons ── */
.act-btn {
    width: 32px; height: 32px; border-radius: .45rem;
    display: inline-flex; align-items: center; justify-content: center;
    background: #f3f4f6; color: #6b7280; border: none;
    transition: all .2s; font-size: .8rem;
}
.act-btn:hover { transform: translateY(-2px); }
.act-btn.dl:hover  { background: #e0f2fe; color: #0284c7; }
.act-btn.rs:hover  { background: #dcfce7; color: #16a34a; }
.act-btn.del:hover { background: #fee2e2; color: #dc2626; }

/* ── Tool Cards ── */
.tool-card {
    background: #fff; border-radius: var(--radius);
    border: 1px solid #e5e7eb; padding: 1.25rem;
    display: flex; align-items: flex-start; gap: 1rem;
    transition: all .3s ease;
    position: relative; overflow: hidden;
    width: 100%;
}
.tool-card::before {
    content: ''; position: absolute;
    top: 0; right: 0; bottom: 0; width: 3px;
    background: var(--tc); opacity: 0; transition: opacity .3s;
}
.tool-card:hover { border-color: transparent; box-shadow: var(--shadow-md); transform: translateX(-3px); }
.tool-card:hover::before { opacity: 1; }
.tool-ico {
    width: 44px; height: 44px; border-radius: 11px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; transition: all .3s;
    background: color-mix(in srgb, var(--tc) 12%, transparent);
    color: var(--tc);
}
.tool-card:hover .tool-ico { background: var(--tc); color: #fff; transform: scale(1.1) rotate(5deg); }
.tool-info { flex: 1; }
.tool-name { font-weight: 700; font-size: .9rem; color: #111827; margin-bottom: .2rem; }
.tool-desc { font-size: .8rem; color: #6b7280; margin-bottom: .75rem; }
.tool-action-btn {
    display: inline-flex; align-items: center; gap: .35rem;
    padding: .4rem .9rem; border-radius: .55rem; border: none;
    font-size: .8rem; font-weight: 700; cursor: pointer;
    background: color-mix(in srgb, var(--tc) 10%, transparent);
    color: var(--tc); transition: all .2s;
}
.tool-action-btn:hover {
    background: var(--tc); color: #fff;
    box-shadow: 0 4px 12px color-mix(in srgb, var(--tc) 30%, transparent);
}

/* ── Info Row (system info) ── */
.info-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: .65rem 1rem; border-bottom: 1px solid #f9fafb;
    transition: background .15s;
}
.info-row:last-child { border-bottom: none; }
.info-row:hover { background: #fafafa; }
.info-lbl { font-size: .8rem; font-weight: 600; color: #6b7280; display: flex; align-items: center; gap: .4rem; }
.info-lbl i { width: 14px; text-align: center; opacity: .7; }
.info-val { font-size: .82rem; font-weight: 700; color: #111827; direction: ltr; }
code.icode { background: #f1f5f9; color: #475569; padding: .15rem .5rem; border-radius: .35rem; font-size: .75rem; }

/* ── Disk Bar ── */
.disk-bar-track { height: 8px; background: #f1f5f9; border-radius: 99px; overflow: hidden; margin-top: .4rem; }
.disk-bar-fill  { height: 100%; border-radius: 99px; background: linear-gradient(90deg, var(--emerald), #059669); transition: width 1s ease; }
.disk-bar-fill.warn { background: linear-gradient(90deg, var(--amber), #d97706); }
.disk-bar-fill.danger { background: linear-gradient(90deg, var(--rose), #dc2626); }

/* ── Extension Pills ── */
.ext-grid { display: flex; flex-wrap: wrap; gap: .4rem; padding: .75rem 1rem; }
.ext-pill {
    display: inline-flex; align-items: center; gap: .3rem;
    padding: .25rem .6rem; border-radius: 99px;
    font-size: .72rem; font-weight: 700;
}
.ext-ok  { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
.ext-bad { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }

/* ── Env Badge ── */
.env-badge {
    display: inline-flex; align-items: center; gap: .35rem;
    padding: .25rem .65rem; border-radius: 99px;
    font-size: .72rem; font-weight: 700;
}
.env-prod { background: #dcfce7; color: #15803d; }
.env-dev  { background: #fef9c3; color: #854d0e; }
.debug-on  { background: #fee2e2; color: #991b1b; }
.debug-off { background: #dcfce7; color: #166534; }

/* ── Cron Code Block ── */
.cron-card {
    background: #fff; border: 1px solid #e5e7eb; border-radius: .85rem;
    overflow: hidden; transition: all .2s;
}
.cron-card:hover { border-color: #c7d2fe; box-shadow: 0 4px 12px rgba(79,70,229,.07); }
.cron-head { padding: .75rem 1rem; border-bottom: 1px solid #f1f5f9; }
.cron-head .cron-title { font-weight: 700; font-size: .85rem; color: #1f2937; display: flex; align-items: center; gap: .4rem; }
.cron-head .cron-title i { color: #6366f1; }
.cron-head .cron-when { font-size: .75rem; color: #9ca3af; margin-top: .1rem; }
.cron-code-wrap { position: relative; }
.cron-code {
    background: var(--slate-900); padding: .75rem 2.8rem .75rem .9rem;
    color: #e2e8f0; font-family: 'Courier New', monospace;
    font-size: .75rem; direction: ltr; text-align: left;
    white-space: pre-wrap; word-break: break-all; line-height: 1.7; margin: 0;
}
.cron-code .p { color: #10b981; user-select: none; }
.copy-btn {
    position: absolute; top: .4rem; right: .4rem;
    width: 26px; height: 26px; border-radius: .4rem;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12);
    color: #94a3b8; display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: .7rem; transition: all .2s;
}
.copy-btn:hover { background: rgba(255,255,255,.18); color: #fff; }
.copy-btn.done { background: rgba(16,185,129,.2); border-color: rgba(16,185,129,.4); color: #10b981; }

/* ── Empty State ── */
.empty-state { text-align: center; padding: 2.5rem 1rem; }
.empty-state i { font-size: 3rem; color: #d1d5db; margin-bottom: .75rem; display: block; }
.empty-state p { color: #9ca3af; font-size: .85rem; }

/* ── Premium Restore Modal ── */
.modal-content.p-modal { border: none; border-radius: 1.25rem; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,.25); }
.p-modal .modal-header { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; border: none; padding: 1.25rem 1.5rem; }
.p-modal .btn-close { filter: invert(1) brightness(2); }

/* ── Alert Toasts ── */
.mc-alert { border-radius: .85rem; border: none; box-shadow: var(--shadow-sm); animation: slideIn .4s ease; }
@keyframes slideIn { from { opacity:0; transform: translateY(-12px); } to { opacity:1; transform: translateY(0); } }

/* ── Tabs ── */
.mc-tabs { display: flex; gap: .25rem; padding: .35rem; background: #f3f4f6; border-radius: .75rem; margin-bottom: 1.5rem; }
.mc-tab {
    flex: 1; text-align: center; padding: .55rem .75rem;
    border-radius: .55rem; border: none; background: transparent;
    font-size: .82rem; font-weight: 700; color: #6b7280; cursor: pointer;
    transition: all .2s; display: flex; align-items: center; justify-content: center; gap: .35rem;
}
.mc-tab.active { background: #fff; color: #111827; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
.mc-tab:hover:not(.active) { background: rgba(255,255,255,.5); }

/* ── Section spacer ── */
.gap-section { margin-bottom: 1.5rem; }

/* ── Responsive ── */
@media (max-width: 991px) {
    .mc-hero { flex-direction: column; gap: 1rem; align-items: flex-start; }
}
</style>
@endpush

@section('content')
@php
    $usedPct = $fullInfo['storage']['disk_total_bytes'] > 0
        ? round((($fullInfo['storage']['disk_total_bytes'] - $fullInfo['storage']['disk_free_bytes']) / $fullInfo['storage']['disk_total_bytes']) * 100, 1)
        : 0;
    $diskBarClass = $usedPct >= 90 ? 'danger' : ($usedPct >= 70 ? 'warn' : '');
@endphp

<div class="mc-page">

    {{-- ═══════════ HERO HEADER ═══════════ --}}
    <div class="mc-hero gap-section">
        <div style="position:relative;z-index:1;">
            <div class="mc-hero-title"><i class="fas fa-tools"></i> مركز الصيانة المتقدم</div>
            <div class="mc-hero-sub">إدارة النسخ الاحتياطي · تحسين الأداء · مراقبة النظام</div>
        </div>
        <div class="mc-hero-actions">
            <div style="text-align:right;color:rgba(255,255,255,.6);font-size:.78rem;line-height:1.7;">
                <div><i class="fas fa-clock me-1"></i> {{ now()->format('Y-m-d H:i') }}</div>
                <div><i class="fas fa-server me-1"></i> {{ $fullInfo['server']['server_software'] }}</div>
            </div>
        </div>
    </div>

    {{-- ═══════════ ALERTS ═══════════ --}}
    @if(session('success'))
    <div class="alert mc-alert d-flex align-items-center mb-3" style="background:#dcfce7;color:#166534;">
        <i class="fas fa-check-circle fa-lg me-2"></i>
        <div class="fw-bold flex-grow-1">{{ session('success') }}</div>
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert mc-alert d-flex align-items-center mb-3" style="background:#fee2e2;color:#991b1b;">
        <i class="fas fa-exclamation-circle fa-lg me-2"></i>
        <div class="fw-bold flex-grow-1">{{ session('error') }}</div>
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- ═══════════ ROW 1: STAT CARDS ═══════════ --}}
    <div class="row g-3 gap-section">
        <div class="col-3">
            <div class="stat-card" style="--c1:#4F46E5;--c2:#818CF8;">
                <i class="fab fa-php bg-ico"></i>
                <div class="stat-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">إصدار PHP</div>
                        <div class="stat-value">{{ $fullInfo['server']['php_version'] }}</div>
                        <div style="font-size:.72rem;color:#6b7280;margin-top:.2rem;">Laravel {{ $fullInfo['server']['laravel_version'] }}</div>
                    </div>
                    <i class="fas fa-code" style="font-size:1.75rem;color:#c7d2fe;"></i>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="stat-card" style="--c1:#10B981;--c2:#34D399;">
                <i class="fas fa-database bg-ico"></i>
                <div class="stat-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">قاعدة البيانات</div>
                        <div class="stat-value">{{ $databaseSize }}</div>
                        <div style="font-size:.72rem;color:#6b7280;margin-top:.2rem;">{{ strtoupper($fullInfo['database']['type']) }} {{ $fullInfo['database']['version'] }}</div>
                    </div>
                    <i class="fas fa-layer-group" style="font-size:1.75rem;color:#a7f3d0;"></i>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="stat-card" style="--c1:#F59E0B;--c2:#FCD34D;">
                <i class="fas fa-hdd bg-ico"></i>
                <div class="stat-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">القرص الصلب</div>
                        <div class="stat-value">{{ $fullInfo['storage']['disk_free'] }}</div>
                        <div style="font-size:.72rem;color:#6b7280;margin-top:.2rem;">متاح من {{ $fullInfo['storage']['disk_total'] }}</div>
                    </div>
                    <i class="fas fa-server" style="font-size:1.75rem;color:#fde68a;"></i>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="stat-card" style="--c1:#0EA5E9;--c2:#7DD3FC;">
                <i class="fas fa-archive bg-ico"></i>
                <div class="stat-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">النسخ الاحتياطية</div>
                        <div class="stat-value">{{ count($backups) }}</div>
                        <div style="font-size:.72rem;color:#6b7280;margin-top:.2rem;">حجم الملفات: {{ $storageSize }}</div>
                    </div>
                    <i class="fas fa-shield-alt" style="font-size:1.75rem;color:#bae6fd;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════ MAIN CONTENT GRID ═══════════ --}}
    <div class="row g-3">

        {{-- BACKUP MANAGEMENT --}}
        <div class="col-12">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-header-left">
                        <div class="panel-icon" style="background:rgba(79,70,229,.1);color:#4F46E5;"><i class="fas fa-shield-alt"></i></div>
                        <div class="panel-title">إدارة النسخ الاحتياطي</div>
                    </div>
                    @if(count($backups) > 0)
                    <form action="{{ route('control-style.maintenance.backup.clean') }}" method="POST" class="m-0">
                        @csrf <input type="hidden" name="days" value="30">
                        <button class="bkp-btn bkp-clean" onclick="return confirm('حذف النسخ الأقدم من 30 يوماً؟')">
                            <i class="fas fa-broom"></i> تنظيف القديم
                        </button>
                    </form>
                    @endif
                </div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-md-5">
                            {{-- Create Backup --}}
                            <div style="background:#f8faff;border:1px dashed #c7d2fe;border-radius:.85rem;padding:1.25rem;height:100%;">
                                <div style="font-size:.8rem;font-weight:700;color:#4338ca;margin-bottom:.65rem;">
                                    <i class="fas fa-plus-circle"></i> إنشاء نسخة احتياطية جديدة
                                </div>
                                <div class="backup-btn-row d-flex flex-column gap-2">
                                    <form action="{{ route('control-style.maintenance.backup.create') }}" method="POST" class="m-0 w-100">
                                        @csrf <input type="hidden" name="type" value="database">
                                        <button class="bkp-btn bkp-db w-100 justify-content-center"><i class="fas fa-database"></i> قاعدة البيانات</button>
                                    </form>
                                    <form action="{{ route('control-style.maintenance.backup.create') }}" method="POST" class="m-0 w-100">
                                        @csrf <input type="hidden" name="type" value="files">
                                        <button class="bkp-btn bkp-file w-100 justify-content-center"><i class="fas fa-folder-open"></i> الملفات</button>
                                    </form>
                                    <form action="{{ route('control-style.maintenance.backup.create') }}" method="POST" class="m-0 w-100">
                                        @csrf <input type="hidden" name="type" value="full">
                                        <button class="bkp-btn bkp-full w-100 justify-content-center"><i class="fas fa-archive"></i> نسخة كاملة</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            {{-- Backup List --}}
                            @if(count($backups) > 0)
                            <div style="max-height:300px;overflow-y:auto;width:100%;">
                                <table class="backup-table" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>الملف</th><th>النوع</th><th>الحجم</th><th>التاريخ</th><th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($backups as $b)
                                        <tr>
                                            <td>
                                                <div style="display:flex;align-items:center;gap:.4rem;font-weight:600;color:#1f2937;font-size:.82rem;">
                                                    <i class="fas fa-file-archive" style="color:#818CF8;"></i>
                                                    <span style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $b['filename'] }}">{{ $b['filename'] }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                @if($b['type']==='database') <span class="mbadge mbadge-db"><i class="fas fa-database"></i> DB</span>
                                                @elseif($b['type']==='files') <span class="mbadge mbadge-files"><i class="fas fa-folder"></i> ملفات</span>
                                                @elseif($b['type']==='full')  <span class="mbadge mbadge-full"><i class="fas fa-archive"></i> كاملة</span>
                                                @else <span class="mbadge" style="background:#f3f4f6;color:#6b7280;">—</span>
                                                @endif
                                            </td>
                                            <td style="color:#6b7280;font-weight:600;font-size:.8rem;">{{ $b['size'] }}</td>
                                            <td style="color:#9ca3af;font-size:.78rem;white-space:nowrap;">{{ $b['date'] }}</td>
                                            <td>
                                                <div style="display:flex;gap:.25rem;justify-content:flex-end;">
                                                    <a href="{{ route('control-style.maintenance.backup.download', $b['filename']) }}" class="act-btn dl" title="تحميل"><i class="fas fa-download"></i></a>
                                                    @if($b['type']==='database')
                                                    <button class="act-btn rs" onclick="restoreBackup('{{ $b['filename'] }}')" title="استعادة"><i class="fas fa-history"></i></button>
                                                    @endif
                                                    <button class="act-btn del" onclick="deleteBackup('{{ $b['filename'] }}')" title="حذف"><i class="fas fa-trash-alt"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="empty-state" style="padding: 1.5rem 1rem;">
                                <i class="fas fa-box-open" style="font-size: 2.5rem;"></i>
                                <strong style="color:#6b7280;display:block;margin-bottom:.25rem;">لا توجد نسخ احتياطية</strong>
                                <p style="font-size: 0.8rem; margin: 0;">أنشئ نسختك الأولى الآن لحماية بياناتك</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MAINTENANCE TOOLS --}}
        <div class="col-12">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-header-left">
                        <div class="panel-icon" style="background:rgba(16,185,129,.1);color:#10b981;"><i class="fas fa-rocket"></i></div>
                        <div class="panel-title">أدوات التحسين والصيانة</div>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row g-2">

                        <div class="col-sm-6">
                            <div class="tool-card" style="--tc:#3B82F6;">
                                <div class="tool-ico"><i class="fas fa-database"></i></div>
                                <div class="tool-info">
                                    <div class="tool-name">تحسين قاعدة البيانات</div>
                                    <div class="tool-desc">إعادة فهرسة الجداول لرفع سرعة الاستعلامات</div>
                                    <form action="{{ route('control-style.maintenance.optimize-database') }}" method="POST" class="m-0">
                                        @csrf
                                        <button class="tool-action-btn"><i class="fas fa-bolt"></i> تحسين الآن</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="tool-card" style="--tc:#F59E0B;">
                                <div class="tool-ico"><i class="fas fa-eraser"></i></div>
                                <div class="tool-info">
                                    <div class="tool-name">مسح الكاش</div>
                                    <div class="tool-desc">تفريغ Cache لضمان ظهور التعديلات الجديدة</div>
                                    <form action="{{ route('control-style.maintenance.clear-cache') }}" method="POST" class="m-0">
                                        @csrf
                                        <button class="tool-action-btn"><i class="fas fa-broom"></i> مسح الآن</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="tool-card" style="--tc:#EF4444;">
                                <div class="tool-ico"><i class="fas fa-file-alt"></i></div>
                                <div class="tool-info">
                                    <div class="tool-name">حذف ملفات السجلات</div>
                                    <div class="tool-desc">مسح ملفات Logs القديمة لتوفير المساحة</div>
                                    <form action="{{ route('control-style.maintenance.clear-logs') }}" method="POST" class="m-0">
                                        @csrf
                                        <button class="tool-action-btn" onclick="return confirm('حذف جميع ملفات السجلات؟')"><i class="fas fa-trash-alt"></i> حذف الآن</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="tool-card" style="--tc:#8B5CF6;">
                                <div class="tool-ico"><i class="fas fa-users-slash"></i></div>
                                <div class="tool-info">
                                    <div class="tool-name">تنظيف الجلسات</div>
                                    <div class="tool-desc">حذف الجلسات المنتهية لتحسين الأمان</div>
                                    <form action="{{ route('control-style.maintenance.clean-sessions') }}" method="POST" class="m-0">
                                        @csrf
                                        <button class="tool-action-btn"><i class="fas fa-sign-out-alt"></i> تنظيف الآن</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="tool-card" style="--tc:#6B7280;">
                                <div class="tool-ico"><i class="fas fa-folder-minus"></i></div>
                                <div class="tool-info">
                                    <div class="tool-name">حذف الملفات المؤقتة</div>
                                    <div class="tool-desc">مسح ملفات Framework المؤقتة من التخزين</div>
                                    <form action="{{ route('control-style.maintenance.clean-temp') }}" method="POST" class="m-0">
                                        @csrf
                                        <button class="tool-action-btn" onclick="return confirm('حذف الملفات المؤقتة؟')"><i class="fas fa-trash"></i> حذف الآن</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- Quick Info box --}}
                        <div class="col-sm-6">
                            <div style="background:linear-gradient(135deg,#f0f4ff,#e8f5ff);border:1px solid #c7d2fe;border-radius:.85rem;padding:1.25rem;height:100%;">
                                <div style="font-size:.75rem;font-weight:700;color:#4338ca;margin-bottom:.75rem;"><i class="fas fa-info-circle me-1"></i> معلومات سريعة</div>
                                <div style="font-size:.78rem;color:#374151;line-height:2;">
                                    <div><i class="fas fa-folder me-1 text-indigo-400"></i> <strong>Memory:</strong> {{ $fullInfo['php_config']['memory_limit'] }}</div>
                                    <div><i class="fas fa-clock me-1 text-indigo-400"></i> <strong>Exec Time:</strong> {{ $fullInfo['php_config']['max_execution_time'] }}</div>
                                    <div><i class="fas fa-upload me-1 text-indigo-400"></i> <strong>Upload:</strong> {{ $fullInfo['php_config']['upload_max_filesize'] }}</div>
                                    <div><i class="fas fa-link me-1 text-indigo-400"></i> <code style="font-size:.72rem;background:rgba(255,255,255,.6);padding:.1rem .4rem;border-radius:.3rem;">{{ config('app.url') }}</code></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- MAINTENANCE MODE CONTROL --}}
        <div class="col-12">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-header-left">
                        <div class="panel-icon" style="background:rgba(245,158,11,.1);color:#f59e0b;"><i class="fas fa-tools"></i></div>
                        <div class="panel-title">وضع الصيانة / قريباً</div>
                    </div>
                </div>
                <div class="panel-body">
                    <div id="maintenance-status" class="mb-4"></div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:.85rem;padding:1.25rem;">
                                <div style="font-size:.85rem;font-weight:700;color:#334155;margin-bottom:.75rem;">
                                    <i class="fas fa-toggle-on ml-2"></i>تفعيل وضع الصيانة
                                </div>
                                <div class="mb-3">
                                    <label style="font-size:.75rem;color:#64748b;margin-bottom:.35rem;display:block;">نوع الوضع</label>
                                    <select id="maintenance-type" class="form-select" style="font-size:.85rem;padding:.4rem .6rem;border-radius:.5rem;">
                                        <option value="maintenance">وضع الصيانة (الموقع قيد التحديث)</option>
                                        <option value="coming_soon">قريباً (الموقع لم يُطلق بعد)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label style="font-size:.75rem;color:#64748b;margin-bottom:.35rem;display:block;">وقت البداية (اختياري)</label>
                                    <input type="datetime-local" id="maintenance-from" class="form-control" style="font-size:.85rem;padding:.4rem .6rem;border-radius:.5rem;">
                                    <small style="color:#94a3b8;font-size:.7rem;">اتركه فارغاً لبدء الصيانة فوراً</small>
                                </div>
                                <div class="mb-3">
                                    <label style="font-size:.75rem;color:#64748b;margin-bottom:.35rem;display:block;">وقت الانتهاء (اختياري)</label>
                                    <input type="datetime-local" id="maintenance-until" class="form-control" style="font-size:.85rem;padding:.4rem .6rem;border-radius:.5rem;">
                                    <small style="color:#94a3b8;font-size:.7rem;">اتركه فارغاً لعدم تحديد وقت. الموقع يرجع لوحده بعد الميعاد</small>
                                </div>
                                <p class="mb-3" style="font-size:.8rem;color:#6b7280;"><i class="fas fa-globe-africa ml-1"></i>كل المواعيد بتوقيت مصر (القاهرة)</p>
                                <button onclick="enableMaintenance()" class="btn btn-warning w-100" style="font-size:.85rem;padding:.5rem;">
                                    <i class="fas fa-power-off ml-2"></i>تفعيل الوضع
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:.85rem;padding:1.25rem;">
                                <div style="font-size:.85rem;font-weight:700;color:#dc2626;margin-bottom:.75rem;">
                                    <i class="fas fa-toggle-off ml-2"></i>تعطيل الوضع
                                </div>
                                <p style="font-size:.8rem;color:#7f1d1d;margin-bottom:1rem;">
                                    سيتم إيقاف وضع الصيانة/قريباً وعودة الموقع للعمل الطبيعي.
                                </p>
                                <button onclick="disableMaintenance()" class="btn btn-danger w-100" style="font-size:.85rem;padding:.5rem;">
                                    <i class="fas fa-times-circle ml-2"></i>تعطيل الوضع
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CRON JOBS --}}
        <div class="col-12">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-header-left">
                        <div class="panel-icon" style="background:rgba(99,102,241,.1);color:#6366f1;"><i class="fas fa-robot"></i></div>
                        <div class="panel-title">المهام المجدولة (Cron Jobs)</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-info btn-sm" onclick="syncCrontab()">
                            <i class="fas fa-sync"></i> استيراد من Crontab
                        </button>
                        <button class="btn btn-primary btn-sm" onclick="openCronModal()">
                            <i class="fas fa-plus"></i> إضافة مهمة
                        </button>
                    </div>
                </div>
                <div class="panel-body">
                    {{-- Cron Jobs Table --}}
                    @if($cronJobs->count() > 0)
                    <div style="max-height:400px;overflow-y:auto;width:100%;">
                        <table class="table table-hover" style="font-size:.85rem;width:100%;">
                            <thead style="position:sticky;top:0;background:#f9fafb;z-index:1;">
                                <tr>
                                    <th style="width:20%;">اسم المهمة</th>
                                    <th style="width:30%;">الأمر</th>
                                    <th style="width:15%;">الجدولة</th>
                                    <th style="width:10%;">الحالة</th>
                                    <th style="width:15%;">آخر تشغيل</th>
                                    <th style="width:10%;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cronJobs as $cron)
                                <tr style="vertical-align:middle;">
                                    <td>
                                        <div style="font-weight:700;color:#1f2937;font-size:.82rem;">{{ $cron->name }}</div>
                                        @if($cron->description)
                                        <div style="font-size:.72rem;color:#9ca3af;margin-top:.2rem;">{{ Str::limit($cron->description, 50) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="background:#f1f5f9;padding:.3rem .5rem;border-radius:.4rem;font-size:.72rem;font-family:monospace;direction:ltr;text-align:left;word-break:break-all;">
                                            {{ Str::limit($cron->command, 50) }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge" style="background:rgba(99,102,241,.1);color:#6366f1;font-size:.7rem;">{{ $cron->execute_cycle }}</span>
                                        <div style="font-size:.7rem;color:#9ca3af;margin-top:.3rem;font-family:monospace;direction:ltr;">{{ $cron->schedule }}</div>
                                    </td>
                                    <td>
                                        @if($cron->is_active)
                                        <span class="badge" style="background:#dcfce7;color:#166534;font-size:.7rem;">
                                            <i class="fas fa-check-circle" style="font-size:.6rem;"></i> مفعّل
                                        </span>
                                        @else
                                        <span class="badge" style="background:#f3f4f6;color:#6b7280;font-size:.7rem;">
                                            <i class="fas fa-pause-circle" style="font-size:.6rem;"></i> معطّل
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($cron->last_run_at)
                                        <div style="font-size:.75rem;color:#6b7280;">{{ $cron->last_run_at->diffForHumans() }}</div>
                                        @else
                                        <div style="font-size:.75rem;color:#9ca3af;">لم يتم التشغيل</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button class="btn btn-sm" style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;padding:.25rem .5rem;font-size:.75rem;" onclick="runCronJob({{ $cron->id }})" title="تشغيل الآن">
                                                <i class="fas fa-play"></i>
                                            </button>
                                            <button class="btn btn-sm" style="background:{{ $cron->is_active ? '#fef3c7' : '#dcfce7' }};color:{{ $cron->is_active ? '#d97706' : '#166534' }};border:1px solid {{ $cron->is_active ? '#fde68a' : '#bbf7d0' }};padding:.25rem .5rem;font-size:.75rem;" onclick="toggleCronJob({{ $cron->id }})" title="{{ $cron->is_active ? 'تعطيل' : 'تفعيل' }}">
                                                <i class="fas fa-{{ $cron->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                            <button class="btn btn-sm" style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;padding:.25rem .5rem;font-size:.75rem;" onclick="deleteCronJob({{ $cron->id }})" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-robot fa-4x text-muted mb-3" style="opacity:.3;"></i>
                        <p class="text-muted" style="font-size:.9rem;">لا توجد مهام مجدولة</p>
                        <button class="btn btn-primary btn-sm" onclick="openCronModal()" style="padding:.4rem 1rem;">
                            <i class="fas fa-plus"></i> إضافة مهمة جديدة
                        </button>
                    </div>
                    @endif

                    <hr class="my-4">

                    <p style="font-size:.8rem;color:#6b7280;margin:0 0 .75rem 0;">أو استخدم هذه الأوامر في لوحة تحكم السيرفر (مثل aapanel):</p>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <div class="cron-card h-100">
                                <div class="cron-head">
                                    <div class="cron-title"><i class="fas fa-calendar-day"></i> نسخة يومية كاملة</div>
                                    <div class="cron-when"><i class="fas fa-clock me-1"></i> كل يوم 2:00 ص</div>
                                </div>
                                <div class="cron-code-wrap">
                                    <pre class="cron-code" style="padding: .5rem 2rem .5rem .5rem; font-size: .7rem;"><span class="p">$ </span>0 2 * * * cd /var/www/html && php artisan backup:database --type=full >> /dev/null 2>&1</pre>
                                    <button class="copy-btn" onclick="copyCode(this,'0 2 * * * cd /var/www/html && php artisan backup:database --type=full >> /dev/null 2>&1')" title="نسخ" style="top: .25rem; right: .25rem; width: 22px; height: 22px; font-size: .65rem;"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="cron-card h-100">
                                <div class="cron-head">
                                    <div class="cron-title"><i class="fas fa-stopwatch"></i> نسخ DB كل 6 ساعات</div>
                                    <div class="cron-when"><i class="fas fa-clock me-1"></i> كل 6 ساعات</div>
                                </div>
                                <div class="cron-code-wrap">
                                    <pre class="cron-code" style="padding: .5rem 2rem .5rem .5rem; font-size: .7rem;"><span class="p">$ </span>0 */6 * * * cd /var/www/html && php artisan backup:database --type=database >> /dev/null 2>&1</pre>
                                    <button class="copy-btn" onclick="copyCode(this,'0 */6 * * * cd /var/www/html && php artisan backup:database --type=database >> /dev/null 2>&1')" title="نسخ" style="top: .25rem; right: .25rem; width: 22px; height: 22px; font-size: .65rem;"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="cron-card h-100">
                                <div class="cron-head">
                                    <div class="cron-title"><i class="fas fa-broom"></i> تنظيف أسبوعي تلقائي</div>
                                    <div class="cron-when"><i class="fas fa-clock me-1"></i> كل أحد 3:00 ص</div>
                                </div>
                                <div class="cron-code-wrap">
                                    <pre class="cron-code" style="padding: .5rem 2rem .5rem .5rem; font-size: .7rem;"><span class="p">$ </span>0 3 * * 0 cd /var/www/html && php artisan backup:clean --days=30 >> /dev/null 2>&1</pre>
                                    <button class="copy-btn" onclick="copyCode(this,'0 3 * * 0 cd /var/www/html && php artisan backup:clean --days=30 >> /dev/null 2>&1')" title="نسخ" style="top: .25rem; right: .25rem; width: 22px; height: 22px; font-size: .65rem;"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:.7rem;padding:.75rem 1rem;display:flex;align-items:flex-start;gap:.5rem;">
                        <i class="fas fa-lightbulb" style="color:#f59e0b;margin-top:.1rem;"></i>
                        <p style="font-size:.78rem;color:#78350f;margin:0;line-height:1.6;">تأكد من تحديث مسار <code style="background:rgba(255,255,255,.6);padding:.1rem .35rem;border-radius:.3rem;">/var/www/html</code> إذا كان مسار تطبيقك مختلفاً.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- SSH LOGIN LOGS --}}
        <div class="col-12">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-header-left">
                        <div class="panel-icon" style="background:rgba(15,23,42,.08);color:#1e293b;"><i class="fas fa-terminal"></i></div>
                        <div class="panel-title">سجلات SSH</div>
                    </div>
                    <div style="display:flex;align-items:center;gap:.5rem;">
                        <span id="ssh-logs-count" style="font-size:.75rem;color:#6b7280;">آخر {{ count($sshLogs) }} حدث</span>
                        <button type="button" id="ssh-logs-refresh-btn" onclick="refreshSshLogs()" class="btn btn-sm btn-light" style="font-size:.72rem;">
                            <i class="fas fa-sync-alt"></i> تحديث
                        </button>
                    </div>
                </div>
                <div class="panel-body" style="padding:0;">
                    <div id="ssh-logs-content">
                    @if(count($sshLogs) > 0)
                    <div style="max-height:400px;overflow-y:auto;width:100%;">
                        <table class="table" style="font-size:.82rem;width:100%;margin-bottom:0;">
                            <thead style="position:sticky;top:0;background:#f9fafb;z-index:1;">
                                <tr>
                                    <th style="width:160px;">الوقت</th>
                                    <th style="width:90px;">النوع</th>
                                    <th style="width:120px;">المستخدم</th>
                                    <th style="width:130px;">IP</th>
                                    <th style="width:70px;">المنفذ</th>
                                    <th>الرسالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sshLogs as $log)
                                <tr style="vertical-align:middle;">
                                    <td style="white-space:nowrap;font-family:monospace;font-size:.78rem;direction:ltr;text-align:left;">{{ $log['timestamp'] }}</td>
                                    <td>
                                        @if($log['type'] === 'accepted')
                                            <span class="badge" style="background:#dcfce7;color:#166534;font-size:.7rem;">نجاح</span>
                                        @elseif($log['type'] === 'failed')
                                            <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:.7rem;">فشل</span>
                                        @elseif($log['type'] === 'invalid')
                                            <span class="badge" style="background:#ffedd5;color:#9a3412;font-size:.7rem;">غير معروف</span>
                                        @elseif(in_array($log['type'], ['closed','disconnected']))
                                            <span class="badge" style="background:#f3f4f6;color:#6b7280;font-size:.7rem;">إغلاق</span>
                                        @else
                                            <span class="badge" style="background:#e0f2fe;color:#075985;font-size:.7rem;">{{ $log['type'] }}</span>
                                        @endif
                                    </td>
                                    <td style="font-family:monospace;direction:ltr;text-align:left;">{{ $log['user'] ?? '-' }}</td>
                                    <td style="font-family:monospace;direction:ltr;text-align:left;">{{ $log['ip'] ?? '-' }}</td>
                                    <td style="font-family:monospace;direction:ltr;text-align:left;">{{ $log['port'] ?? '-' }}</td>
                                    <td style="color:#4b5563;font-size:.78rem;">{{ Str::limit($log['message'], 70) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="empty-state" style="padding:2rem 1rem;">
                        <i class="fas fa-terminal" style="font-size:2.5rem;"></i>
                        <p>لا توجد سجلات SSH متاحة أو لا توجد صلاحية قراءة ملفات السجلات.</p>
                    </div>
                    @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- SYSTEM INFO --}}
        <div class="col-12">
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-header-left">
                        <div class="panel-icon" style="background:rgba(15,23,42,.08);color:#1e293b;"><i class="fas fa-server"></i></div>
                        <div class="panel-title">معلومات النظام</div>
                    </div>
                    <span class="env-badge {{ config('app.env') === 'production' ? 'env-prod' : 'env-dev' }}">
                        <i class="fas fa-circle" style="font-size:.4rem;"></i>
                        {{ strtoupper(config('app.env')) }}
                    </span>
                </div>

                <div class="panel-body" style="padding: 0.75rem 1.25rem 1.25rem;">
                    <div class="row g-2">
                    {{-- Left Column in System Info --}}
                    <div class="col-sm-6">
                        {{-- Server --}}
                        <div style="margin-bottom: 0.75rem;">
                            <div style="padding:.2rem 1rem;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:#9ca3af;background:#fafafa;border-radius:.25rem;">السيرفر</div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fab fa-php"></i> PHP</div>
                                <div class="info-val">{{ $fullInfo['server']['php_version'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fab fa-laravel"></i> Laravel</div>
                                <div class="info-val">{{ $fullInfo['server']['laravel_version'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-terminal"></i> OS</div>
                                <div class="info-val">{{ $fullInfo['server']['os'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-globe"></i> WebServer</div>
                                <div class="info-val" style="max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;text-align:left;" title="{{ $fullInfo['server']['server_software'] }}">{{ $fullInfo['server']['server_software'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-folder"></i> المسار الجذري</div>
                                <div class="info-val" style="max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;text-align:left;" title="{{ $fullInfo['server']['document_root'] }}">{{ $fullInfo['server']['document_root'] }}</div>
                            </div>
                        </div>

                        {{-- Database --}}
                        <div style="margin-bottom: 0.75rem;">
                            <div style="padding:.2rem 1rem;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:#9ca3af;background:#fafafa;border-radius:.25rem;">قاعدة البيانات</div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-database"></i> النوع</div>
                                <div class="info-val">{{ strtoupper($fullInfo['database']['type']) }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-code-branch"></i> الإصدار</div>
                                <div class="info-val">{{ $fullInfo['database']['version'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-weight-hanging"></i> الحجم</div>
                                <div class="info-val">{{ $fullInfo['database']['size'] }}</div>
                            </div>
                        </div>

                        {{-- Environment --}}
                        <div style="margin-bottom: 0.75rem;">
                            <div style="padding:.2rem 1rem;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:#9ca3af;background:#fafafa;border-radius:.25rem;">بيئة التطبيق</div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-bug"></i> وضع التصحيح</div>
                                <div class="info-val">
                                    <span class="mbadge {{ config('app.debug') ? 'mbadge-full' : 'mbadge-db' }}" style="padding:.1rem .4rem;font-size:.7rem;">
                                        {{ config('app.debug') ? 'مفعّل' : 'معطّل' }}
                                    </span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-clock"></i> المنطقة الزمنية</div>
                                <div class="info-val">{{ config('app.timezone') }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-language"></i> اللغة</div>
                                <div class="info-val">{{ strtoupper(config('app.locale')) }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column in System Info --}}
                    <div class="col-sm-6">
                        {{-- Storage --}}
                        <div style="margin-bottom: 0.75rem;">
                            <div style="padding:.2rem 1rem;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:#9ca3af;background:#fafafa;border-radius:.25rem;">التخزين</div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-hdd"></i> الإجمالي</div>
                                <div class="info-val">{{ $fullInfo['storage']['disk_total'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-check-circle" style="color:#10b981;"></i> المتاح</div>
                                <div class="info-val" style="color:#10b981;">{{ $fullInfo['storage']['disk_free'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-folder-open"></i> ملفات التطبيق</div>
                                <div class="info-val">{{ $fullInfo['storage']['storage_size'] }}</div>
                            </div>
                            <div style="padding:.2rem 1rem .5rem;">
                                <div style="display:flex;justify-content:space-between;margin-bottom:.2rem;">
                                    <span style="font-size:.65rem;font-weight:600;color:#9ca3af;">استخدام القرص</span>
                                    <span style="font-size:.65rem;font-weight:700;color:{{ $usedPct >= 90 ? '#dc2626' : ($usedPct >= 70 ? '#d97706' : '#10b981') }};">{{ $usedPct }}%</span>
                                </div>
                                <div class="disk-bar-track" style="height:6px;margin-top:0;"><div class="disk-bar-fill {{ $diskBarClass }}" style="width:{{ $usedPct }}%"></div></div>
                            </div>
                        </div>

                        {{-- PHP Config --}}
                        <div style="margin-bottom: 0.75rem;">
                            <div style="padding:.2rem 1rem;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:#9ca3af;background:#fafafa;border-radius:.25rem;">إعدادات PHP</div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-memory"></i> حد الذاكرة</div>
                                <div class="info-val">{{ $fullInfo['php_config']['memory_limit'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-stopwatch"></i> أقصى تنفيذ</div>
                                <div class="info-val">{{ $fullInfo['php_config']['max_execution_time'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-upload"></i> أقصى رفع</div>
                                <div class="info-val">{{ $fullInfo['php_config']['upload_max_filesize'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-paper-plane"></i> أقصى POST</div>
                                <div class="info-val">{{ $fullInfo['php_config']['post_max_size'] }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-lbl"><i class="fas fa-list-ol"></i> Input Vars</div>
                                <div class="info-val">{{ $fullInfo['php_config']['max_input_vars'] }}</div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Extensions (Full width at bottom of grid) --}}
                    <div class="col-12">
                        <div style="padding:.2rem 1rem;font-size:.65rem;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:#9ca3af;background:#fafafa;border-radius:.25rem;">الامتدادات</div>
                        <div class="ext-grid" style="padding:0.5rem 1rem;gap:0.25rem;">
                            @foreach($fullInfo['extensions'] as $ext => $status)
                            <span class="ext-pill {{ $status === 'Installed' ? 'ext-ok' : 'ext-bad' }}" style="padding:.15rem .5rem;font-size:.65rem;">
                                <i class="fas {{ $status === 'Installed' ? 'fa-check' : 'fa-times' }}" style="font-size:.55rem;"></i>
                                {{ strtoupper($ext) }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- ═══════════ RESTORE MODAL ═══════════ --}}
<div class="modal fade" id="restoreModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-modal">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> تأكيد استعادة البيانات</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <i class="fas fa-history fa-3x text-warning mb-3 d-block"></i>
                <h6 class="fw-bold mb-3">هل أنت متأكد من الاستعادة؟</h6>
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:.75rem;padding:.85rem;text-align:right;font-size:.82rem;font-weight:600;color:#991b1b;margin-bottom:1rem;">
                    <i class="fas fa-radiation-alt me-1"></i> سيتم مسح قاعدة البيانات الحالية واستبدالها. لا يمكن التراجع عن هذا الإجراء!
                </div>
                <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:.65rem;padding:.75rem;text-align:right;">
                    <div style="font-size:.75rem;color:#9ca3af;margin-bottom:.25rem;">النسخة المحددة:</div>
                    <strong id="restoreFilename" class="text-dark" style="word-break:break-all;font-size:.85rem;"></strong>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 p-3">
                <button class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                <form id="restoreForm" method="POST" action="{{ route('control-style.maintenance.backup.restore') }}" class="m-0">
                    @csrf <input type="hidden" name="filename" id="restoreFilenameInput">
                    <button class="btn btn-warning rounded-pill px-4 fw-bold text-dark">
                        <i class="fas fa-check-circle me-1"></i> نعم، استعادة
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════ CRON JOB MODAL ═══════════ --}}
<div class="modal fade" id="cronModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-robot me-2"></i> إضافة مهمة مجدولة</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="cronForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم المهمة</label>
                        <input type="text" name="name" class="form-control" placeholder="مثال: نسخ احتياطي يومي" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">الأمر (Command)</label>
                        <textarea name="command" class="form-control" rows="3" placeholder="cd /var/www/html && php artisan backup:database --type=full" required></textarea>
                        <small class="text-muted">الأمر الذي سيتم تنفيذه</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">نوع الجدولة</label>
                            <select name="execute_cycle" class="form-select" required>
                                <option value="daily">يومي</option>
                                <option value="weekly">أسبوعي</option>
                                <option value="monthly">شهري</option>
                                <option value="custom">مخصص</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">تعبير Cron</label>
                            <input type="text" name="schedule" class="form-control" placeholder="0 2 * * *" required>
                            <small class="text-muted">مثال: 0 2 * * * (كل يوم 2:00 ص)</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">الوصف (اختياري)</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="وصف المهمة..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary" onclick="saveCronJob()">
                    <i class="fas fa-save me-1"></i> حفظ
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showToast(type, msg) {
    const el = document.createElement('div');
    el.style.cssText = 'position:fixed;top:1.25rem;left:50%;transform:translateX(-50%);z-index:9999;padding:.75rem 1.5rem;border-radius:.85rem;font-weight:700;font-size:.875rem;box-shadow:0 10px 30px rgba(0,0,0,.2);color:#fff;animation:toastIn .35s ease;white-space:nowrap;';
    el.style.background = type === 'success' ? '#059669' : '#dc2626';
    el.innerHTML = (type === 'success' ? '✓ ' : '✕ ') + msg;
    document.body.appendChild(el);
    const style = document.createElement('style');
    style.textContent = '@keyframes toastIn{from{opacity:0;transform:translateX(-50%) translateY(-10px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}';
    document.head.appendChild(style);
    setTimeout(() => { el.style.opacity = '0'; el.style.transition = 'opacity .3s'; setTimeout(() => el.remove(), 300); }, 3000);
}

function deleteBackup(filename) {
    if (!confirm('حذف النسخة الاحتياطية نهائياً:\n' + filename + '؟')) return;
    const btn = event.currentTarget;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    btn.disabled = true;
    fetch('{{ route("control-style.maintenance.backup.delete") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ filename })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) { showToast('success', d.message || 'تم الحذف بنجاح'); setTimeout(() => location.reload(), 1000); }
        else { showToast('error', d.message || 'فشل الحذف'); btn.innerHTML = '<i class="fas fa-trash-alt"></i>'; btn.disabled = false; }
    })
    .catch(() => { showToast('error', 'خطأ غير متوقع'); btn.innerHTML = '<i class="fas fa-trash-alt"></i>'; btn.disabled = false; });
}

function restoreBackup(filename) {
    document.getElementById('restoreFilename').textContent = filename;
    document.getElementById('restoreFilenameInput').value = filename;
    new bootstrap.Modal(document.getElementById('restoreModal')).show();
}

function copyCode(btn, text) {
    navigator.clipboard.writeText(text).then(() => {
        btn.classList.add('done'); btn.innerHTML = '<i class="fas fa-check"></i>';
        showToast('success', 'تم النسخ إلى الحافظة ✓');
        setTimeout(() => { btn.classList.remove('done'); btn.innerHTML = '<i class="fas fa-copy"></i>'; }, 2000);
    }).catch(() => showToast('error', 'تعذّر النسخ'));
}

// Cron Job Functions
function openCronModal() {
    document.getElementById('cronForm').reset();
    new bootstrap.Modal(document.getElementById('cronModal')).show();
}

function syncCrontab() {
    if (!confirm('هل تريد استيراد المهام من crontab السيرفر؟')) return;

    const btn = event.currentTarget;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الاستيراد...';
    btn.disabled = true;

    fetch('{{ route("control-style.maintenance.cron-jobs.sync") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showToast('success', d.message);
            if (d.output) {
                alert('النتيجة:\n' + d.output);
            }
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', d.message);
            btn.innerHTML = '<i class="fas fa-sync"></i> استيراد من Crontab';
            btn.disabled = false;
        }
    })
    .catch(() => {
        showToast('error', 'خطأ غير متوقع');
        btn.innerHTML = '<i class="fas fa-sync"></i> استيراد من Crontab';
        btn.disabled = false;
    });
}

function saveCronJob() {
    const form = document.getElementById('cronForm');
    const formData = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
    btn.disabled = true;

    fetch('{{ route("control-style.maintenance.cron-jobs.store") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: formData
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showToast('success', d.message);
            bootstrap.Modal.getInstance(document.getElementById('cronModal')).hide();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', d.message);
            btn.innerHTML = '<i class="fas fa-save"></i> حفظ';
            btn.disabled = false;
        }
    })
    .catch(() => {
        showToast('error', 'خطأ غير متوقع');
        btn.innerHTML = '<i class="fas fa-save"></i> حفظ';
        btn.disabled = false;
    });
}

function deleteCronJob(id) {
    if (!confirm('هل أنت متأكد من حذف هذه المهمة المجدولة؟')) return;
    
    fetch('{{ route("control-style.maintenance.cron-jobs.delete", "") }}' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showToast('success', d.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', d.message);
        }
    })
    .catch(() => showToast('error', 'خطأ غير متوقع'));
}

function toggleCronJob(id) {
    fetch('{{ route("control-style.maintenance.cron-jobs.toggle", "") }}' + id, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showToast('success', d.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', d.message);
        }
    })
    .catch(() => showToast('error', 'خطأ غير متوقع'));
}

function runCronJob(id) {
    if (!confirm('هل تريد تشغيل هذه المهمة الآن؟')) return;

    fetch('{{ route("control-style.maintenance.cron-jobs.run", "") }}' + id, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showToast('success', d.message);
            if (d.output) {
                alert('النتيجة:\n' + d.output);
            }
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', d.message);
            if (d.output) {
                alert('الخطأ:\n' + d.output);
            }
        }
    })
    .catch(() => showToast('error', 'خطأ غير متوقع'));
}

// Maintenance Mode Functions (times are typed and shown in Cairo time; the server converts them)
function maintenanceBox(color, icon, html) {
    const styles = {
        green: 'background:#dcfce7;border-color:#bbf7d0;color:#166534;',
        amber: 'background:#fef3c7;border-color:#fde68a;color:#92400e;',
        blue: 'background:#dbeafe;border-color:#bfdbfe;color:#1e40af;',
    };
    return `<div class="alert" style="${styles[color]}"><i class="fas ${icon} ml-2"></i>${html}</div>`;
}

function loadMaintenanceStatus() {
    fetch('{{ route("control-style.maintenance.settings") }}')
        .then(r => r.json())
        .then(d => {
            const statusDiv = document.getElementById('maintenance-status');
            const typeText = d.maintenance_type === 'coming_soon' ? 'قريباً' : 'الصيانة';
            const untilText = d.until ? ` — ينتهي ${d.until.text}` : '';
            if (d.state === 'scheduled') {
                statusDiv.innerHTML = maintenanceBox('blue', 'fa-calendar-alt', `<strong>مجدول: وضع ${typeText} يبدأ ${d.from.text}</strong>${untilText}<br><small>الموقع شغال عادي لحد ميعاد البداية (بتوقيت مصر)</small>`);
            } else if (d.state === 'active') {
                statusDiv.innerHTML = maintenanceBox('amber', 'fa-exclamation-triangle', `<strong>الوضع الحالي: ${typeText}</strong>${untilText}`);
            } else {
                statusDiv.innerHTML = maintenanceBox('green', 'fa-check-circle', 'الموقع يعمل بشكل طبيعي');
            }
            if (d.state !== 'off') {
                document.getElementById('maintenance-type').value = d.maintenance_type;
                document.getElementById('maintenance-from').value = d.from ? d.from.input : '';
                document.getElementById('maintenance-until').value = d.until ? d.until.input : '';
            }
        })
        .catch(() => {
            document.getElementById('maintenance-status').innerHTML = '<div class="alert alert-danger">خطأ في تحميل حالة الصيانة</div>';
        });
}

function enableMaintenance() {
    const type = document.getElementById('maintenance-type').value;
    const from = document.getElementById('maintenance-from').value;
    const until = document.getElementById('maintenance-until').value;

    const question = from
        ? 'هل أنت متأكد من جدولة وضع الصيانة؟ الموقع سيتوقف عن الزوار في ميعاد البداية.'
        : 'هل أنت متأكد من تفعيل وضع الصيانة؟ سيتم إيقاف الموقع عن الزوار الآن.';
    if (!confirm(question)) return;

    const data = { type };
    if (from) data.from = from;
    if (until) data.until = until;

    fetch('{{ route("control-style.maintenance.enable") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showToast('success', d.message);
            loadMaintenanceStatus();
        } else {
            showToast('error', d.message || Object.values(d.errors || {}).flat()[0] || 'خطأ غير متوقع');
        }
    })
    .catch(() => showToast('error', 'خطأ غير متوقع'));
}

function disableMaintenance() {
    if (!confirm('هل أنت متأكد من تعطيل وضع الصيانة؟ سيتم إلغاء أي جدولة أيضاً.')) return;

    fetch('{{ route("control-style.maintenance.disable") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showToast('success', d.message);
            document.getElementById('maintenance-from').value = '';
            document.getElementById('maintenance-until').value = '';
            loadMaintenanceStatus();
        } else {
            showToast('error', d.message);
        }
    })
    .catch(() => showToast('error', 'خطأ غير متوقع'));
}

function refreshSshLogs() {
    const btn = document.getElementById('ssh-logs-refresh-btn');
    const icon = btn ? btn.querySelector('i') : null;
    if (btn) { btn.disabled = true; }
    if (icon) { icon.classList.add('fa-spin'); }

    fetch('{{ route('control-style.maintenance.ssh-logs') }}')
        .then(r => r.json())
        .then(d => {
            const content = document.getElementById('ssh-logs-content');
            const count = document.getElementById('ssh-logs-count');
            if (content) { content.innerHTML = renderSshLogsTable(d.logs); }
            if (count) { count.textContent = 'آخر ' + (d.count || 0) + ' حدث'; }
            showToast('success', 'تم تحديث سجلات SSH');
        })
        .catch(() => showToast('error', 'فشل تحديث سجلات SSH'))
        .finally(() => {
            if (btn) { btn.disabled = false; }
            if (icon) { icon.classList.remove('fa-spin'); }
        });
}

function renderSshLogsTable(logs) {
    if (!logs || logs.length === 0) {
        return '<div class="empty-state" style="padding:2rem 1rem;"><i class="fas fa-terminal" style="font-size:2.5rem;"></i><p>لا توجد سجلات SSH متاحة أو لا توجد صلاحية قراءة ملفات السجلات.</p></div>';
    }

    const rows = logs.map(log => {
        let badge = '';
        if (log.type === 'accepted') {
            badge = '<span class="badge" style="background:#dcfce7;color:#166534;font-size:.7rem;">نجاح</span>';
        } else if (log.type === 'failed') {
            badge = '<span class="badge" style="background:#fee2e2;color:#991b1b;font-size:.7rem;">فشل</span>';
        } else if (log.type === 'invalid') {
            badge = '<span class="badge" style="background:#ffedd5;color:#9a3412;font-size:.7rem;">غير معروف</span>';
        } else if (['closed','disconnected'].includes(log.type)) {
            badge = '<span class="badge" style="background:#f3f4f6;color:#6b7280;font-size:.7rem;">إغلاق</span>';
        } else {
            badge = '<span class="badge" style="background:#e0f2fe;color:#075985;font-size:.7rem;">' + (log.type || 'other') + '</span>';
        }

        const user = log.user || '-';
        const ip = log.ip || '-';
        const port = log.port || '-';
        const msg = log.message ? (log.message.length > 70 ? log.message.substring(0, 67) + '...' : log.message) : '';

        return '<tr style="vertical-align:middle;">' +
            '<td style="white-space:nowrap;font-family:monospace;font-size:.78rem;direction:ltr;text-align:left;">' + (log.timestamp || '-') + '</td>' +
            '<td>' + badge + '</td>' +
            '<td style="font-family:monospace;direction:ltr;text-align:left;">' + user + '</td>' +
            '<td style="font-family:monospace;direction:ltr;text-align:left;">' + ip + '</td>' +
            '<td style="font-family:monospace;direction:ltr;text-align:left;">' + port + '</td>' +
            '<td style="color:#4b5563;font-size:.78rem;">' + msg + '</td>' +
        '</tr>';
    }).join('');

    return '<div style="max-height:400px;overflow-y:auto;width:100%;">' +
        '<table class="table" style="font-size:.82rem;width:100%;margin-bottom:0;">' +
            '<thead style="position:sticky;top:0;background:#f9fafb;z-index:1;">' +
                '<tr>' +
                    '<th style="width:160px;">الوقت</th>' +
                    '<th style="width:90px;">النوع</th>' +
                    '<th style="width:120px;">المستخدم</th>' +
                    '<th style="width:130px;">IP</th>' +
                    '<th style="width:70px;">المنفذ</th>' +
                    '<th>الرسالة</th>' +
                '</tr>' +
            '</thead>' +
            '<tbody>' + rows + '</tbody>' +
        '</table>' +
    '</div>';
}

// Load maintenance status on page load
loadMaintenanceStatus();

// Staggered entry animations
document.addEventListener('DOMContentLoaded', () => {
    const els = document.querySelectorAll('.stat-card, .panel, .tool-card, .cron-card');
    els.forEach((el, i) => {
        el.style.cssText += `opacity:0;transform:translateY(20px);transition:opacity .5s ease ${i*0.06}s,transform .5s ease ${i*0.06}s`;
    });
    requestAnimationFrame(() => requestAnimationFrame(() => {
        els.forEach(el => { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; });
    }));
});
</script>
@endpush
@endsection
