@extends('layouts.admin')

@section('title', 'صفحة منتجات SHEIN - لوحة التحكم')

@push('styles')
<style>
.product-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}
.product-card .product-actions {
    opacity: 0;
    transition: opacity 0.2s;
}
.product-card:hover .product-actions {
    opacity: 1;
}
.product-card img {
    transition: transform 0.3s;
}
.product-card:hover img {
    transform: scale(1.05);
}
@media (max-width: 767.98px) {
    .shein-stats-icon {
        width: 36px !important;
        height: 36px !important;
        padding: 8px !important;
        font-size: 14px !important;
    }
    .shein-stats-icon i {
        font-size: 14px !important;
    }
    .shein-log-stream {
        font-size: 11px !important;
        padding: 8px !important;
        max-height: 180px !important;
    }
    .shein-categories-table thead { display: none; }
    .shein-categories-table tr {
        display: flex;
        flex-direction: column;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        margin-bottom: 8px;
        padding: 8px;
    }
    .shein-categories-table td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: none !important;
        padding: 6px 4px !important;
        text-align: right !important;
    }
    .shein-categories-table td::before {
        content: attr(data-label);
        font-weight: 600;
        font-size: 12px;
        color: #6b7280;
        white-space: nowrap;
    }
    .shein-categories-table td[data-label=""]::before {
        display: none;
    }
}
</style>
@endpush

@section('content')
    {{-- Header --}}
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-pink-600 rounded-3 d-flex align-items-center justify-content-center text-white fs-5 flex-shrink-0" style="width: 40px; height: 40px;">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div>
                        <h1 class="fs-5 fw-bold mb-0">إدارة منتجات SHEIN</h1>
                        <p class="text-muted small d-none d-sm-block mb-0">جلب المنتجات من تطبيق SHEIN عبر Reqable Traffic</p>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('control-style.shein.traffic-products') }}" class="btn btn-sm" style="background: #10b981; color: white; border: none;">
                        <i class="fas fa-wifi"></i> منتجات Traffic
                    </a>
                    <a href="{{ route('control-style.shein.settings') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-cog"></i> إعدادات العملة
                    </a>
                    <a href="{{ route('control-style.shein.brightdata-sync') }}" class="btn btn-sm" style="background: #1e3a8a; color: white; border: none;">
                        <i class="fas fa-sync-alt"></i> BrightData Sync
                    </a>
                    <a href="{{ route('control-style.categories.index') }}" class="btn btn-dark btn-sm">
                        <i class="fas fa-folder"></i> إدارة التصنيفات
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Traffic Products Quick Stats --}}
    <div class="row g-3 mb-4">
        @php
        $trafficCount = \App\Models\ReqableTraffic::where('status', 200)->count();
        $importedCount = \App\Models\Product::where('sku', 'like', 'SHEIN-%')->count();
        @endphp
        <div class="col-12 col-md-6 col-lg-3">
            <div class="admin-card">
                <div class="admin-card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fs-4 fs-md-3 fw-bold text-success">{{ $trafficCount }}</div>
                            <div class="small text-muted">سجلات Traffic</div>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3 shein-stats-icon d-flex align-items-center justify-content-center">
                            <i class="fas fa-wifi text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="admin-card">
                <div class="admin-card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fs-4 fs-md-3 fw-bold text-primary">{{ $importedCount }}</div>
                            <div class="small text-muted">منتجات مستوردة</div>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 shein-stats-icon d-flex align-items-center justify-content-center">
                            <i class="fas fa-box text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="admin-card">
                <div class="admin-card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fs-4 fs-md-3 fw-bold" style="color: #9333ea;">{{ count($sheinCategories) }}</div>
                            <div class="small text-muted">تصنيفات مرتبطة</div>
                        </div>
                        <div class="rounded-circle p-3 shein-stats-icon d-flex align-items-center justify-content-center" style="background-color: rgba(147, 51, 234, 0.1);">
                            <i class="fas fa-folder-open" style="color: #9333ea;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="admin-card">
                <div class="admin-card-body">
                    <a href="{{ route('control-style.shein.traffic-products') }}" class="text-decoration-none">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="fs-6 fs-md-3 fw-bold text-pink">عرض المنتجات</div>
                                <div class="small text-muted">من Traffic الحالي</div>
                            </div>
                            <div class="bg-pink bg-opacity-10 rounded-circle p-3 shein-stats-icon d-flex align-items-center justify-content-center">
                                <i class="fas fa-arrow-left text-pink"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Categories Table --}}
    @if($sheinCategories && count($sheinCategories) > 0)
    <div class="admin-card mb-6">
        <div class="admin-card-header">
            <h2 class="text-lg font-bold">
                <i class="fas fa-folder-open text-pink-600 ml-2"></i>
                التصنيفات المرتبطة بـ SHEIN
            </h2>
            <span class="text-sm text-gray-500">إجمالي: {{ count($sheinCategories) }} تصنيف</span>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table shein-categories-table">
                <thead>
                    <tr>
                        <th>اسم التصنيف</th>
                        <th>تصنيف الأب</th>
                        <th class="text-center">الترتيب</th>
                        <th class="text-center">عدد المنتجات المخزنة</th>
                        <th class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sheinCategories as $cat)
                    <tr>
                        <td data-label="الاسم" class="px-4 py-3">
                            <div class="font-bold text-gray-900">{{ $cat->name_ar }}</div>
                            @if($cat->slug)
                            <div class="text-xs text-gray-400">{{ $cat->slug }}</div>
                            @endif
                        </td>
                        <td data-label="الأب" class="px-4 py-3 text-gray-600">
                            {{ $cat->parent?->name_ar ?? '—' }}
                        </td>
                        <td data-label="الترتيب" class="px-4 py-3 text-center text-gray-600">{{ $cat->order }}</td>
                        <td data-label="المخزنة" class="px-4 py-3 text-center">
                            <span class="font-bold {{ $cat->stored_count > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                {{ $cat->stored_count }}
                            </span>
                        </td>
                        <td data-label="" class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                {{-- زر عرض المنتجات --}}
                                <a href="{{ route('control-style.shein.category.products', $cat) }}" class="px-3 py-1.5 bg-blue-100 text-blue-700 text-xs rounded-lg hover:bg-blue-200 transition font-bold" title="عرض المنتجات"
                                   onclick="appendSheinLog('view', @js($cat->name_ar), 'تم فتح صفحة منتجات التصنيف');">
                                    <i class="fas fa-list"></i>
                                </a>
                                
                                {{-- زر مسح المنتجات --}}
                                @if($cat->stored_count > 0)
                                  <form method="POST" action="{{ route('control-style.shein.category.clear', $cat) }}" class="inline" 
                                      onsubmit="if(!confirm('هل أنت متأكد من مسح {{ $cat->stored_count }} منتج من هذا التصنيف؟')) return false; appendSheinLog('clear', @js($cat->name_ar), 'تم الضغط على زر مسح منتجات التصنيف'); return true;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-700 text-xs rounded-lg hover:bg-red-200 transition font-bold" title="مسح جميع المنتجات">
                                        <i class="fas fa-trash"></i> مسح
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Logs Screen --}}
    <div class="admin-card mb-6" id="shein-logs-panel">
        <div class="admin-card-header d-flex align-items-center justify-content-between">
            <h2 class="text-lg font-bold mb-0">
                <i class="fas fa-satellite-dish text-pink-600 ml-2"></i>
                شاشة Logs — عمليات Traffic
            </h2>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSheinLogs()">
                <i class="fas fa-eraser"></i> مسح السجل
            </button>
        </div>
        <div class="admin-card-body text-center py-5" style="padding-top: 1rem !important; padding-bottom: 1rem !important;">
            <div id="shein-log-stream" class="shein-log-stream" style="background:#0f172a;color:#e2e8f0;border-radius:10px;padding:12px;max-height:240px;overflow:auto;text-align:right;font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;font-size:12px;line-height:1.7;">
                <div>[SYSTEM] في انتظار أحداث Traffic من التابلت...</div>
            </div>
        </div>
    </div>

