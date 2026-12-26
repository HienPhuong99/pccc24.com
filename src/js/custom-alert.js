'use strict';

(function () {
    window.CustomAlert = CustomAlert;
    
    var template;
    var showing = false;

    function CustomAlert(config, callback = null) {
        config = getFinalConfig(config);
        if (config.targets) {
            var limit = config.targets.length;
    
            if (limit > 0) {
                var dialog = new DialogAlert(config, callback);    
                for (var i = 0; i < limit; i++) {
                    setupEvents(config.targets[i], dialog);
                }
            }
        } else {
            var dialog = new DialogAlert(config, callback);
            dialog.show();
        }
    }

    function DialogAlert(settings, callback) {
        var _this = this;
        var modal = getTemplateAlert(settings);        
        var close = modal.querySelector('.custom-alert-btn-close');
        var body  = modal.querySelector('.custom-alert-body');
        var messageText = document.createElement('span');
        messageText.innerHTML = settings.body
       
        close.innerHTML = settings.btn_close;
        var required = settings.required;
        var iconSpan = document.createElement('span');
        iconSpan.classList.add('flex');
        iconSpan.classList.add('justify-center')
        iconSpan.classList.add('icon')
        iconSpan.classList.add('mb-2')
        if(settings.danger){
            body.classList.add('danger');
            iconSpan.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">'
            +
              '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>';
            body.appendChild(iconSpan);
        }
        else{
            body.classList.add('success');
            iconSpan.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8"> '
            +
                '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            body.appendChild(iconSpan);
        }

        body.appendChild(messageText)

        close.addEventListener('click', closeAlert);        
      
        if (settings.has_overlay) {
            var overlay = document.createElement('DIV');
            modal.appendChild(overlay);
            overlay.className = 'custom-overlay';
            if (!required){
                overlay.addEventListener('click', closeAlert);

                setTimeout(function() {
                    _this.hide();
                    _this.setContext(undefined);
                }, 1500);
            
            }
        }

        function closeAlert(event) {
            event.preventDefault();
            _this.hide();
            if (typeof callback === 'function') {
                callback(true, _this.context);
            }
            _this.setContext(undefined);
        }

        _this.modal = modal;
    }

    DialogAlert.prototype.setContext = function (context) {
        this.context = context;
    };

    DialogAlert.prototype.show = function () {
        if (showing) {
            $warn('CustomConfir: There\'s already a alert showing');
            return;
        }
        
        showing = true;
       
        document.body.appendChild(this.modal);
        
    };

    DialogAlert.prototype.hide = function () {
        showing = false;
        this.modal.remove();
    };

    function getFinalConfig(config) {
        var _defaults = {
            title: "Thông báo",
            body: "Thông báo",
            btn_yes: "OK",            
            btn_close: '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"  class="w-4 h-4">'+
                        '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />'+
                      '</svg>',
            required: false,
            classname: '',
            has_overlay: true,
            danger: false,
        };

        if (typeof config === 'string') {
            _defaults.targets = config;
        } else if (typeof config === 'object') {
            Object.assign(_defaults, config)
        }

        if (typeof _defaults.targets === 'string') {
            _defaults.targets = document.querySelectorAll(_defaults.targets);
        } else if (typeof _defaults.targets === 'object' && ! _defaults.targets.length) {
            _defaults.targets = [_defaults.targets];
        }

        return _defaults;
    }

    function setupEvents(el, dialog) {
        el.addEventListener('click', function (event) {
            event.preventDefault();
            dialog.setContext(el);
            dialog.show();
        }, false);
    }

    function getTemplateAlert(settings) {
        var class_content = settings.classname;
        if (! template) {
            template = document.createElement('DIV');
            template.className = 'custom-alert';
            template.innerHTML = `<div class="custom-alert-content ${class_content}">
                                    <header class="custom-alert-header"> 
                                        <button class="custom-alert-btn-close">
                                            <i class="fa fa-times"></i>
                                        </button> 
                                    </header> 
                                    <div class="custom-alert-body">

                                    </div>
                                </div>`;
        }

        return template.cloneNode(true);
    }

    function $warn() {
        if (typeof window.console === 'object' && typeof console.warn === 'function') {
            console.warn.apply(console, arguments);
        }
    }

})();
