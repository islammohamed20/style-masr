@extends('layouts.admin')

@section('title', 'تعديل خاصية: ' . $attribute->name_ar)

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">تعديل خاصية: {{ $attribute->name_ar }}</h3>
        <a href="{{ route('control-style.attributes.index') }}" class="btn-outline text-sm">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.attributes.update', $attribute) }}" x-data="attributeForm()">
            @csrf
            @method('PUT')
            @include('admin.attributes._form', ['attribute' => $attribute])
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
function attributeForm() {
    return {
        values: {!! $valuesJson !!},
        type: '{{ $attribute->type }}',
        addValue() {
            this.values.push({ value_ar: '', value_en: '', color_code: '' });
        },
        removeValue(index) {
            this.values.splice(index, 1);
        },
        init() {
            this.$nextTick(() => {
                this.initSortable();
            });
        },
        initSortable() {
            const el = document.getElementById('sortable-values');
            if (!el) return;
            Sortable.create(el, {
                handle: '.sort-handle',
                animation: 150,
                ghostClass: 'opacity-50',
                onEnd: () => {
                    const items = el.querySelectorAll('.draggable-value');
                    const newValues = [];
                    items.forEach(item => {
                        const idx = parseInt(item.dataset.index);
                        newValues.push(this.values[idx]);
                    });
                    this.values = newValues;
                }
            });
        }
    }
}
</script>
@endpush
