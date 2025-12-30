<div class="modal fade" id="booked-cargo-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Ваш груз хочет отвезти перевозчик
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <strong>Компания:</strong>
                    <div id="booked-carrier-name"></div>
                </div>

                <div class="mb-3">
                    <strong>Машина:</strong>
                    <div id="booked-truck-info"></div>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-outline-danger" id="decline-booking-btn">
                    Отказаться
                </button>
                <button class="btn btn-success" id="accept-booking-btn">
                    Принять
                </button>
            </div>

        </div>
    </div>
</div>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/modals/booked-cargo.blade.php ENDPATH**/ ?>