<div id="custom-popup-overlay" class="custom-popup-overlay hidden">
    <div class="custom-popup">

        <div class="custom-popup-header">
            <h3 id="custom-popup-title"></h3>
            <h3 id="custom-popup-subtitle"></h3>
            <button class="custom-popup-close" onclick="CustomPopup.close()">×</button>
        </div>

        <div id="custom-popup-body" class="custom-popup-body">
            
        </div>

        <div id="custom-popup-footer" class="custom-popup-footer">
            
        </div>

    </div>
</div>

<style>
    .custom-popup-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.45);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.custom-popup {
    background: #fff;
    border-radius: 10px;
    width: 90%;
    max-width: 900px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
}

.custom-popup-header {
    padding: 12px 16px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.custom-popup-body {
    padding: 16px;
    overflow-y: auto;
    flex: 1;
}

.custom-popup-footer {
    padding: 12px 16px;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.custom-popup-close {
    background: none;
    border: none;
    font-size: 22px;
    cursor: pointer;
}

.hidden {
    display: none;
}
</style><?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/modals/custom-popup.blade.php ENDPATH**/ ?>