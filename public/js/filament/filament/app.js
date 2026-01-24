(()=>{var Z=Object.create,L=Object.defineProperty,ee=Object.getPrototypeOf,te=Object.prototype.hasOwnProperty,re=Object.getOwnPropertyNames,ne=Object.getOwnPropertyDescriptor,ae=s=>L(s,"__esModule",{value:!0}),ie=(s,n)=>()=>(n||(n={exports:{}},s(n.exports,n)),n.exports),oe=(s,n,p)=>{if(n&&typeof n=="object"||typeof n=="function")for(let d of re(n))!te.call(s,d)&&d!=="default"&&L(s,d,{get:()=>n[d],enumerable:!(p=ne(n,d))||p.enumerable});return s},se=s=>oe(ae(L(s!=null?Z(ee(s)):{},"default",s&&s.__esModule&&"default"in s?{get:()=>s.default,enumerable:!0}:{value:s,enumerable:!0})),s),fe=ie((s,n)=>{(function(p,d,M){if(!p)return;for(var h={8:"backspace",9:"tab",13:"enter",16:"shift",17:"ctrl",18:"alt",20:"capslock",27:"esc",32:"space",33:"pageup",34:"pagedown",35:"end",36:"home",37:"left",38:"up",39:"right",40:"down",45:"ins",46:"del",91:"meta",93:"meta",224:"meta"},g={106:"*",107:"+",109:"-",110:".",111:"/",186:";",187:"=",188:",",189:"-",190:".",191:"/",192:"`",219:"[",220:"\\",221:"]",222:"'"},y={"~":"`","!":"1","@":"2","#":"3",$:"4","%":"5","^":"6","&":"7","*":"8","(":"9",")":"0",_:"-","+":"=",":":";",'"':"'","<":",",">":".","?":"/","|":"\\"},q={option:"alt",command:"meta",return:"enter",escape:"esc",plus:"+",mod:/Mac|iPod|iPhone|iPad/.test(navigator.platform)?"meta":"ctrl"},S,w=1;w<20;++w)h[111+w]="f"+w;for(w=0;w<=9;++w)h[w+96]=w.toString();function C(e,t,a){if(e.addEventListener){e.addEventListener(t,a,!1);return}e.attachEvent("on"+t,a)}function T(e){if(e.type=="keypress"){var t=String.fromCharCode(e.which);return e.shiftKey||(t=t.toLowerCase()),t}return h[e.which]?h[e.which]:g[e.which]?g[e.which]:String.fromCharCode(e.which).toLowerCase()}function V(e,t){return e.sort().join(",")===t.sort().join(",")}function $(e){var t=[];return e.shiftKey&&t.push("shift"),e.altKey&&t.push("alt"),e.ctrlKey&&t.push("ctrl"),e.metaKey&&t.push("meta"),t}function B(e){if(e.preventDefault){e.preventDefault();return}e.returnValue=!1}function H(e){if(e.stopPropagation){e.stopPropagation();return}e.cancelBubble=!0}function O(e){return e=="shift"||e=="ctrl"||e=="alt"||e=="meta"}function J(){if(!S){S={};for(var e in h)e>95&&e<112||h.hasOwnProperty(e)&&(S[h[e]]=e)}return S}function U(e,t,a){return a||(a=J()[e]?"keydown":"keypress"),a=="keypress"&&t.length&&(a="keydown"),a}function X(e){return e==="+"?["+"]:(e=e.replace(/\+{2}/g,"+plus"),e.split("+"))}function I(e,t){var a,c,b,P=[];for(a=X(e),b=0;b<a.length;++b)c=a[b],q[c]&&(c=q[c]),t&&t!="keypress"&&y[c]&&(c=y[c],P.push("shift")),O(c)&&P.push(c);return t=U(c,P,t),{key:c,modifiers:P,action:t}}function D(e,t){return e===null||e===d?!1:e===t?!0:D(e.parentNode,t)}function v(e){var t=this;if(e=e||d,!(t instanceof v))return new v(e);t.target=e,t._callbacks={},t._directMap={};var a={},c,b=!1,P=!1,E=!1;function K(r){r=r||{};var o=!1,l;for(l in a){if(r[l]){o=!0;continue}a[l]=0}o||(E=!1)}function j(r,o,l,i,u,m){var f,_,A=[],k=l.type;if(!t._callbacks[r])return[];for(k=="keyup"&&O(r)&&(o=[r]),f=0;f<t._callbacks[r].length;++f)if(_=t._callbacks[r][f],!(!i&&_.seq&&a[_.seq]!=_.level)&&k==_.action&&(k=="keypress"&&!l.metaKey&&!l.ctrlKey||V(o,_.modifiers))){var Q=!i&&_.combo==u,W=i&&_.seq==i&&_.level==m;(Q||W)&&t._callbacks[r].splice(f,1),A.push(_)}return A}function x(r,o,l,i){t.stopCallback(o,o.target||o.srcElement,l,i)||r(o,l)===!1&&(B(o),H(o))}t._handleKey=function(r,o,l){var i=j(r,o,l),u,m={},f=0,_=!1;for(u=0;u<i.length;++u)i[u].seq&&(f=Math.max(f,i[u].level));for(u=0;u<i.length;++u){if(i[u].seq){if(i[u].level!=f)continue;_=!0,m[i[u].seq]=1,x(i[u].callback,l,i[u].combo,i[u].seq);continue}_||x(i[u].callback,l,i[u].combo)}var A=l.type=="keypress"&&P;l.type==E&&!O(r)&&!A&&K(m),P=_&&l.type=="keydown"};function G(r){typeof r.which!="number"&&(r.which=r.keyCode);var o=T(r);if(o){if(r.type=="keyup"&&b===o){b=!1;return}t.handleKey(o,$(r),r)}}function Y(){clearTimeout(c),c=setTimeout(K,1e3)}function z(r,o,l,i){a[r]=0;function u(k){return function(){E=k,++a[r],Y()}}function m(k){x(l,k,r),i!=="keyup"&&(b=T(k)),setTimeout(K,10)}for(var f=0;f<o.length;++f){var _=f+1===o.length,A=_?m:u(i||I(o[f+1]).action);N(o[f],A,i,r,f)}}function N(r,o,l,i,u){t._directMap[r+":"+l]=o,r=r.replace(/\s+/g," ");var m=r.split(" "),f;if(m.length>1){z(r,m,o,l);return}f=I(r,l),t._callbacks[f.key]=t._callbacks[f.key]||[],j(f.key,f.modifiers,{type:f.action},i,r,u),t._callbacks[f.key][i?"unshift":"push"]({callback:o,modifiers:f.modifiers,action:f.action,seq:i,level:u,combo:r})}t._bindMultiple=function(r,o,l){for(var i=0;i<r.length;++i)N(r[i],o,l)},C(e,"keypress",G),C(e,"keydown",G),C(e,"keyup",G)}v.prototype.bind=function(e,t,a){var c=this;return e=e instanceof Array?e:[e],c._bindMultiple.call(c,e,t,a),c},v.prototype.unbind=function(e,t){var a=this;return a.bind.call(a,e,function(){},t)},v.prototype.trigger=function(e,t){var a=this;return a._directMap[e+":"+t]&&a._directMap[e+":"+t]({},e),a},v.prototype.reset=function(){var e=this;return e._callbacks={},e._directMap={},e},v.prototype.stopCallback=function(e,t){var a=this;if((" "+t.className+" ").indexOf(" mousetrap ")>-1||D(t,a.target))return!1;if("composedPath"in e&&typeof e.composedPath=="function"){var c=e.composedPath()[0];c!==e.target&&(t=c)}return t.tagName=="INPUT"||t.tagName=="SELECT"||t.tagName=="TEXTAREA"||t.isContentEditable},v.prototype.handleKey=function(){var e=this;return e._handleKey.apply(e,arguments)},v.addKeycodes=function(e){for(var t in e)e.hasOwnProperty(t)&&(h[t]=e[t]);S=null},v.init=function(){var e=v(d);for(var t in e)t.charAt(0)!=="_"&&(v[t]=function(a){return function(){return e[a].apply(e,arguments)}}(t))},v.init(),p.Mousetrap=v,typeof n<"u"&&n.exports&&(n.exports=v),typeof define=="function"&&define.amd&&define(function(){return v})})(typeof window<"u"?window:null,typeof window<"u"?document:null)}),R=se(fe());(function(s){if(s){var n={},p=s.prototype.stopCallback;s.prototype.stopCallback=function(d,M,h,g){var y=this;return y.paused?!0:n[h]||n[g]?!1:p.call(y,d,M,h)},s.prototype.bindGlobal=function(d,M,h){var g=this;if(g.bind(d,M,h),d instanceof Array){for(var y=0;y<d.length;y++)n[d[y]]=!0;return}n[d]=!0},s.init()}})(typeof Mousetrap<"u"?Mousetrap:void 0);var le=s=>{s.directive("mousetrap",(n,{modifiers:p,expression:d},{evaluate:M})=>{let h=()=>d?M(d):n.click();p=p.map(g=>g.replace(/--/g," ").replace(/-/g,"+").replace(/\bslash\b/g,"/")),p.includes("global")&&(p=p.filter(g=>g!=="global"),R.default.bindGlobal(p,g=>{g.preventDefault(),h()})),R.default.bind(p,g=>{g.preventDefault(),h()})})},F=le;document.addEventListener("alpine:init",()=>{window.Alpine.plugin(F),window.Alpine.store("sidebar",{isOpen:window.Alpine.$persist(!0).as("isOpen"),collapsedGroups:window.Alpine.$persist(null).as("collapsedGroups"),groupIsCollapsed:function(n){return this.collapsedGroups.includes(n)},collapseGroup:function(n){this.collapsedGroups.includes(n)||(this.collapsedGroups=this.collapsedGroups.concat(n))},toggleCollapsedGroup:function(n){this.collapsedGroups=this.collapsedGroups.includes(n)?this.collapsedGroups.filter(p=>p!==n):this.collapsedGroups.concat(n)},close:function(){this.isOpen=!1},open:function(){this.isOpen=!0}});let s=localStorage.getItem("theme")??getComputedStyle(document.documentElement).getPropertyValue("--default-theme-mode");window.Alpine.store("theme",s==="dark"||s==="system"&&window.matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light"),window.addEventListener("theme-changed",n=>{let p=n.detail;localStorage.setItem("theme",p),p==="system"&&(p=window.matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light"),window.Alpine.store("theme",p)}),window.matchMedia("(prefers-color-scheme: dark)").addEventListener("change",n=>{localStorage.getItem("theme")==="system"&&window.Alpine.store("theme",n.matches?"dark":"light")}),window.Alpine.effect(()=>{window.Alpine.store("theme")==="dark"?document.documentElement.classList.add("dark"):document.documentElement.classList.remove("dark")})});})();
(function () {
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

    function openNewChatCargoModal(cargoId) {

       CustomPopup.open({
        title: `Выбрать машину для груза №${cargoId}`,

        body: `
        <div id="carrier-trucks-list">
            <p class="text-muted">Загрузка машин…</p>
        </div>
            `,

            footer: `
        <button class="btn btn-secondary btn-close-unread" onclick="CustomPopup.close()">Отмена</button>
        <button class="btn btn-warning btn-send" id="confirm-new-chat-cargo-btn">
            Создать чат
        </button>
                `
            });

        // 🔥 AJAX
       loadNewItems();

   }

   function openNewChatTruсkModal(truckId) {


     fetch(`/ajax/carrier/truck/${truckId}`)
     .then(r => r.json())
     .then(truck => {

       CustomPopup.open({
        title: `Выбрать груз для машины №${truckId} - ${truck.city} - ${truck.brand}`,

        body: `
        <div id="carrier-trucks-list">
            <p class="text-muted">Загрузка грузов…</p>
        </div>
            `,

            footer: `
        <button class="btn btn-secondary btn-close-unread" onclick="CustomPopup.close()">Отмена</button>
        <button class="btn btn-warning btn-send" id="confirm-new-chat-truck-btn">
            Создать чат
        </button>
                `
            });

        // 🔥 AJAX
       loadNewItems();
   })

 }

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
    if (e.target.id !== 'confirm-book-cargo-btn' && e.target.id !== 'confirm-new-chat-truck-btn' && e.target.id !== 'confirm-new-chat-cargo-btn')
        return 0;

    if (e.target.id == 'confirm-book-cargo-btn') {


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
    }

    if (e.target.id == 'confirm-new-chat-truck-btn') {
     const selected = document.querySelector(
        'input[name="carrier_truck"]:checked'
        );
     $('.userChat').attr('chatCargoId', selected.value)
     $('#dialog-modal').modal('show')
       var chatUserId = $('.userChat').attr('chatUserId')
     var chatTruckId = $('.userChat').attr('chatTruckId')
     var chatCargoId = $('.userChat').attr('chatCargoId')

      console.log('chatTruckId', chatTruckId)
     console.log('chatCargoId', chatCargoId)

        chatUserInfo();
        if (chatTruckId && chatCargoId) 
            loadMessages();
        initFancyUpload() 
 }

 if (e.target.id == 'confirm-new-chat-cargo-btn') {
     const selected = document.querySelector(
        'input[name="carrier_truck"]:checked'
        );
     $('.userChat').attr('chatTruckId', selected.value)
     $('#dialog-modal').modal('show')
      var chatUserId = $('.userChat').attr('chatUserId')
     var chatTruckId = $('.userChat').attr('chatTruckId')
     var chatCargoId = $('.userChat').attr('chatCargoId')

     console.log('chatTruckId', chatTruckId)
     console.log('chatCargoId', chatCargoId)

        chatUserInfo();
        if (chatTruckId && chatCargoId) 
            loadMessages();
        initFancyUpload() 
 }



 CustomPopup.close();
});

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

