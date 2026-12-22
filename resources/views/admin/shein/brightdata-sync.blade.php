@extends('layouts.admin')

@section('title', 'BrightData Sync - مزامنة مخزون SHEIN')

@push('styles')
<style>
.bd-progress { height: 10px; border-radius: 999px; background: #e5e7eb; overflow: hidden; }
.bd-progress > div { height: 100%; background: linear-gradient(90deg,#1e3a8a,#3b82f6); transition: width .4s; }
.bd-log { font-size: 12px; max-height: 160px; overflow:auto; white-space: pre-wrap; direction: ltr; text-align: left; }
</style>
@endpush

@section('content')
<div x-data="bdSync()" x-init="init()">

    {{-- Header --}}
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center text-white fs-5 flex-shrink-0" style="width: 40px; height: 40px;">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <div>
                        <h1 class="fs-5 fw-bold mb-0">BrightData Sync</h1>
                        <p class="text-muted small d-none d-sm-block mb-0">مزامنة المخزون والمقاسات لمحصولات SHEIN عبر BrightData Web Unlocker</p>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('control-style.shein.index') }}" class="btn btn-dark btn-sm">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                    <button class="btn btn-sm text-white" style="background:#1e3a8a;border:none;" @click="startSync()" :disabled="running">
                        <i class="fas fa-play"></i> <span x-text="running ? 'جارٍ المزامنة...' : 'تشغيل مزامنة الآن'"></span>
                    </button>
                    <button class="btn btn-sm btn-danger" x-show="running" @click="stopSync()" :disabled="!running">
                        <i class="fas fa-stop"></i> إيقاف المزامنة
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Options + Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-3">
            <div class="admin-card h-100">
                <div class="admin-card-body">
                    <p class="text-muted small mb-1">إجمالي منتجات SHEIN</p>
                    <h3 class="fw-bold mb-0" x-text="counts.total"></h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="admin-card h-100">
                <div class="admin-card-body">
                    <p class="text-muted small mb-1">متوفر</p>
                    <h3 class="fw-bold mb-0 text-success" x-text="counts.in_stock"></h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="admin-card h-100">
                <div class="admin-card-body">
                    <p class="text-muted small mb-1">نفد</p>
                    <h3 class="fw-bold mb-0 text-danger" x-text="counts.out_of_stock"></h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="admin-card h-100">
                <div class="admin-card-body">
                    <p class="text-muted small mb-1">لم تُزامَن بعد</p>
                    <h3 class="fw-bold mb-0 text-warning" x-text="counts.never_synced"></h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Live monitoring --}}
    <div class="admin-card mb-4" x-show="batch">
        <div class="admin-card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0">حالة المزامنة الحالية</h5>
                <span class="badge" :class="{
                    'bg-primary': batch && batch.status==='running',
                    'bg-success': batch && batch.status==='completed',
                    'bg-warning': batch && batch.status==='partial',
                    'bg-danger': batch && batch.status==='failed'
                }" x-text="batch ? batch.status : ''"></span>
            </div>

            <div class="bd-progress mb-2">
                <div :style="`width:${batch ? batch.progress : 0}%`"></div>
            </div>

            <div class="row text-center g-2">
                <div class="col-6 col-md-3"><div class="text-muted small">المعالَج</div><div class="fw-bold" x-text="batch ? batch.processed : 0"></div></div>
                <div class="col-6 col-md-3"><div class="text-muted small">ناجح</div><div class="fw-bold text-success" x-text="batch ? batch.succeeded : 0"></div></div>
                <div class="col-6 col-md-3"><div class="text-muted small">فشل</div><div class="fw-bold text-danger" x-text="batch ? batch.failed : 0"></div></div>
                <div class="col-6 col-md-3"><div class="text-muted small">متجاوز</div><div class="fw-bold text-warning" x-text="batch ? batch.skipped : 0"></div></div>
            </div>

            <div class="mt-3" x-show="batch && batch.errors">
                <p class="small text-muted mb-1">آخر الأخطاء:</p>
                <div class="bd-log bg-light border rounded p-2" x-text="batch ? batch.errors : ''"></div>
            </div>
        </div>
    </div>

    {{-- Options --}}
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <h6 class="fw-bold mb-3">خيارات المزامنة</h6>
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label small">حجم الدفعة (batch size)</label>
                    <input type="number" min="1" max="100" class="form-control" x-model.number="batchSize">
                </div>
                <div class="col-12 col-md-4">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="bdForce" x-model="force">
                        <label class="form-check-label small" for="bdForce">تجاوز فاصل الـ 6 ساعات (إعادة مزامنة الكل)</label>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <button class="btn btn-primary w-100" @click="startSync()" :disabled="running">
                        <i class="fas fa-rocket"></i> إطلاق المزامنة
                    </button>
                </div>
            </div>
            <p class="small text-muted mt-2 mb-0">يتم توزيع المنتجات على قائمة انتظار (queue) وتُجلب عبر BrightData. لا يُستخدم أي متصفح chromium.</p>
        </div>
    </div>

    {{-- Batches history --}}
    <div class="admin-card">
        <div class="admin-card-body">
            <h6 class="fw-bold mb-3">سجلّ عمليات المزامنة</h6>
            @if($batches->isEmpty())
                <p class="text-muted small mb-0">لا توجد عمليات مزامنة سابقة.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>#</th><th>الحالة</th><th>الإجمالي</th><th>ناجح</th><th>فشل</th><th>متجاوز</th><th>بدأت</th><th>انتهت</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($batches as $b)
                            <tr>
                                <td>{{ $b->id }}</td>
                                <td>
                                    <span class="badge @if($b->status==='running') bg-primary @elseif($b->status==='completed') bg-success @elseif($b->status==='partial') bg-warning @elseif($b->status==='cancelled') bg-info @else bg-danger @endif">
                                        {{ $b->status }}
                                    </span>
                                </td>
                                <td>{{ $b->total }}</td>
                                <td class="text-success">{{ $b->succeeded }}</td>
                                <td class="text-danger">{{ $b->failed }}</td>
                                <td class="text-warning">{{ $b->skipped }}</td>
                                <td>{{ $b->started_at?->format('Y-m-d H:i') }}</td>
                                <td>{{ $b->finished_at?->format('Y-m-d H:i') ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function bdSync() {
    return {
        batch: null,
        counts: { total: 0, in_stock: 0, out_of_stock: 0, never_synced: 0 },
        batchSize: 20,
        force: false,
        running: false,
        timer: null,
        init() {
            this.refresh();
            this.timer = setInterval(() => this.refresh(), 3000);
        },
        refresh() {
            fetch('{{ route("control-style.shein.brightdata-sync.status") }}')
                .then(r => r.json())
                .then(d => {
                    this.counts = d.counts || this.counts;
                    this.batch = d.has_batch ? d.batch : null;
                    this.running = !!(this.batch && this.batch.status === 'running');
                })
                .catch(() => {});
        },
        startSync() {
            if (this.running) return;
            const fd = new FormData();
            fd.append('batch_size', this.batchSize);
            fd.append('force', this.force ? '1' : '0');
            fetch('{{ route("control-style.shein.brightdata-sync.start") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: fd
            })
            .then(() => { this.refresh(); this.timer = setInterval(() => this.refresh(), 3000); })
            .catch(() => alert('تعذّر تشغيل المزامنة'));
        },
        stopSync() {
            if (!this.running) return;
            if (!confirm('هل تريد إيقاف المزامنة الحالية وإلغاء المهام المتبقية؟')) return;
            const fd = new FormData();
            fetch('{{ route("control-style.shein.brightdata-sync.stop") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: fd
            })
            .then(() => { this.running = false; this.refresh(); })
            .catch(() => alert('تعذّر إيقاف المزامنة'));
        }
    }
}
</script>
@endpush
