@extends('layouts.admin')

@section('title', 'إدارة مفاتيح المرور')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">إدارة مفاتيح المرور (Passkeys)</h3>
        <button onclick="showAddModal()" class="btn-primary btn-primary-gold text-sm">
            <i class="fas fa-plus"></i> إضافة مفتاح جديد
        </button>
    </div>
    <div class="admin-card-body">
        {{-- Info Banner --}}
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
            <div class="flex items-start gap-3">
                <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                <div class="text-sm text-blue-800">
                    <p class="font-bold mb-1">ما هي مفاتيح المرور (Passkeys)؟</p>
                    <p>مفاتيح المرور هي طريقة آمنة وسهلة لتسجيل الدخول باستخدام بصمة الإصبع أو Face ID أو PIN بدلاً من كلمة المرور التقليدية.</p>
                </div>
            </div>
        </div>

        {{-- HTTPS Warning --}}
        @if(request()->getScheme() !== 'https' && request()->getHost() !== 'localhost')
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
            <div class="flex items-start gap-3">
                <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5"></i>
                <div class="text-sm text-yellow-800">
                    <p class="font-bold mb-1">تنبيه: WebAuthn يتطلب HTTPS</p>
                    <p>مفاتيح المرور (Passkeys) تعمل فقط على اتصالات HTTPS أو localhost. حالياً أنت تستخدم {{ request()->getScheme() }}://{{ request()->getHost() }}.</p>
                    <p class="mt-2">لتفعيل Passkeys، يرجى:</p>
                    <ul class="list-disc list-inside mt-1 space-y-1">
                        <li>استخدام HTTPS مع شهادة SSL</li>
                        <li>أو العمل على localhost للاختبار</li>
                    </ul>
                </div>
            </div>
        </div>
        @endif

        {{-- Passkeys List --}}
        @if($passkeys->isEmpty())
        <div class="text-center py-12">
            <i class="fas fa-fingerprint text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 mb-2">لا توجد مفاتيح مرور مسجلة</p>
            <p class="text-sm text-gray-400 mb-4">أضف مفتاح مرور لتسجيل الدخول بسرعة وأمان</p>
            <button onclick="showAddModal()" class="btn-primary btn-primary-solid text-sm">
                <i class="fas fa-plus"></i> إضافة مفتاح جديد
            </button>
        </div>
        @else
        <div class="space-y-3">
            @foreach($passkeys as $passkey)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200 hover:border-[#C9A84C] transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#C9A84C]/10 flex items-center justify-center">
                        <i class="fas fa-fingerprint text-[#C9A84C] text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">{{ $passkey->name }}</h4>
                        <p class="text-sm text-gray-500">
                            آخر استخدام: {{ $passkey->last_used_at ? $passkey->last_used_at->diffForHumans() : 'لم يستخدم بعد' }}
                        </p>
                    </div>
                </div>
                <button onclick="deletePasskey({{ $passkey->id }}, '{{ $passkey->name }}')"
                        class="action-btn action-btn-delete">
                    <i class="fas fa-trash-alt"></i> حذف
                </button>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

{{-- Add Passkey Modal --}}
<div id="addModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold">إضافة مفتاح مرور جديد</h3>
            <button onclick="hideAddModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form id="addPasskeyForm" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">اسم المفتاح</label>
                <input type="text"
                       name="name"
                       id="passkeyName"
                       required
                       placeholder="مثال: هاتفي الشخصي"
                       class="input-field w-full px-4 py-3 rounded-xl">
            </div>

            <button type="submit"
                    id="registerBtn"
                    class="w-full gold-gradient text-white font-bold py-3 px-6 rounded-xl flex items-center justify-center gap-2">
                <i class="fas fa-fingerprint"></i>
                <span id="registerBtnText">تسجيل مفتاح مرور</span>
                <i class="fas fa-spinner spinner hidden" id="registerSpinner"></i>
            </button>

            <p class="text-xs text-gray-400 text-center">
                سيتم طلب بصمة الإصبع أو Face ID لتسجيل المفتاح
            </p>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
    document.getElementById('passkeyName').focus();
}

