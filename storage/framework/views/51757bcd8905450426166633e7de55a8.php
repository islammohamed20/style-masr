<?php $__env->startSection('title', 'اختر طريقة التسجيل - Style Masr'); ?>

<?php $__env->startSection('content'); ?>
<div class="relative min-h-[80vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="<?php echo e(asset('storage/categories/dresses.png')); ?>" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Selection Card -->
    <div class="card w-full max-w-md p-8 md:p-10 relative z-10 shadow-2xl bg-white/95 backdrop-blur-sm border border-white/20">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600 shadow-inner">
                <i class="fas fa-user-plus text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-2 text-gray-800">إنشاء حساب جديد</h2>
            <p class="text-gray-500">اختر طريقة التسجيل المناسبة لك</p>
        </div>

        <div class="space-y-4">
            <!-- Email Registration -->
            <a href="<?php echo e(route('register')); ?>" class="block w-full">
                <div class="border-2 border-gray-200 rounded-xl p-6 hover:border-primary-500 hover:bg-primary-50 transition-all cursor-pointer group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center text-primary-600 group-hover:bg-primary-500 group-hover:text-white transition">
                            <i class="fas fa-envelope text-xl"></i>
                        </div>
                        <div class="text-right">
                            <h3 class="font-bold text-gray-800 text-lg">البريد الإلكتروني</h3>
                            <p class="text-gray-500 text-sm">التسجيل باستخدام البريد الإلكتروني</p>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Phone Registration -->
            <a href="<?php echo e(route('register.phone')); ?>" class="block w-full">
                <div class="border-2 border-gray-200 rounded-xl p-6 hover:border-primary-500 hover:bg-primary-50 transition-all cursor-pointer group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center text-primary-600 group-hover:bg-primary-500 group-hover:text-white transition">
                            <i class="fas fa-mobile-alt text-xl"></i>
                        </div>
                        <div class="text-right">
                            <h3 class="font-bold text-gray-800 text-lg">رقم الهاتف</h3>
                            <p class="text-gray-500 text-sm">التسجيل باستخدام رقم الهاتف</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="mt-8 text-center border-t border-gray-100 pt-6">
            <p class="text-gray-600">
                لديكِ حساب بالفعل؟ 
                <a href="<?php echo e(route('login')); ?>" class="text-primary-500 hover:text-primary-600 font-bold mx-1 transition">تسجيل الدخول</a>
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/style-masr/resources/views/auth/register-selection.blade.php ENDPATH**/ ?>