async function loadNewItems() {
    const container = document.getElementById('carrier-trucks-list');

    const res = await fetch('/ajax/carrier/newChatItems');
    const trucks = await res.json();

    if (trucks.type == 'truck') {
        if (!trucks.items.length) {
            container.innerHTML = '<p class="text-muted">Нет доступных машин</p>';
            return;
        }

        container.innerHTML = trucks.items.map(truck => `
        <label class="d-block mb-2 cursor-pointer">
            <input type="radio" name="carrier_truck" value="${truck.id}">
            <strong>${truck.brand}</strong>
            (${truck.plate_number}) — ${truck.city}
        </label>
        `).join('');
    }

    if (trucks.type == 'cargo') {
        if (!trucks.items.length) {
            container.innerHTML = '<p class="text-muted">Нет доступных грузов</p>';
            return;
        }



        container.innerHTML = trucks.items.map(truck => { 
            var date_load = (new Date(truck.date_load).toLocaleDateString('ru-RU'));
            var date_unload = (new Date(truck.date_unload).toLocaleDateString('ru-RU'));
            return `
        <label class="d-block mb-2 cursor-pointer">
            <input type="radio" name="carrier_truck" value="${truck.id}">
            <strong>№${truck.id}</strong>
            ${truck.load_city} — ${truck.unload_city} - ${truck.weignt ?? 0} т,  ${date_load} - ${date_unload} ${truck.cargo_type ?? ''}
        </label>
        `}).join('');
    }




}

