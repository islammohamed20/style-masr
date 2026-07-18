@extends('layouts.admin')

@section('title', 'تعديل منتج')

@section('content')
<div x-data="variantManager()">
@php
    $colorAttribute = isset($attributes) ? $attributes->firstWhere('type', 'color') : null;
    $sizeAttribute = isset($attributes)
        ? $attributes->first(function($attr) {
            if ($attr->type === 'color') return false;
            $slug = strtolower((string) ($attr->slug ?? ''));
            $nameAr = strtolower((string) ($attr->name_ar ?? ''));
            $nameEn = strtolower((string) ($attr->name_en ?? ''));
            return str_contains($slug, 'size')
                || str_contains($nameAr, 'مقاس')
                || str_contains($nameEn, 'size')
                || in_array($attr->type, ['button', 'select', 'radio'], true);
        })
        : null;
@endphp
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.products.update', $product) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.products._form')
        </form>
    </div>
</div>

{{-- ====== VARIANTS MANAGEMENT ====== --}}
<div class="admin-card mt-6">
    <div class="admin-card-header">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="fas fa-cubes"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">متغيرات المنتج</h3>
                <p class="text-sm text-gray-500">أضف الألوان والمقاسيس والخيارات المختلفة للمنتج</p>
            </div>
        </div>
    </div>
    <div class="admin-card-body">
        @if(isset($product) && $product->variants->count())
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>الخيارات</th>
                        <th>SKU</th>
                        <th>السعر</th>
                        <th>خصم</th>
                        <th>الكمية</th>
                        <th>الحالة</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($product->variants as $variant)
                    <tr>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                @php
                                    $vAttrs = $variant->attributes ?? [];
                                @endphp
                                @if(!empty($vAttrs) && isset($attributes))
                                    @foreach($attributes as $attr)
                                        @php $selectedValId = $vAttrs[$attr->id] ?? null; @endphp
                                        @if($selectedValId && $attr->values->firstWhere('id', $selectedValId))
                                            @php $sv = $attr->values->firstWhere('id', $selectedValId); @endphp
                                            <span class="text-xs bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full border border-gray-200">
                                                {{ $attr->name_ar }}: {{ $sv->value_ar }}
                                            </span>
                                        @endif
                                    @endforeach
                                @endif
                                @if($variant->name_ar)
                                <span class="text-xs font-bold text-gray-900 px-2 py-0.5">{{ $variant->name_ar }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-sm text-gray-600">{{ $variant->sku ?? '—' }}</td>
                        <td class="text-sm font-bold">{{ number_format($variant->price ?? $product->price, 0) }} ج.م</td>
                        <td class="text-sm">{{ $variant->sale_price ? number_format($variant->sale_price, 0) . ' ج.م' : '—' }}</td>
                        <td class="text-sm">{{ $variant->stock_quantity ?? 0 }}</td>
                        <td>
                            @if($variant->is_active)
                            <span class="badge badge-success">نشط</span>
                            @else
                            <span class="badge badge-danger">غير نشط</span>
                            @endif
                        </td>
                        <td class="text-left">
                            <div class="flex items-center gap-1">
                                <button type="button" @click="openEdit({{ $variant->id }})"
                                        class="text-sm text-amber-600 hover:text-amber-800 p-1.5 rounded-lg hover:bg-amber-50 transition"
                                        title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('control-style.products.variants.destroy', [$product, $variant]) }}" method="POST"
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا المتغير؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-red-500 hover:text-red-700 p-1.5 rounded-lg hover:bg-red-50 transition" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8 text-gray-400">
            <i class="fas fa-cubes text-4xl mb-3 block"></i>
            <p>لا يوجد متغيرات بعد. أضف متغيرات للمنتج ليتمكن العملاء من اختيار الألوان والمقاسيس.</p>
        </div>
        @endif

        <div class="mt-4">
            <button type="button" @click="openCreate()"
                    class="btn-primary btn-primary-gold text-sm">
                <i class="fas fa-plus-circle"></i> إضافة متغير جديد
            </button>
        </div>
    </div>
</div>

{{-- ====== VARIANT FORM MODAL ====== --}}
<div x-show="modalOpen" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
     @keydown.escape="closeModal()"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto"
         @click.stop>
        <form id="variantForm" action="" method="POST" enctype="multipart/form-data" data-skip-save="true">
            @csrf
            <input type="hidden" name="_method" value="POST" id="formMethod">
            <input type="hidden" name="bulk_mode" x-model="form.bulk_mode">

            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <h4 class="text-lg font-bold text-gray-900" x-text="formTitle"></h4>
                <button type="button" @click="closeModal()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
            </div>

