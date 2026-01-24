<style>
.list-messages-block {
    border: solid 1px #ebebeb;
    background-color: #f8f8f8;
    height: 100%;
    overflow-y: auto;
    overflow-x: hidden;
}

.left-message {
    background-color: rgb(66, 91, 118);
    color: #fff;
    margin-left: auto;
}

.right-message {
    background-color: rgb(209, 220, 232);
    color: rgb(66, 91, 118);
}

.scrollable-col {
    overflow-y: auto;
    scrollbar-width: none;
}
.scrollable-col::-webkit-scrollbar {
    display: none;
}
</style>
<div class="chat-bootstrap">
<div class="modal fade" id="dialog-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-body p-0">
                <div class="dialog-container" style="height: calc(100vh - 120px);">

                    <div class="row h-100">

                    
                        <div class="col-12 h-100 pe-0">

                            <form id="send_message_form" class="h-100 d-flex flex-column">
                                <?php echo csrf_field(); ?>

                                <div class="card h-100">
                                    <div class="card-body h-100 d-flex flex-column">

                                        
                                        <div class="input-group input-group-sm mb-2"> 
                                            <input class="userChat2 form-control form-control-sm text-end fw-bold"
                                                   value=""
                                                   disabled>
    
                                        </div>
                                        <div class="input-group input-group-sm mb-2">
                                                                                       <span style="display:none"
    class="input-group-text book-cargo-icon"
    title="Забрать груз"
    data-cargo-id=""
    style="cursor:pointer;"
>
    <i class="fas fa-hand-paper"></i>
</span>    
                                            <input class="userChat form-control form-control-sm text-end fw-bold"
                                                   value=""
                                                   disabled>
    
                                            <span class="input-group-text fw-bold">От</span>
                                        </div>

                                        
                                        <div id="scroll_block" data-authUserId="<?php echo e(auth()->id()); ?>"
                                             class="rounded mb-2 p-2 list-messages-block flex-grow-1">
                                        </div>

                                       <div class="chat-footer">

    <!-- textarea -->
    <textarea
        id="message_text"
        class="chat-textarea"
        placeholder="Наберите сообщение"
    ></textarea>

    <div class="chat-footer-row">

        <!-- close unread -->
        <div class="chat-footer-col left">
            <button
                type="button"
                class="btn-close-unread"
                id="closeUnreadBtn"
            >
                Закрыть не прочитаным
            </button>
        </div>

         <div class="w-75 text-center">
                                    <span class="mb-2">
                                        Добавить файлы с 
                                        <strong>.jpg, .jpeg, .gif, png</strong> или
                                        <strong>.pdf</strong> расширениями и
                                        <strong>размером  < 5 MB</strong>
                                    </span>
                                        <input type="hidden" id="documents_ids" name="sms[documents_ids]" value="">

                                    <input
    type="file"
    class="dropzone"
    name="mms_media_file"
    accept=".jpg,.jpeg,.png,.gif,.pdf"
    multiple
>
                                </div>


        <!-- send -->
        <div class="chat-footer-col right">
            <button
                type="button"
                class="btn-send"
                id="sendMessageBtn"
            >
                Отправить
                <small>(Ctrl + Enter)</small>
            </button>
        </div>

    </div>
</div>

                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>




<template id="message-template">
    <div class="dialog-message alert border-0 w-75 mb-1 p-2 fw-bold">
        <div class="d-flex justify-content-between text-muted align-items-center">
            <span data-attribute="created_at"></span>
            <span data-attribute="sender_name"></span>
        </div>

        <div data-attribute="text" class="w-100"></div>
    </div>
</template>

</div>

<style>
    .book-cargo-icon {
    color: #9ca3af; /* серый */
}

.book-cargo-icon.booked {
    color: #f59e0b; /* оранжевый */
}

.book-cargo-icon.pulse {
    animation: pulse 1.2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.15); opacity: .6; }
    100% { transform: scale(1); opacity: 1; }
}
</style>

<script>
    function updateChatBookIcon({ cargoId, status, isOwner }) {
    const icon = document.querySelector('.book-cargo-icon');
    if (!icon) return;

    icon.dataset.cargoId = cargoId;

    icon.classList.remove('booked', 'pulse');

    if (status === 'booked') {
        icon.classList.add('booked');

        // если отправитель — мигаем
        if (isOwner) {
            icon.classList.add('pulse');
            icon.title = 'Перевозчик предлагает машину';
        } else {
            icon.title = 'Предложение отправлено';
        }
    } else {
        icon.title = 'Забрать груз';
    }
}
document.addEventListener('click', function (e) {
    const icon = e.target.closest('.book-cargo-icon');
    if (!icon) return;

    const cargoId = icon.dataset.cargoId;
    if (!cargoId) return;

    // 🔥 открываем ТОТ ЖЕ popup, что и из таблицы
    Livewire.dispatch('openBookCargoModal', {
        cargoId: Number(cargoId)
    });
});
</script>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/chat/dialog-modal.blade.php ENDPATH**/ ?>