let currentUserId = null;
let chatUserId = null;
let scrollBlock = null;

    /* ===================== OPEN CHAT ===================== */

document.addEventListener('click', function (e) {
    const link = e.target.closest('.lastMessage');
    if (!link) return;

    chatUserId = link.dataset.userId;

    chatCargoId = link.dataset.cargoId || 0;

    chatTruckId = link.dataset.truckId || 0;

    $('.book-cargo-icon').hide()
    if (chatCargoId) {
        $('.book-cargo-icon').attr('data-cargo-id', chatCargoId)
        $('.book-cargo-icon').attr('onclick', `openBookCargoModal(${chatCargoId})`)
        $('.book-cargo-icon').show()
    }


    $('.userChat').attr('chatUserId', chatUserId)

    $('.userChat').attr('chatCargoId', chatCargoId)

    $('.userChat').attr('chatTruckId', chatTruckId)

    if (chatTruckId  == 0 || chatCargoId == 0) {

        if (chatTruckId == 0) {
            openNewChatCargoModal(chatCargoId)
            $('#dialog-modal').modal('hide')
        }

        if (chatCargoId == 0) {
            openNewChatTruсkModal(chatTruckId)
            $('#dialog-modal').modal('hide')
        }
    } else {
        $('#dialog-modal').modal('show')
    }

    $('body').off('click', '#closeUnreadBtn').on('click', '#closeUnreadBtn', function(){
     $('#dialog-modal').modal('hide')
     var chatUserId = $('.userChat').attr('chatUserId')
     var chatTruckId = $('.userChat').attr('chatTruckId')
     var chatCargoId = $('.userChat').attr('chatCargoId')
     fetch(`/chat/${chatUserId}/${chatTruckId}/${chatCargoId}/mark-last-unread`);
 })


    scrollBlock = document.getElementById('scroll_block');
        currentUserId = $('#scroll_block').data('authuserid'); // передай auth()->id()
        scrollBlock.innerHTML = '';



        chatUserInfo();
        if (chatTruckId && chatCargoId) 
            loadMessages();
        initFancyUpload() 
    });

