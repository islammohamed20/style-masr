<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::orderBy('name')->paginate(20);
        return view('admin.email_templates.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.email_templates.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:email_templates,name',
            'subject_ar' => 'required|string|max:255',
            'subject_en' => 'nullable|string|max:255',
            'body_ar' => 'required|string',
            'body_en' => 'nullable|string',
            'placeholders' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        if (!empty($data['placeholders'])) {
            $data['placeholders'] = array_map('trim', explode(',', $data['placeholders']));
        } else {
            $data['placeholders'] = [];
        }

        $template = EmailTemplate::create($data);

        return redirect()->route('control-style.email-templates.edit', $template)
            ->with('success', 'تم إضافة القالب بنجاح');
    }

    public function edit(EmailTemplate $emailTemplate)
    {
        return view('admin.email_templates.edit', ['template' => $emailTemplate]);
    }

    public function update(Request $request, EmailTemplate $emailTemplate)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:email_templates,name,' . $emailTemplate->id,
            'subject_ar' => 'required|string|max:255',
            'subject_en' => 'nullable|string|max:255',
            'body_ar' => 'required|string',
            'body_en' => 'nullable|string',
            'placeholders' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        if (!empty($data['placeholders'])) {
            $data['placeholders'] = array_map('trim', explode(',', $data['placeholders']));
        } else {
            $data['placeholders'] = [];
        }

        $emailTemplate->update($data);

        return redirect()->route('control-style.email-templates.edit', $emailTemplate)
            ->with('success', 'تم تحديث القالب بنجاح');
    }

    public function destroy(EmailTemplate $emailTemplate)
    {
        $emailTemplate->delete();

        return redirect()->route('control-style.email-templates.index')
            ->with('success', 'تم حذف القالب بنجاح');
    }
}
