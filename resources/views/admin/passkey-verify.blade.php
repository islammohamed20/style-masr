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
        body {
            font-family: 'Cairo', sans-serif;
        }
        .passkey-btn {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            border: 2px solid #C9A84C;
            transition: all 0.3s ease;
        }
        .passkey-btn:hover {
            background: linear-gradient(135deg, #16213e 0%, #1a1a2e 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(201, 168, 76, 0.2);
        }
        .spinner {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .hidden { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-gradient-to-br from-[#C9A84C] to-[#8B7355] rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-white text-3xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">التحقق الثنائي</h1>
                <p class="text-gray-600 text-sm">مرحباً {{ $user->name }}</p>
                <p class="text-gray-500 text-xs mt-1">يرجى استخدام مفتاح المرور لإكمال تسجيل الدخول</p>
            </div>

            <div class="space-y-4">
                <button type="button"
                        id="passkeyBtn"
                        onclick="authenticateWithPasskey()"
                        class="passkey-btn w-full text-white font-bold py-4 px-6 rounded-xl flex items-center justify-center gap-3 text-lg">
                    <i class="fas fa-fingerprint text-2xl"></i>
                    <span id="passkeyBtnText">استخدم مفتاح المرور</span>
                    <i class="fas fa-spinner spinner hidden" id="passkeySpinner"></i>
                </button>
                <p class="text-xs text-gray-400 text-center">
                    استخدم بصمة الإصبع أو Face ID أو مفتاح أمان
                </p>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('control-style.login') }}" class="text-sm text-gray-500 hover:text-[#C9A84C] transition-colors">
                    <i class="fas fa-arrow-right ml-1"></i>
                    العودة لتسجيل الدخول
                </a>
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
                // Check if WebAuthn is supported
                if (!window.PublicKeyCredential || !navigator.credentials) {
                    throw new Error('متصفحك لا يدعم WebAuthn. يرجى استخدام متصفح حديث مثل Chrome أو Firefox أو Safari.');
                }

                // Get passkey options
                const optionsResponse = await fetch('/control-style/passkey/options', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                if (!optionsResponse.ok) {
                    const error = await optionsResponse.json();
                    throw new Error(error.error || 'فشل الحصول على خيارات مفتاح المرور');
                }

                const options = await optionsResponse.json();

                // Convert options to WebAuthn format
                const publicKeyOptions = {
                    challenge: base64urlToArrayBuffer(options.challenge),
                    allowCredentials: options.allowCredentials.map(cred => ({
                        type: cred.type,
                        id: base64urlToArrayBuffer(cred.id)
                    })),
                    timeout: options.timeout,
                    userVerification: options.userVerification
                };

                // Get credential from authenticator
                const credential = await navigator.credentials.get({
                    publicKey: publicKeyOptions
                });

                // Convert credential to base64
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

                // Send to server
                const authResponse = await fetch('/control-style/passkey/authenticate', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ credential: credentialData })
                });

                if (!authResponse.ok) {
                    const error = await authResponse.json();
                    throw new Error(error.error || 'فشل التحقق من مفتاح المرور');
                }

                const result = await authResponse.json();

                if (result.success) {
                    window.location.href = result.redirect;
                } else {
                    throw new Error('فشل التحقق');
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
            for (let i = 0; i < bytes.length; i++) {
                binary += String.fromCharCode(bytes[i]);
            }
            const base64 = btoa(binary);
            return base64.replace(/\+/g, '-').replace(/\//g, '_').replace(/=/g, '');
        }

        // Auto-trigger passkey if supported
        if (window.PublicKeyCredential && PublicKeyCredential.isConditionalMediationAvailable) {
            PublicKeyCredential.isConditionalMediationAvailable().then(available => {
                if (available) {
                    // Could implement conditional UI here
                }
            });
        }
    </script>
</body>
</html>