function resetFancyUpload() {
    document.getElementById('documents_ids').value = '';

    $('.ff_fileupload_remove_file').click()
}

function initFancyUpload() {

    // защита от повторной инициализации
    if ($('.dropzone').data('ff-initialized')) {
        return;
    }

    $('.dropzone')
    .data('ff-initialized', true)
    .FancyFileUpload({

            url: '/chat/upload',   // Laravel route
            fieldName: 'file',

            maxfilesize: 5000000,        // 5 MB
            edit: false,
            retry: false,
            delete: false,
            params: {
                _token: document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content')
            },


            uploadcompleted: function (e, data) {

                if (!data.result || !data.result.file_id) {
                    return;
                }

                const input = document.getElementById('documents_ids');

                input.value = input.value
                ? input.value + ';' + data.result.file_id
                : data.result.file_id;
            },

            added: function (e, data) {

                let valid = true;

                $.each(data.files, function (_, file) {
                    if (file.size > 5000000) {
                        alert('Max file size 5 MB');
                        valid = false;
                        return false;
                    }
                });

                if (!valid) {
                    return false;
                }

                // 🔥 автозагрузка как в старом проекте
                setTimeout(function () {
                    $('.ff_fileupload_start_upload').trigger('click');
                    $('.ff_fileupload_actions').addClass('d-none');
                }, 50);
            }
        });
}