<div class="p-5 space-y-4">
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-sm text-amber-900">
                    <p class="font-bold mb-1">ملاحظة</p>
                    <p x-show="!form.bulk_mode">سيتم توليد SKU تلقائيًا من خصائص المتغير، وسيتم نسخ السعر وسعر التخفيض من المنتج الرئيسي تلقائيًا.</p>
                    <p x-show="form.bulk_mode">اختر لونًا واحدًا ثم أضف عدة مقاسات، كل مقاس بمخزون مستقل. يمكنك رفع أكثر من صورة لنفس اللون.</p>
                </div>

                <div x-show="form.bulk_mode" class="space-y-4">
                    @if($colorAttribute)
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <label class="block text-sm font-bold text-gray-700 mb-2">اللون *</label>
                        <select name="color_value_id" x-model="form.color_value_id"
                                class="w-full rounded-xl border-gray-300 bg-white focus:border-amber-500 focus:ring-amber-500/20">
                            <option value="">-- اختر اللون --</option>
                            @foreach($colorAttribute->values as $val)
                            <option value="{{ $val->id }}">{{ $val->value_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    @if($sizeAttribute)
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-bold text-gray-700">المقاسات المتاحة ومخزون كل مقاس</p>
                            <button type="button" @click="addSizeRow()" class="text-sm text-amber-700 hover:text-amber-900 font-semibold">
                                <i class="fas fa-plus-circle"></i> إضافة مقاس
                            </button>
                        </div>
                        <div class="space-y-2">
                            <template x-for="(row, idx) in form.size_rows" :key="idx">
                                <div class="flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-3 py-2">
                                    {{-- المقاس --}}
                                    <div class="flex-1 min-w-0">
                                        <select :name="`size_rows[${idx}][size_value_id]`" x-model="row.size_value_id"
                                                class="w-full rounded-lg border-gray-300 bg-gray-50 text-sm focus:border-amber-500 focus:ring-amber-500/20">
                                            <option value="">المقاس</option>
                                            @foreach($sizeAttribute->values as $val)
                                            <option value="{{ $val->id }}">{{ $val->value_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- الكمية --}}
                                    <div class="w-20 flex-shrink-0">
                                        <input type="number" min="0"
                                               :name="`size_rows[${idx}][stock_quantity]`"
                                               x-model.number="row.stock_quantity"
                                               class="w-full rounded-lg border-gray-300 bg-gray-50 text-sm text-center focus:border-amber-500 focus:ring-amber-500/20"
                                               placeholder="الكمية">
                                    </div>
                                    {{-- حالة المخزون --}}
                                    <div class="w-28 flex-shrink-0">
                                        <select :name="`size_rows[${idx}][stock_status]`" x-model="row.stock_status"
                                                class="w-full rounded-lg border-gray-300 bg-gray-50 text-sm focus:border-amber-500 focus:ring-amber-500/20">
                                            <option value="in_stock">متوفر</option>
                                            <option value="out_of_stock">غير متوفر</option>
                                        </select>
                                    </div>
                                    {{-- نشط --}}
                                    <div class="flex-shrink-0">
                                        <input type="checkbox"
                                               :name="`size_rows[${idx}][is_active]`"
                                               x-model="row.is_active" value="1"
                                               title="نشط"
                                               class="w-4 h-4 rounded border-gray-400 text-amber-600 cursor-pointer">
                                    </div>
                                    {{-- حذف --}}
                                    <div class="flex-shrink-0">
                                        <button type="button" @click="removeSizeRow(idx)"
                                                class="w-7 h-7 flex items-center justify-center rounded-lg text-red-400 hover:text-red-600 hover:bg-red-50 transition">
                                            <i class="fas fa-times text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">كل صف هنا ينشئ متغيرًا جديدًا لنفس اللون مع مقاس ومخزون مستقل.</p>
                    </div>
                    @endif

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">صور اللون (متعددة)</label>
                        <input type="file" name="color_images[]" multiple accept="image/*"
                               class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800">
                        <p class="text-xs text-gray-500 mt-1">يمكنك رفع حتى 12 صورة لكل لون (حد أقصى 4MB للصورة).</p>
                    </div>
                </div>

                <div x-show="!form.bulk_mode">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">الكمية *</label>
                        <input type="number" min="0" name="stock_quantity" x-model.number="form.stock_quantity" required
                               class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">حالة المخزون *</label>
                        <select name="stock_status" x-model="form.stock_status" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
                            <option value="in_stock">متوفر</option>
                            <option value="out_of_stock">غير متوفر</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="block text-sm font-bold text-gray-700 mb-1">صورة المتغير</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800">
                </div>

                <div class="mt-3">
                    <label class="block text-sm font-bold text-gray-700 mb-1">صور اللون (متعددة)</label>
                    <input type="file" name="color_images[]" multiple accept="image/*"
                           class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800">
                    <p class="text-xs text-gray-500 mt-1">يمكنك رفع حتى 12 صورة لكل لون (حد أقصى 4MB للصورة).</p>
                </div>

                @if(isset($attributes) && $attributes->count())
                <div class="border-t border-gray-100 pt-4 mt-2">
                    <p class="text-sm font-bold text-gray-700 mb-3">خصائص المتغير (اختر قيمة واحدة لكل خاصية)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($attributes as $attr)
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs font-bold text-gray-800 mb-2">{{ $attr->name_ar }}</p>
                            <select :name="'variant_attributes[{{ $attr->id }}]'"
                                    x-model="form.attributes[{{ $attr->id }}]"
                                    class="w-full rounded-lg border-gray-200 bg-white text-sm focus:border-amber-500 focus:ring-amber-500/20">
                                <option value="">-- اختر --</option>
                                @foreach($attr->values as $val)
                                <option value="{{ $val->id }}">{{ $val->value_ar }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                </div>

                <div class="flex items-center gap-4 pt-2">
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" x-model="form.is_active"
                               class="rounded border-gray-400 text-amber-600">
                        نشط
                    </label>
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="is_default" value="1" x-model="form.is_default"
                               class="rounded border-gray-400 text-amber-600">
                        الافتراضي
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 justify-end p-5 border-t border-gray-100">
                <button type="button" @click="closeModal()"
                        class="btn-outline text-sm">إلغاء</button>
                <button type="submit" class="btn-primary btn-primary-gold text-sm">
                    <i class="fas fa-save"></i> حفظ
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
function variantManager() {
    return {
        modalOpen: false,
        formTitle: '',
        form: {
            bulk_mode: false,
            stock_quantity: 0,
            stock_status: 'in_stock',
            is_active: true,
            is_default: false,
            attributes: {},
            color_value_id: '',
            size_rows: []
        },
        openCreate() {
            this.formTitle = 'إضافة متغير جديد';
            document.getElementById('variantForm').action = '{{ route("control-style.products.variants.store", $product) }}';
            document.getElementById('formMethod').value = 'POST';
            this.resetForm();
            this.form.bulk_mode = true;
            if (this.form.size_rows.length === 0) {
                this.addSizeRow();
            }
            this.modalOpen = true;
            this.$nextTick(() => {
                const fileInput = document.querySelector('input[name="image"]');
                if (fileInput) fileInput.value = '';
            });
        },
        openEdit(variantId) {
            this.formTitle = 'تعديل المتغير';
            const updateRoute = '{{ route("control-style.products.variants.update", [$product, "__VARIANT__"]) }}'.replace('__VARIANT__', variantId);
            document.getElementById('variantForm').action = updateRoute;
            document.getElementById('formMethod').value = 'PUT';
            this.form.bulk_mode = false;
            @isset($product)
            const variants = {!! $variantsJson !!};
            const v = variants.find(v => v.id === variantId);
            if (v) {
                this.form.stock_quantity = v.stock_quantity || 0;
                this.form.stock_status = v.stock_status || 'in_stock';
                this.form.is_active = v.is_active;
                this.form.is_default = v.is_default || false;

                // Fill variant attributes
                if (v.attributes && typeof v.attributes === 'object') {
                    this.form.attributes = {};
                    for (const [attrId, valueId] of Object.entries(v.attributes)) {
                        this.form.attributes[attrId] = valueId;
                    }
                }
            }
            @endisset
            this.modalOpen = true;
            this.$nextTick(() => {
                const fileInput = document.querySelector('input[name="image"]');
                if (fileInput) fileInput.value = '';
            });
        },
        closeModal() {
            this.modalOpen = false;
        },
        resetForm() {
            this.form = {
                bulk_mode: false,
                stock_quantity: 0,
                stock_status: 'in_stock',
                is_active: true,
                is_default: false,
                attributes: {},
                color_value_id: '',
                size_rows: [],
            };
        },
        addSizeRow() {
            this.form.size_rows.push({
                size_value_id: '',
                stock_quantity: 0,
                stock_status: 'in_stock',
                is_active: true,
            });
        },
        removeSizeRow(index) {
            this.form.size_rows.splice(index, 1);
        },
    };
}
</script>
@endpush
