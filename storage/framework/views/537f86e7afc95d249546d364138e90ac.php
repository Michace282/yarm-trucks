<div class="modal fade" id="book-cargo-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Предложить машину для перевозки груза
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                
                <div id="book-cargo-info" class="mb-3 text-muted">
                    Груз № <span id="book-cargo-id"></span>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead>
                        <tr>
                            <th></th>
                            <th>Марка</th>
                            <th>Номер</th>
                            <th>Город</th>
                        </tr>
                        </thead>
                        <tbody id="book-cargo-trucks">
                        
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Отмена
                </button>
                <button class="btn btn-warning" id="confirm-book-cargo-btn" disabled>
                    Предложить
                </button>
            </div>

        </div>
    </div>
</div>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/modals/book-cargo.blade.php ENDPATH**/ ?>