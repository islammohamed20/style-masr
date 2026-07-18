<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحقق بمفتاح المرور - لوحة التحكم</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        body { font-family: 'Cairo', sans-serif; }
        .spinner { animation: spin 1s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-[#1a1a2e] to-[#16213e] p-8 text-center">
                <div class="w-20 h-20 bg-[#C9A84C]/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-fingerprint text-[#C9A84C] text-3xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-white">التحقق بمفتاح المرور</h1>
                <p class="text-gray-400 text-sm mt-2">استخدم بصمة الإصبع أو Face ID للدخول</p>
            </div>

            <div class="p-8">
                <button type="button"
                        id="passkeyBtn"
                        onclick="authenticateWithPasskey()"
                        class="w-full bg-gradient-to-r from-[#C9A84C] to-[#8B7355] text-white font-bold py-4 rounded-xl flex items-center justify-center gap-3 text-lg hover:opacity-90 transition-opacity">
                    <i class="fas fa-fingerprint text-2xl"></i>
                    <span id="passkeyBtnText">استخدم مفتاح المرور</span>
                    <i class="fas fa-spinner spinner hidden" id="passkeySpinner"></i>
                </button>

                <p class="text-xs text-gray-400 text-center mt-4">
                    سيُطلب منك بصمة الإصبع أو Face ID للتحقق
                </p>

                <div class="mt-6 text-center">
                    <a href="{{ route('control-style.passkeys.index') }}" class="text-sm text-gray-500 hover:text-[#C9A84C] transition-colors">
                        <i class="fas fa-arrow-right ml-1"></i>
                        إدارة مفاتيح المرور
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        async function authenticateWithPasskey() {
            const btn = document.getElementById('passkeyBtn');
            const btnText = document.getElementById('passkeyBtnText');
            const spinner = document.getElementById('passkeySpinner');

            btn.disabled = true;
            btnText.textContent = 'جاري التحقق...';
            spinner.classList.remove('hidden');

            try {
                if (!window.PublicKeyCredential || !navigator.credentials) {
                    throw new Error('متصفحك لا يدعم WebAuthn');
                }

                const optionsRes = await fetch('/control-style/passkeys/options', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                if (!optionsRes.ok) {
                    const error = await optionsRes.json();
                    throw new Error(error.error || 'فشل الحصول على خيارات التحقق');
                }

                const options = await optionsRes.json();

                const publicKeyOptions = {
                    challenge: base64urlToArrayBuffer(options.challenge),
                    allowCredentials: options.allowCredentials.map(cred => ({
                        type: cred.type,
                        id: base64urlToArrayBuffer(cred.id)
                    })),
                    timeout: options.timeout,
                    userVerification: options.userVerification
                };

                const credential = await navigator.credentials.get({
                    publicKey: publicKeyOptions
                });

                const credentialData = {
                    id: arrayBufferToBase64url(credential.rawId),
                    response: {
                        authenticatorData: arrayBufferToBase64url(credential.response.authenticatorData),
                        clientDataJSON: arrayBufferToBase64url(credential.response.clientDataJSON),
                        signature: arrayBufferToBase64url(credential.response.signature),
                        userHandle: credential.response.userHandle ? arrayBufferToBase64url(credential.response.userHandle) : null
                    },
                    type: credential.type
                };

                const verifyRes = await fetch('/control-style/passkeys/verify', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(credentialData)
                });

                if (!verifyRes.ok) {
                    const error = await verifyRes.json();
                    throw new Error(error.error || 'فشل التحقق');
                }

                const result = await verifyRes.json();
                if (result.redirect) {
                    window.location.href = result.redirect;
                }

            } catch (error) {
                console.error('Passkey error:', error);
                alert('فشل التحقق: ' + error.message);
                btn.disabled = false;
                btnText.textContent = 'استخدم مفتاح المرور';
                spinner.classList.add('hidden');
            }
        }

        function base64urlToArrayBuffer(base64url) {
            const base64 = base64url.replace(/-/g, '+').replace(/_/g, '/');
            const padding = '='.repeat((4 - base64.length % 4) % 4);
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
            return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=/g, '');
        }

        // Auto-trigger
        setTimeout(() => authenticateWithPasskey(), 500);
    </script>
</body>
</html>
