<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminCustomMail;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function index()
    {
        $emails = EmailLog::with('user')->latest()->paginate(20);
        return view('admin.emails.index', compact('emails'));
    }

    public function show(EmailLog $emailLog)
    {
        return view('admin.emails.show', ['log' => $emailLog]);
    }

    public function compose()
    {
        $users = User::where('is_admin', 0)->orderBy('name')->get();
        $templates = EmailTemplate::active()->orderBy('name')->get();
        $templatesData = $templates->mapWithKeys(function($t) {
            return [$t->id => ['subject_ar' => $t->subject_ar, 'subject_en' => $t->subject_en, 'body_ar' => $t->body_ar, 'body_en' => $t->body_en]];
        })->toArray();
        return view('admin.emails.compose', compact('users', 'templates', 'templatesData'));
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'recipient_type' => 'required|in:single,all,customers',
            'user_id' => 'nullable|required_if:recipient_type,single|exists:users,id',
            'recipient_email' => 'nullable|required_if:recipient_type,customers|email',
            'recipient_name' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'template_id' => 'nullable|exists:email_templates,id',
        ]);

        $recipients = [];
        $templateName = null;

        if ($data['recipient_type'] === 'single' && !empty($data['user_id'])) {
            $user = User::find($data['user_id']);
            if ($user) {
                $recipients[] = [
                    'email' => $user->email,
                    'name' => $user->name,
                    'user_id' => $user->id,
                ];
            }
        } elseif ($data['recipient_type'] === 'customers' && !empty($data['recipient_email'])) {
            $recipients[] = [
                'email' => $data['recipient_email'],
                'name' => $data['recipient_name'] ?? $data['recipient_email'],
                'user_id' => null,
            ];
        } elseif ($data['recipient_type'] === 'all') {
            $users = User::where('is_admin', 0)->get();
            foreach ($users as $user) {
                $recipients[] = [
                    'email' => $user->email,
                    'name' => $user->name,
                    'user_id' => $user->id,
                ];
            }
        }

        if (!empty($data['template_id'])) {
            $template = EmailTemplate::find($data['template_id']);
            $templateName = $template?->name;
        }

        $successCount = 0;
        $failCount = 0;

        foreach ($recipients as $recipient) {
            try {
                Mail::to($recipient['email'], $recipient['name'])
                    ->send(new AdminCustomMail($data['subject'], $data['body'], $recipient['name']));

                EmailLog::create([
                    'user_id' => $recipient['user_id'],
                    'recipient_email' => $recipient['email'],
                    'recipient_name' => $recipient['name'],
                    'subject' => $data['subject'],
                    'body' => $data['body'],
                    'template_name' => $templateName,
                    'status' => 'sent',
                ]);
                $successCount++;
            } catch (\Exception $e) {
                EmailLog::create([
                    'user_id' => $recipient['user_id'],
                    'recipient_email' => $recipient['email'],
                    'recipient_name' => $recipient['name'],
                    'subject' => $data['subject'],
                    'body' => $data['body'],
                    'template_name' => $templateName,
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
                $failCount++;
            }
        }

        $message = "تم إرسال {$successCount} إيميل بنجاح";
        if ($failCount > 0) {
            $message .= "، فشل {$failCount} إيميل";
        }

        return redirect()->route('control-style.emails.index')
            ->with('success', $message);
    }

    public function resend(EmailLog $emailLog)
    {
        try {
            Mail::to($emailLog->recipient_email, $emailLog->recipient_name)
                ->send(new AdminCustomMail($emailLog->subject, $emailLog->body, $emailLog->recipient_name));

            $emailLog->update([
                'status' => 'sent',
                'error_message' => null,
            ]);

            return redirect()->route('control-style.emails.index')
                ->with('success', 'تم إعادة إرسال الإيميل بنجاح');
        } catch (\Exception $e) {
            $emailLog->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return redirect()->route('control-style.emails.index')
                ->with('error', 'فشل إعادة الإرسال: ' . $e->getMessage());
        }
    }
}
