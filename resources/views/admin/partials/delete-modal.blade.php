<div x-show="deleteModal.open"
     class="modal-overlay"
     x-cloak
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="deleteModal.open = false">
    <div class="modal-box"
         @click.stop
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100">
        <div class="text-center">
            <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center">
                <i class="fas fa-trash-alt text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-black text-gray-900 mb-2">تأكيد الحذف</h3>
            <p class="text-sm text-gray-500 mb-6" x-text="deleteModal.message || 'هل أنت متأكد من حذف هذا العنصر؟'"></p>
            <div class="flex gap-3 justify-center">
                <button @click="deleteModal.open = false" class="btn-outline px-6">
                    إلغاء
                </button>
                <button @click="executeDelete(); deleteModal.open = false;" class="btn-primary-solid bg-red-600 hover:bg-red-700 px-6">
                    <i class="fas fa-trash-alt"></i>
                    حذف
                </button>
            </div>
        </div>
    </div>
</div>
