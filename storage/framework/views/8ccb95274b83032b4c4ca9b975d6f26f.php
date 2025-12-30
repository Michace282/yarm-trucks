<div
    x-data
    x-on:open-book-cargo-modal.window="$refs.modal.showModal()"
>
    <dialog x-ref="modal" class="rounded-xl p-6 w-[900px]">

        <h2 class="text-lg font-bold mb-4">
            Предложить машину для перевозки груза №<?php echo e($bookingCargoId); ?>

        </h2>

        
        <div class="max-h-[400px] overflow-auto mb-4">
            <?php $__currentLoopData = auth()->user()->trucks()->where('is_active', true)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $truck): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="flex items-center gap-3 border-b py-2 cursor-pointer">
                    <input
                        type="radio"
                        wire:model="selectedTruckId"
                        value="<?php echo e($truck->id); ?>"
                    >
                    <span>
                        <?php echo e($truck->brand); ?>

                        (<?php echo e($truck->plate_number); ?>)
                        — <?php echo e($truck->city); ?>

                    </span>
                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="flex justify-end gap-3">
            <button
                class="px-4 py-2 bg-gray-200 rounded"
                @click="$refs.modal.close()"
            >
                Отмена
            </button>

            <button
                class="px-4 py-2 bg-orange-500 text-white rounded"
                wire:click="confirmBooking"
                <?php if(!$wire.selectedTruckId): echo 'disabled'; endif; ?>
            >
                Предложить
            </button>
        </div>

    </dialog>
</div>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/livewire/partials/book-cargo-modal.blade.php ENDPATH**/ ?>