 <link rel="shortcut icon" href="/img/icon/ca-fav-3.svg">
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- 2️⃣ FancyFileUpload CSS -->

<?php if(isset($data)): ?>
<script>
    window.filamentData = <?php echo \Illuminate\Support\Js::from($data)->toHtml() ?>
</script>
<?php endif; ?>

<?php $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php if(! $asset->isLoadedOnRequest()): ?>
<?php echo e($asset->getHtml()); ?>

<?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<style>
    .last-message:hover {
        z-index: 2;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .text-danger { color: red  }
    .rounded {
        border-radius: 0.5rem !important;
    }
    .bg-light {
        --bs-bg-opacity: 1;
        background-color: rgba(225, 230, 241, 1) !important;
    }
    :root {
        <?php $__currentLoopData = $cssVariables ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cssVariableName => $cssVariableValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> --<?php echo e($cssVariableName); ?>:<?php echo e($cssVariableValue); ?>; <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    }
    main.fi-main.mx-auto.h-full.w-full.px-4.md\:px-6.lg\:px-8.max-w-7xl {
        max-width: 100%;
    }
    .fi-link-icon {
        width: 1.5rem;
        height: 1.5rem;
    }

    aside.fi-sidebar {
        width: 6%;
    }
    aside.fi-sidebar:hover {
        width: unset;
    }
    input {
        text-transform: none !important;
    }
/* =========================================================
   CHAT BOOTSTRAP — isolated styles for Filament 3
   ========================================================= */

   .chat-bootstrap {
    --bs-gutter-x: 1.5rem;
    --bs-gutter-y: 0;
    --bs-border-radius: 0.375rem;
    --bs-border-color: #dee2e6;
    --bs-bg-light: #f8f9fa;
    --bs-bg-dark: #212529;
    --bs-text-muted: #6c757d;
    --bs-success: #198754;
}

/* ================= GRID ================= */

.chat-bootstrap .row {
    display: flex;
    flex-wrap: wrap;
    margin-right: calc(-.5 * var(--bs-gutter-x));
    margin-left: calc(-.5 * var(--bs-gutter-x));
}

.chat-bootstrap .row > * {
    flex-shrink: 0;
    width: 100%;
    max-width: 100%;
    padding-right: calc(var(--bs-gutter-x) * .5);
    padding-left: calc(var(--bs-gutter-x) * .5);
}

.chat-bootstrap .col-4 { flex: 0 0 auto; width: 33.333333%; }
.chat-bootstrap .col-8 { flex: 0 0 auto; width: 66.666667%; }

/* ================= MODAL ================= */

.chat-bootstrap .modal {
    position: fixed;
    inset: 0;
    z-index: 1055;
    display: none;
    overflow-x: hidden;
    overflow-y: auto;
    outline: 0;
}

.chat-bootstrap .modal.show {
    display: block;
}

.chat-bootstrap .modal-dialog {
    position: relative;
    width: auto;
    margin: 1.75rem auto;
    pointer-events: none;
}

.chat-bootstrap .modal-dialog-centered {
    display: flex;
    align-items: center;
    min-height: calc(100% - 3.5rem);
}

.chat-bootstrap .modal-xl {
    max-width: 100%;
    justify-content: center;
}

.chat-bootstrap .modal-content {
    position: relative;
    display: flex;
    flex-direction: column;
    pointer-events: auto;
    background-color: #fff;
    background-clip: padding-box;
    border-radius: var(--bs-border-radius);
    outline: 0;
    width: 40%;
}

.chat-bootstrap .modal-body {
    position: relative;
    flex: 1 1 auto;
    padding: 1rem;
}

/* ================= BUTTONS ================= */

.chat-bootstrap .btn {
    display: inline-block;
    font-weight: 600;
    line-height: 1.5;
    text-align: center;
    text-decoration: none;
    vertical-align: middle;
    cursor: pointer;
    border: 1px solid transparent;
    padding: .375rem .75rem;
    border-radius: var(--bs-border-radius);
    user-select: none;
}

.chat-bootstrap .btn-success {
    color: #fff;
    background-color: var(--bs-success);
    border-color: var(--bs-success);
}

/* ================= FORMS ================= */

.chat-bootstrap .form-control {
    display: block;
    width: 100%;
    padding: .375rem .75rem;
    font-size: .875rem;
    font-weight: 500;
    line-height: 1.5;
    color: #212529;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
}

.chat-bootstrap .form-control:disabled {
    background-color: #e9ecef;
    opacity: 1;
}

.chat-bootstrap .input-group {
    position: relative;
    display: flex;
    width: 100%;
}

.chat-bootstrap .input-group-text {
    display: flex;
    align-items: center;
    padding: .375rem .75rem;
    font-size: .875rem;
    font-weight: 600;
    color: #212529;
    background-color: #e9ecef;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
}

/* ================= UTILITIES ================= */

.chat-bootstrap .d-flex { display: flex !important; }
.chat-bootstrap .align-items-center { align-items: center !important; }
.chat-bootstrap .justify-content-between { justify-content: space-between !important; }
.chat-bootstrap .fw-bold { font-weight: 600 !important; }
.chat-bootstrap .text-muted { color: var(--bs-text-muted) !important; }
.chat-bootstrap .text-white { color: #fff !important; }
.chat-bootstrap .bg-light { background-color: var(--bs-bg-light) !important; }
.chat-bootstrap .bg-dark { background-color: var(--bs-bg-dark) !important; }
.chat-bootstrap .w-100 { width: 100% !important; }
.chat-bootstrap .mb-2 { margin-bottom: .5rem !important; }
.chat-bootstrap .px-2 { padding-left: .5rem !important; padding-right: .5rem !important; }
.chat-bootstrap .py-1 { padding-top: .25rem !important; padding-bottom: .25rem !important; }

/* ================= CHAT SPECIFIC ================= */

.chat-bootstrap .message-card .message-text {
    max-height: 2.8rem;
    overflow: hidden;
}

.chat-bootstrap .message-card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);
}

