<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>تسجيل الدخول - Style Masr Admin</title>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { font-family: 'Tajawal', sans-serif; }

        :root {
            --gold: #C9A84C;
            --gold-light: #FFF9EC;
            --black-primary: #1A1A1A;
        }

        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #1A1A1A 0%, #2d2d2d 100%);
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(201, 168, 76, 0.2);
        }

        .gold-gradient {
            background: linear-gradient(135deg, #C9A84C, #A88A3A);
        }

        .input-field {
            border: 2px solid #E8E6E2;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            border-color: #C9A84C;
            box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.1);
            outline: none;
        }

        .passkey-btn {
            background: linear-gradient(135deg, #1A1A1A, #2d2d2d);
            transition: all 0.3s ease;
        }

        .passkey-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(201, 168, 76, 0.3);
        }

        .passkey-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="login-container flex items-center justify-center p-4">
    <div class="login-card rounded-2xl shadow-2xl w-full max-w-md p-8">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full gold-gradient mb-4">
                <i class="fas fa-shield-alt text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-black text-gray-900">Style Masr Admin</h1>
            <p class="text-gray-500 mt-2">لوحة التحكم الجديدة</p>
        </div>

        
        <?php if($errors->any()): ?>
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc pr-5 space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        
        <form method="POST" action="<?php echo e(route('control-style.login.post')); ?>" id="loginForm" class="space-y-5">
            <?php echo csrf_field(); ?>

            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">البريد الإلكتروني</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="email"
                           name="email"
                           id="email"
                           value="<?php echo e(old('email')); ?>"
                           required
                           class="input-field w-full pr-12 pl-4 py-3 rounded-xl text-gray-900"
                           placeholder="admin@example.com">
                </div>
            </div>

            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">كلمة المرور</label>
                <div class="relative">
                    <i class="fas fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="password"
                           name="password"
                           id="password"
                           required
                           class="input-field w-full pr-12 pl-4 py-3 rounded-xl text-gray-900"
                           placeholder="••••••••">
                </div>
            </div>

            
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#C9A84C] focus:ring-[#C9A84C]">
                    <span class="text-sm text-gray-600">تذكرني</span>
                </label>
            </div>

            
            <button type="submit"
                    class="w-full gold-gradient text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/30">
                <i class="fas fa-sign-in-alt ml-2"></i>
                تسجيل الدخول
            </button>
        </form>

        
        <div class="flex items-center my-6">
            <div class="flex-1 border-t border-gray-200"></div>
            <span class="px-4 text-sm text-gray-400">أو</span>
            <div class="flex-1 border-t border-gray-200"></div>
        </div>

        
        <div class="space-y-4">
            <button type="button"
                    id="passkeyBtn"
                    onclick="authenticateWithPasskey()"
                    class="passkey-btn w-full text-white font-bold py-3 px-6 rounded-xl flex items-center justify-center gap-3">
                <i class="fas fa-fingerprint text-xl"></i>
                <span id="passkeyBtnText">تسجيل الدخول بمفتاح المرور (Passkey)</span>
                <i class="fas fa-spinner spinner hidden" id="passkeySpinner"></i>
            </button>
            <p class="text-xs text-gray-400 text-center">
                استخدم بصمة الإصبع أو Face ID للدخول السريع
            </p>
        </div>

        
        <div class="mt-8 text-center">
            <a href="/control-style" class="text-sm text-gray-500 hover:text-[#C9A84C] transition-colors">
                <i class="fas fa-arrow-left ml-1"></i>
                العودة للوحة التحكم القديمة
            </a>
        </div>
    </div>

    <script>
    async function authenticateWithPasskey() {
        const email = document.getElementById('email').value;
        if (!email) {
            alert('يرجى إدخال البريد الإلكتروني أولاً');
            return;
        }

        const btn = document.getElementById('passkeyBtn');
        const btnText = document.getElementById('passkeyBtnText');
        const spinner = document.getElementById('passkeySpinner');

        btn.disabled = true;
        btnText.textContent = 'جاري التحقق...';
        spinner.classList.remove('hidden');

        try {
            // Get authentication options
            const optionsRes = await fetch('/control-style/passkey/options', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: JSON.stringify({ email }),
            });

            if (!optionsRes.ok) {
                const error = await optionsRes.json();
                throw new Error(error.error || 'فشل في الحصول على خيارات المصادقة');
            }

            const options = await optionsRes.json();

            // Convert options to WebAuthn format
            const publicKeyOptions = {
                challenge: base64urlToArrayBuffer(options.challenge),
                allowCredentials: options.allowCredentials.map(cred => ({
                    id: base64urlToArrayBuffer(cred.id),
                    type: cred.type,
                    transports: cred.transports || [],
                })),
                timeout: options.timeout,
                userVerification: options.userVerification,
            };

            // Get credential from authenticator
            const credential = await navigator.credentials.get({
                publicKey: publicKeyOptions,
            });

            // Send credential to server
            const authRes = await fetch('/control-style/passkey/authenticate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: JSON.stringify({
                    credential: {
                        id: credential.id,
                        rawId: arrayBufferToBase64url(credential.rawId),
                        response: {
                            authenticatorData: arrayBufferToBase64url(credential.response.authenticatorData),
                            clientDataJSON: arrayBufferToBase64url(credential.response.clientDataJSON),
                            signature: arrayBufferToBase64url(credential.response.signature),
                            userHandle: credential.response.userHandle ? arrayBufferToBase64url(credential.response.userHandle) : null,
                        },
                        type: credential.type,
                    },
                }),
            });

            if (!authRes.ok) {
                const error = await authRes.json();
                throw new Error(error.error || 'فشل في المصادقة');
            }

            const result = await authRes.json();
            if (result.success) {
                window.location.href = result.redirect;
            }
        } catch (error) {
            console.error('Passkey authentication error:', error);
            alert('فشل في المصادقة بمفتاح المرور: ' + error.message);
        } finally {
            btn.disabled = false;
            btnText.textContent = 'تسجيل الدخول بمفتاح المرور (Passkey)';
            spinner.classList.add('hidden');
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
</body>
</html>
<?php /**PATH /var/www/style-masr/resources/views/admin/login.blade.php ENDPATH**/ ?>