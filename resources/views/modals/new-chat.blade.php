<div class="modal fade" id="new-chat-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    @if (auth()->user()->org_type == 'carrier')
                       Выберите машину для перевозки груза
                    @elseif (auth()->user()->org_type == 'shipper')
                       Выберите груз для машины
                    @endif
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                {{-- сюда JS / Livewire подставляет данные --}}
                <div id="book-cargo-info" class="mb-3 text-muted">
                    @if (auth()->user()->org_type == 'carrier')
                       Груз № <span id="book-cargo-id"></span>
                    @elseif (auth()->user()->org_type == 'shipper')
                       Машина № <span id="book-cargo-id"></span>
                    @endif
                    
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
                        {{-- строки добавляются JS --}}
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Отмена
                </button>
                <button class="btn btn-warning" id="confirm-new-chat-btn" disabled>
                    Создать чат
                </button>
            </div>

        </div>
    </div>
</div>