.chat-bootstrap .list-messages-block {
    border: 1px solid #ebebeb;
    background-color: #f8f8f8;
    overflow-y: auto;
}

.chat-bootstrap .left-message {
    background-color: rgb(66, 91, 118);
    color: #fff;
    margin-left: auto;
}

.chat-bootstrap .right-message {
    background-color: rgb(209, 220, 232);
    color: rgb(66, 91, 118);
}

.chat-bootstrap .d-flex {
    display: flex !important;
}

.chat-bootstrap .flex-column {
    flex-direction: column !important;
}

.chat-bootstrap .flex-grow-1 {
    flex-grow: 1 !important;
}

.chat-bootstrap .justify-content-between {
    justify-content: space-between !important;
}

.chat-bootstrap .justify-content-center {
    justify-content: center !important;
}

.chat-bootstrap .align-items-center {
    align-items: center !important;
}

.chat-bootstrap .align-self-end {
    align-self: flex-end !important;
}
.chat-bootstrap .w-100 {
    width: 100% !important;
}

.chat-bootstrap .h-100 {
    height: 100% !important;
}
.chat-bootstrap .mb-1 { margin-bottom: .25rem !important; }
.chat-bootstrap .mb-2 { margin-bottom: .5rem !important; }
.chat-bootstrap .mb-3 { margin-bottom: 1rem !important; }

.chat-bootstrap .mt-1 { margin-top: .25rem !important; }
.chat-bootstrap .mt-2 { margin-top: .5rem !important; }

.chat-bootstrap .px-1 {
    padding-left: .25rem !important;
    padding-right: .25rem !important;
}

.chat-bootstrap .px-2 {
    padding-left: .5rem !important;
    padding-right: .5rem !important;
}

.chat-bootstrap .py-1 {
    padding-top: .25rem !important;
    padding-bottom: .25rem !important;
}

.chat-bootstrap .p-2 {
    padding: .5rem !important;
}

.chat-bootstrap .pe-0 {
    padding-right: 0 !important;
}

.chat-bootstrap .fw-bold {
    font-weight: 600 !important;
}

.chat-bootstrap .text-muted {
    color: #6c757d !important;
}

.chat-bootstrap .text-end {
    text-align: right !important;
}

.chat-bootstrap .text-white {
    color: #fff !important;
}

.chat-bootstrap .row {
    display: flex;
    flex-wrap: wrap;
}

.chat-bootstrap .col-4 {
    width: 33.333333%;
}

.chat-bootstrap .col-8 {
    width: 66.666667%;
}
.chat-bootstrap .form-control {
    width: 100%;
    padding: .375rem .75rem;
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 14px;
}

.chat-bootstrap .form-control:disabled {
    background: #e9ecef;
}

.chat-bootstrap .input-group {
    display: flex;
    width: 100%;
}

.chat-bootstrap .input-group-text {
    padding: .375rem .75rem;
    border: 1px solid #ced4da;
    background: #e9ecef;
    font-weight: 600;
}
.chat-bootstrap .btn {
    display: inline-block;
    padding: .375rem .75rem;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    font-weight: 600;
}

.chat-bootstrap .btn-success {
    background: #198754;
    color: #fff;
}

.chat-bootstrap .list-messages-block {
    border: 1px solid #ebebeb;
    background-color: #f8f8f8;
    overflow-y: auto;
}

.chat-bootstrap .dialog-message {
    border-radius: 8px;
    font-size: 14px;
    line-height: 1.4;
}

.chat-bootstrap .left-message {
    background-color: rgb(66, 91, 118);
    color: #fff;
    margin-left: auto;
}

.chat-bootstrap .right-message {
    background-color: rgb(209, 220, 232);
    color: rgb(66, 91, 118);
    margin-right: auto;
}

.chat-bootstrap .message-status {
    font-size: 12px;
    opacity: 0.8;
}

.chat-footer {
    border-top: 1px solid #e5e7eb;
    padding: 10px;
    background: #fff;
}

.chat-textarea {
    width: 100%;
    min-height: 70px;
    resize: vertical;
    padding: 8px 10px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    font-size: 14px;
    margin-bottom: 8px;
}

.chat-footer-row {
    display: flex;
    gap: 10px;
    align-items: flex-end;
}