<script>
function sheinLogTime() {
    const d = new Date();
    return d.toLocaleTimeString('ar-EG', { hour12: false });
}

function appendSheinLog(action, category, message) {
    const stream = document.getElementById('shein-log-stream');
    if (!stream) return;

    const actionLabels = {
        sync: 'SYNC',
        clear: 'CLEAR',
        view: 'VIEW',
        usage: 'USAGE',
        cart: 'CART'
    };

    const badge = actionLabels[action] || 'INFO';
    const line = document.createElement('div');
    line.textContent = `[${sheinLogTime()}] [${badge}] [${category || 'عام'}] ${message}`;
    stream.appendChild(line);
    stream.scrollTop = stream.scrollHeight;
}

let sheinLogCursor = null;
let sheinLogPollingStarted = false;

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function paintServerLogs(lines) {
    const stream = document.getElementById('shein-log-stream');
    if (!stream) return;

    if (!Array.isArray(lines) || lines.length === 0) {
        stream.innerHTML = `<div>[${sheinLogTime()}] [SYSTEM] لا توجد أحداث جديدة حالياً.</div>`;
        return;
    }

    const html = lines.map((line) => {
        const txt = escapeHtml(line);
        return `<div>${txt}</div>`;
    }).join('');

    stream.innerHTML = html;
    stream.scrollTop = stream.scrollHeight;
}

function fetchSheinLogsRealtime() {
    const url = '/control-style/shein/logs-stream?lines=60' + (sheinLogCursor ? `&cursor=${sheinLogCursor}` : '');

    fetch(url, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then((res) => res.json())
    .then((data) => {
        if (!data || !data.success) return;
        sheinLogCursor = data.cursor || sheinLogCursor;
        paintServerLogs(data.logs || []);
    })
    .catch(() => {
        appendSheinLog('info', 'SYSTEM', 'تعذر تحديث الـ Logs اللحظية');
    });
}

function startSheinLogsRealtime() {
    if (sheinLogPollingStarted) return;
    sheinLogPollingStarted = true;

    fetchSheinLogsRealtime();
    setInterval(fetchSheinLogsRealtime, 3000);
}

function clearSheinLogs() {
    const stream = document.getElementById('shein-log-stream');
    if (!stream) return;
    stream.innerHTML = `<div>[${sheinLogTime()}] [SYSTEM] تم مسح عرض السجل المحلي. سيتم إعادة تحميل آخر أحداث السيرفر خلال ثوانٍ...</div>`;
}

function addToCart(itemId, name, price, image) {
    appendSheinLog('cart', itemId, 'محاولة إضافة منتج إلى السلة');
    fetch('/shein/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            item_id: itemId,
            name: name,
            price: price,
            image: image,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            appendSheinLog('cart', itemId, 'تمت إضافة المنتج إلى السلة بنجاح');
            alert('تمت إضافة المنتج للسلة بنجاح!');
        } else {
            appendSheinLog('cart', itemId, 'فشل الإضافة: ' + data.message);
            alert('حدث خطأ: ' + data.message);
        }
    })
    .catch(error => {
        appendSheinLog('cart', itemId, 'حدث خطأ أثناء إضافة المنتج للسلة');
        alert('حدث خطأ أثناء إضافة المنتج للسلة');
    });
}

document.addEventListener('DOMContentLoaded', function () {
    startSheinLogsRealtime();
});
</script>
@endsection