function hideAddModal() {
    document.getElementById('addModal').classList.add('hidden');
    document.getElementById('addPasskeyForm').reset();
}

document.getElementById('addPasskeyForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const name = document.getElementById('passkeyName').value;
    const btn = document.getElementById('registerBtn');
    const btnText = document.getElementById('registerBtnText');
    const spinner = document.getElementById('registerSpinner');

    btn.disabled = true;
    btnText.textContent = 'جاري التسجيل...';
    spinner.classList.remove('hidden');

    try {
        // Check if WebAuthn is supported
        if (!window.PublicKeyCredential || !navigator.credentials) {
            throw new Error('متصفحك لا يدعم WebAuthn. يرجى استخدام متصفح حديث مثل Chrome أو Firefox أو Safari.');
        }

        // Get registration options
        const optionsRes = await fetch('/control-style/passkeys/register-options', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
        });

        if (!optionsRes.ok) {
            const error = await optionsRes.json();
            throw new Error(error.error || 'فشل في الحصول على خيارات التسجيل');
        }

        const options = await optionsRes.json();

        // Convert options to WebAuthn format
        const publicKeyOptions = {
            challenge: base64urlToArrayBuffer(options.challenge),
            rp: {
                id: options.rp.id,
                name: options.rp.name,
            },
            user: {
                id: base64urlToArrayBuffer(options.user.id),
                name: options.user.name,
                displayName: options.user.displayName,
            },
            pubKeyCredParams: options.pubKeyCredParams,
            authenticatorSelection: options.authenticatorSelection,
            excludeCredentials: options.excludeCredentials.map(cred => ({
                id: base64urlToArrayBuffer(cred.id),
                type: cred.type,
            })),
            attestation: options.attestation,
            timeout: options.timeout,
        };

        // Create credential
        const credential = await navigator.credentials.create({
            publicKey: publicKeyOptions,
        });

        // Send credential to server
        const storeRes = await fetch('/control-style/passkeys', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: JSON.stringify({
                name: name,
                credential: {
                    id: credential.id,
                    rawId: arrayBufferToBase64url(credential.rawId),
                    response: {
                        attestationObject: arrayBufferToBase64url(credential.response.attestationObject),
                        clientDataJSON: arrayBufferToBase64url(credential.response.clientDataJSON),
                    },
                    type: credential.type,
                },
            }),
        });

        if (!storeRes.ok) {
            const error = await storeRes.json();
            throw new Error(error.error || 'فشل في حفظ المفتاح');
        }

        const result = await storeRes.json();
        if (result.success) {
            hideAddModal();
            location.reload();
        }
    } catch (error) {
        console.error('Passkey registration error:', error);
        alert('فشل في تسجيل مفتاح المرور: ' + error.message);
    } finally {
        btn.disabled = false;
        btnText.textContent = 'تسجيل مفتاح مرور';
        spinner.classList.add('hidden');
    }
});

function deletePasskey(id, name) {
    if (confirm(`هل أنت متأكد من حذف مفتاح "${name}"؟`)) {
        fetch(`/control-style/passkeys/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(err => {
            alert('فشل في حذف المفتاح');
        });
    }
}

// Helper functions for Base64URL encoding/decoding
function base64urlToArrayBuffer(base64url) {
    const base64 = base64url.replace(/-/g, '+').replace(/_/g, '/');
    const padding = '='.repeat((4 - (base64.length % 4)) % 4);
    const binary = atob(base64 + padding);
    const bytes = new Uint8Array(binary.length);
    for (let i = 0; i < binary.length; i++) {
        bytes[i] = binary.charCodeAt(i);
    }
    return bytes.buffer;
}

function arrayBufferToBase64url(buffer) {
    const bytes = new Uint8Array(buffer);
    let binary = '';
    for (let i = 0; i < bytes.byteLength; i++) {
        binary += String.fromCharCode(bytes[i]);
    }
    return btoa(binary)
        .replace(/\+/g, '-')
        .replace(/\//g, '_')
        .replace(/=/g, '');
}
</script>
@endpush
@endsection
