<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttributeRequest;
use App\Http\Requests\UpdateAttributeRequest;
use App\Models\Attribute;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    public function index()
    {
        $attributes = Attribute::withCount('values')->orderBy('order')->paginate(20);
        return view('admin.attributes.index', compact('attributes'));
    }

    public function create()
    {
        return view('admin.attributes.create');
    }

    public function store(StoreAttributeRequest $request)
    {
        $data = $request->validated();
        $data['is_filterable'] = $request->boolean('is_filterable');
        $data['is_visible'] = $request->boolean('is_visible');
        if (empty($data['slug'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name_ar'] ?: $data['name_en'] ?: 'attr-' . time());
        }

        $attribute = Attribute::create($data);

        // Handle values
        if ($request->has('values')) {
            foreach ($request->values as $order => $value) {
                if (!empty($value['value_ar'])) {
                    $attribute->values()->create([
                        'value_ar' => $value['value_ar'],
                        'value_en' => $value['value_en'] ?? null,
                        'color_code' => $value['color_code'] ?? null,
                        'order' => $order,
                        'is_active' => true,
                    ]);
                }
            }
        }

        return redirect()->route('control-style.attributes.edit', $attribute)
            ->with('success', 'تم إضافة الخاصية بنجاح');
    }

    public function edit(Attribute $attribute)
    {
        $attribute->load('values');
        $valuesJson = json_encode($attribute->values->map(function($v) {
            return [
                'id' => $v->id,
                'value_ar' => $v->value_ar,
                'value_en' => $v->value_en ?? '',
                'color_code' => $v->color_code ?? '',
                'is_active' => $v->is_active,
            ];
        })->toArray());
        return view('admin.attributes.edit', compact('attribute', 'valuesJson'));
    }

    public function update(UpdateAttributeRequest $request, Attribute $attribute)
    {
        $data = $request->validated();
        $data['is_filterable'] = $request->boolean('is_filterable');
        $data['is_visible'] = $request->boolean('is_visible');
        if (empty($data['slug'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name_ar'] ?: $data['name_en'] ?: 'attr-' . $attribute->id);
        }

        $attribute->update($data);

        // Update existing values and add new ones
        $existingIds = [];
        if ($request->has('values')) {
            foreach ($request->values as $order => $value) {
                if (!empty($value['value_ar'])) {
                    if (!empty($value['id'])) {
                        $attrValue = $attribute->values()->find($value['id']);
                        if ($attrValue) {
                            $attrValue->update([
                                'value_ar' => $value['value_ar'],
                                'value_en' => $value['value_en'] ?? null,
                                'color_code' => $value['color_code'] ?? null,
                                'order' => $order,
                                'is_active' => isset($value['is_active']),
                            ]);
                            $existingIds[] = $attrValue->id;
                        }
                    } else {
                        $attrValue = $attribute->values()->create([
                            'value_ar' => $value['value_ar'],
                            'value_en' => $value['value_en'] ?? null,
                            'color_code' => $value['color_code'] ?? null,
                            'order' => $order,
                            'is_active' => true,
                        ]);
                        $existingIds[] = $attrValue->id;
                    }
                }
            }
        }

        // Delete removed values
        $attribute->values()->whereNotIn('id', $existingIds)->delete();

        return redirect()->route('control-style.attributes.edit', $attribute)
            ->with('success', 'تم تحديث الخاصية بنجاح');
    }

    public function destroy(Attribute $attribute)
    {
        $attribute->values()->delete();
        $attribute->delete();

        return redirect()->route('control-style.attributes.index')
            ->with('success', 'تم حذف الخاصية بنجاح');
    }
}