.chat-footer-col {
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
}

.chat-footer-col.left {
    width: 20%;
}

.chat-footer-col.center {
    width: 60%;
    text-align: center;
}

.chat-footer-col.right {
    width: 20%;
}

.upload-hint {
    font-size: 12px;
    color: #6b7280;
    margin-bottom: 6px;
}

.btn-close-unread {
    background: #f59e0b;
    color: #000;
    border: none;
    border-radius: 6px;
    padding: 8px;
    cursor: pointer;
    font-weight: 600;
}

.btn-send {
    background: #16a34a;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 10px;
    cursor: pointer;
    font-weight: 600;
}

.btn-send small {
    display: block;
    font-size: 11px;
    opacity: 0.8;
}

.btn-send:hover {
    background: #15803d;
}

.right-message {
    background-color: rgb(209, 220, 232);
    color: rgb(66, 91, 118);
}

.right-message *{
    color: rgb(66, 91, 118);
}

.left-message {
    background-color: rgb(66, 91, 118);
    color: rgb(255, 255, 255);
    margin-left: auto;
}
.left-message * {
    color: rgb(255, 255, 255);
}
.w-75 {
    width: 75% !important;
}

</style>

<script>

    document.addEventListener('notify-password-reset-sent', function (event) {
        const email = event.detail.email;

        window.filament.notifications.notify({
            title: 'Письмо отправлено',
            body: `На ваш email <b>${email}</b> отправлена ссылка для смены пароля.`,
            status: 'success',
            timeout: 8000,
        });
    });
</script>

<?php echo $__env->make('chat.dialog-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php echo $__env->make('modals.custom-popup', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<script>
window.CustomPopup = {
    open({ title, body, footer }) {
        document.getElementById('custom-popup-title').innerHTML = title;
        document.getElementById('custom-popup-body').innerHTML = body;
        document.getElementById('custom-popup-footer').innerHTML = footer;

        document.getElementById('custom-popup-overlay').classList.remove('hidden');
    },

    close() {
        document.getElementById('custom-popup-overlay').classList.add('hidden');
    }
};
</script>

<script>
    function openBookCargoModal(cargoId) {
        window.currentCargoId = cargoId

       CustomPopup.open({
    title: `Предложить машину для груза №${cargoId}`,

    body: `
        <div id="carrier-trucks-list">
            <p class="text-muted">Загрузка машин…</p>
        </div>
    `,

    footer: `
        <button class="btn btn-secondary" onclick="CustomPopup.close()">Отмена</button>
        <button class="btn btn-warning" id="confirm-book-cargo-btn">
            Предложить
        </button>
    `
});

        // 🔥 AJAX
       loadCarrierTrucks();

    }

     function openBookedCargoModal(cargoId)  {

        window.currentCargoId = cargoId

        CustomPopup.open({
            title: 'Перевозчик предлагает машину',

            body: `
                <div>
                    <strong>Груз №${cargoId}</strong><br>
                    Перевозчик хочет взять ваш груз
                </div>
            `,

            footer: `
                <button class="btn btn-outline-danger"
                        onclick="Livewire.dispatch('declineBooking', { cargoId: ${cargoId} });    CustomPopup.close();">
                    Отказаться
                </button>

                <button class="btn btn-success"
                        onclick="console.log(1);Livewire.dispatch('acceptBooking', { cargoId: ${cargoId} });    CustomPopup.close();">
                    Принять
                </button>
            `
        });

    }

    document.addEventListener('click', function (e) {

    if (e.target.id !== 'confirm-book-cargo-btn') return;

    const selected = document.querySelector(
        'input[name="carrier_truck"]:checked'
    );

    if (!selected) {
        alert('Выберите машину');
        return;
    }

    Livewire.dispatch('confirmBookCargo', {
        cargoId: window.currentCargoId,
        truckId: Number(selected.value)
    });

    CustomPopup.close();
});
</script>


<script>
async function loadCarrierTrucks() {
    const container = document.getElementById('carrier-trucks-list');

    const res = await fetch('/ajax/carrier/trucks');
    const trucks = await res.json();

    if (!trucks.length) {
        container.innerHTML = '<p class="text-muted">Нет доступных машин</p>';
        return;
    }

    container.innerHTML = trucks.map(truck => `
        <label class="d-block mb-2 cursor-pointer">
            <input type="radio" name="carrier_truck" value="${truck.id}">
            <strong>${truck.brand}</strong>
            (${truck.plate_number}) — ${truck.city}
        </label>
    `).join('');
}
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/fontawesome.min.css" integrity="sha512-M5Kq4YVQrjg5c2wsZSn27Dkfm/2ALfxmun0vUE3mPiJyK53hQBHYCVAtvMYEC7ZXmYLg8DVG4tF8gD27WmDbsg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js" integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" integrity="sha512-H9jrZiiopUdsLpg94A333EfumgUBpO9MdbxStdeITo+KEIMaNfHNvwyjjDJb+ERPaRS6DpyRlKbvPUasNItRyw==" crossorigin="anonymous" referrerpolicy="no-referrer" /><?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/vendor/filament/assets.blade.php ENDPATH**/ ?>