document.getElementById('dialog-modal')
?.addEventListener('hidden.bs.modal', () => {
    stopPolling();
    chatUserId = null;
    lastMessageId = 0;
});
    /* ===================== LOAD ===================== */

function loadMessages() {
   var chatUserId = $('.userChat').attr('chatUserId')
   var chatTruckId = $('.userChat').attr('chatTruckId')
   var chatCargoId = $('.userChat').attr('chatCargoId')
   fetch(`/chat/${chatUserId}/${chatTruckId}/${chatCargoId}/messages`)
   .then(r => r.json())
   .then(messages => {
    scrollBlock.innerHTML = '';
    lastMessageId = 0;

    messages.forEach(m => {
        scrollBlock.appendChild(renderMessage(m));
        lastMessageId = Math.max(lastMessageId, m.id);
    });

    scrollToBottom();
    markRead();
    initFancybox();
            startPolling(); // 🔥 ЗАПУСК
        });
}
function chatUserInfo() {
   var chatUserId = $('.userChat').attr('chatUserId')
   var chatTruckId = $('.userChat').attr('chatTruckId')
   var chatCargoId = $('.userChat').attr('chatCargoId')
   fetch(`/chat/${chatUserId}/${chatTruckId}/${chatCargoId}/info`)
   .then(r => r.json())
   .then(info => {

      if  (info.user.org_type == 'carrier')  {
         var date_load = (new Date(info.cargo.date_load).toLocaleDateString('ru-RU'));
            var date_unload = (new Date(info.cargo.date_unload).toLocaleDateString('ru-RU'));
         $('.userChat2').show()
         $('.userChat2').val(`Чат по грузу ${info.cargo.load_city} - ${info.cargo.unload_city} (${info.cargo.weignt ?? 0} т, ${date_load} - ${date_unload} ${info.cargo.cargo_type ?? ''})`)
          $('.userChat').val(`Машина №${info.truck.id} ${info.truck.city ?? ''} ${info.truck.brand} - Перевозчик ${info.user.name}`)
      } else if (info.user.org_type == 'shipper') {
           $('.userChat2').hide()
      $('.userChat').val(`Груз №${info.cargo.id} - Отправитель грузов ${info.user.name}`)
      }
   
  });
}



    /* ===================== SEND ===================== */

const sendBtn = document.getElementById('sendMessageBtn');
const textarea = document.getElementById('message_text');

if (sendBtn) {
    sendBtn.addEventListener('click', sendMessage);
}

textarea?.addEventListener('keydown', function (e) {
    if (e.ctrlKey && e.key === 'Enter') {
        sendMessage();
    }
});

function sendMessage() {
    var chatUserId = $('.userChat').attr('chatUserId')
    var chatTruckId = $('.userChat').attr('chatTruckId')
    var chatCargoId = $('.userChat').attr('chatCargoId')
    const text = textarea.value.trim();
    const docs = document.getElementById('documents_ids')?.value ?? '';

    if (!text && !docs) return;

    fetch(`/chat/${chatUserId}/${chatTruckId}/${chatCargoId}/send`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            message: text,
            documents_ids: docs
        })
    }).then(() => {
        textarea.value = '';
        if (document.getElementById('documents_ids')) {
            document.getElementById('documents_ids').value = '';
        }
        loadMessages();
        resetFancyUpload()
    });
}

    /* ===================== RENDER ===================== */

function renderMessage(message) {
    var chatUserId = $('.userChat').attr('chatUserId')
    var chatTruckId = $('.userChat').attr('chatTruckId')
    var chatCargoId = $('.userChat').attr('chatCargoId')

    scrollBlock = document.getElementById('scroll_block');
        currentUserId = $('#scroll_block').data('authuserid'); // передай auth()->id()
        const isMine = Number(message.from_user_id) === Number(currentUserId);
        const wrap = document.createElement('div');
        wrap.className = `
            dialog-message alert border-0 w-75 mb-1 p-2 fw-bold
            ${isMine ? 'left-message ms-auto' : 'right-message'}
        `;

        /* HEADER */
        const header = document.createElement('div');
        header.className = 'd-flex justify-content-between text-muted align-items-center';

        header.innerHTML = `
            <span>${formatDate(message.created_at)}</span>
            <span>${message.from_user?.name ?? ''}</span>
        `;

        wrap.appendChild(header);

        /* TEXT */
        if (message.message) {
            const text = document.createElement('div');
            text.className = 'w-100';
            text.textContent = message.message;
            wrap.appendChild(text);
        }

        /* ATTACHMENTS */
        if (message.media?.length) {
            const att = document.createElement('div');
            att.className = 'attachments d-flex gap-2 mt-1 flex-wrap';

            message.media.forEach(file => {

                if (file.is_image) {
                    att.innerHTML += `
                        <a href="${file.url}"
                           data-fancybox="chat-${message.id}">
                            <img src="${file.url}"
                                 style="max-width:120px;border-radius:4px;">
                        </a>
                    `;
                } else {
                    att.innerHTML += `
                        <a href="${file.url}" target="_blank"
                           class="d-flex align-items-center gap-1">
                            <i class="fas fa-file-pdf text-danger"></i>
                            ${file.filename ?? 'File'}
                        </a>
                    `;
                }
            });

            wrap.appendChild(att);
        }

        /* CHECKS */
        if (isMine) {
            const checks = document.createElement('div');
            checks.className = 'text-end text-muted small';

            checks.innerHTML = message.is_read
            ? '<i class="fas fa-check-double"></i>'
            : '<i class="fas fa-check"></i>';

            wrap.appendChild(checks);
        }

        return wrap;
    }

    /* ===================== READ ===================== */

    function markRead() {
        var chatUserId = $('.userChat').attr('chatUserId')
        var chatTruckId = $('.userChat').attr('chatTruckId')
        var chatCargoId = $('.userChat').attr('chatCargoId')
        fetch(`/chat/${chatUserId}/${chatTruckId}/${chatCargoId}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
    }

    /* ===================== HELPERS ===================== */

    function scrollToBottom() {
        scrollBlock.scrollTop = scrollBlock.scrollHeight;
    }

    function formatDate(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleString();
    }

    function initFancybox() {
        if (!window.Fancybox) return;

        Fancybox.bind('[data-fancybox]', {
            Thumbs: false,
            Toolbar: true
        });
    }

    function loadNewMessages() {
        var chatUserId = $('.userChat').attr('chatUserId')
        var chatTruckId = $('.userChat').attr('chatTruckId')
        var chatCargoId = $('.userChat').attr('chatCargoId')
        if (!chatUserId) return;

        fetch(`/chat/${chatUserId}/${chatTruckId}/${chatCargoId}/messages?after_id=${lastMessageId}`)
        .then(r => r.json())
        .then(messages => {

            if (!messages.length) return;

            messages.forEach(m => {
                scrollBlock.appendChild(renderMessage(m));
                lastMessageId = Math.max(lastMessageId, m.id);
            });

            scrollToBottom();
            initFancybox();
            markRead();
        });
    }

    let pollTimer = null;
    let lastMessageId = 0;
    function startPolling() {
        stopPolling();

        pollTimer = setInterval(() => {
            loadNewMessages();
        }, 3000);
    }
    function stopPolling() {
        if (pollTimer) {
            clearInterval(pollTimer);
            pollTimer = null;
        }
    }




    document.addEventListener('click', function (e) {
        const logoutLink = e.target.closest('a[href$="logout"]');

        if (!logoutLink) return;

        e.preventDefault();

    // ⛔ останавливаем Livewire ДО logout
        if (window.Livewire) {
            Livewire.stop();
        }

    // ⛔ убираем browser confirm
        window.onbeforeunload = null;

    // ✅ обычный logout
        window.location.href = logoutLink.href;
    });


})();



