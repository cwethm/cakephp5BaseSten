(function (global) {
    'use strict';

    function randomRequestId() {
        const rand = Math.random().toString(36).slice(2);
        const now = Date.now().toString(36);
        return 'req_' + now + '_' + rand;
    }

    function validateSelectionPayload(payload, requestId) {
        if (!payload || typeof payload !== 'object') {
            return false;
        }
        if (payload.version !== 1) {
            return false;
        }
        if (payload.requestId !== requestId) {
            return false;
        }
        if (payload.type !== 'assets.selected' && payload.type !== 'assets.cancelled') {
            return false;
        }
        if (!Array.isArray(payload.assetIds)) {
            return false;
        }
        for (const id of payload.assetIds) {
            if (!Number.isInteger(id) || id <= 0) {
                return false;
            }
        }

        return true;
    }

    function buildPickerUrl(options, requestId, mode) {
        const opts = options || {};
        const pickerBaseUrl = opts.pickerUrl || '/digital-asset-manager/assets/picker-window';
        const origin = global.location.origin;
        const allowMultiple = opts.multiple === false ? '0' : '1';

        const params = new URLSearchParams({
            requestId: requestId,
            origin: origin,
            multiple: allowMultiple
        });
        if (opts.targetModel) {
            params.set('target_model', String(opts.targetModel));
        }
        if (opts.targetId) {
            params.set('target_id', String(opts.targetId));
        }
        if (opts.role) {
            params.set('role', String(opts.role));
        }
        if (mode === 'modal') {
            params.set('embedded', '1');
        }

        return {
            url: pickerBaseUrl + '?' + params.toString(),
            origin: origin
        };
    }

    function openWindowPicker(options) {
        const opts = options || {};
        const requestId = opts.requestId || randomRequestId();
        const pickerUrl = buildPickerUrl(opts, requestId, 'window');
        const popup = global.open(pickerUrl.url, 'dam-picker', 'width=1100,height=800');
        if (!popup) {
            return Promise.reject(new Error('Popup blocked'));
        }

        return new Promise(function (resolve, reject) {
            const timeoutMs = typeof opts.timeoutMs === 'number' ? opts.timeoutMs : 5 * 60 * 1000;
            let done = false;

            const cleanup = function () {
                global.removeEventListener('message', onMessage);
                clearInterval(closedPoll);
                clearTimeout(timeout);
            };

            const finish = function (result, isError) {
                if (done) {
                    return;
                }
                done = true;
                cleanup();
                if (isError) {
                    reject(result);
                } else {
                    resolve(result);
                }
            };

            const onMessage = function (event) {
                if (event.origin !== pickerUrl.origin) {
                    return;
                }
                if (event.source !== popup) {
                    return;
                }
                if (!validateSelectionPayload(event.data, requestId)) {
                    return;
                }

                if (event.data.type === 'assets.cancelled') {
                    finish(null, false);
                    return;
                }

                finish(event.data.assetIds, false);
            };

            const closedPoll = global.setInterval(function () {
                if (popup.closed) {
                    finish(new Error('Picker window was closed before selection'), true);
                }
            }, 300);

            const timeout = global.setTimeout(function () {
                finish(new Error('Picker selection timed out'), true);
            }, timeoutMs);

            global.addEventListener('message', onMessage);
        });
    }

    function openModalPicker(options) {
        const opts = options || {};
        const requestId = opts.requestId || randomRequestId();
        const pickerUrl = buildPickerUrl(opts, requestId, 'modal');

        if (!global.bootstrap || !global.bootstrap.Modal) {
            return openWindowPicker(opts);
        }

        const modalRoot = global.document.createElement('div');
        modalRoot.className = 'modal fade';
        modalRoot.tabIndex = -1;
        modalRoot.setAttribute('aria-hidden', 'true');
        modalRoot.innerHTML = ''
            + '<div class="modal-dialog modal-xl modal-dialog-scrollable">'
            + '  <div class="modal-content">'
            + '    <div class="modal-header">'
            + '      <h5 class="modal-title">Media Picker</h5>'
            + '      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>'
            + '    </div>'
            + '    <div class="modal-body p-0" style="min-height: 70vh;">'
            + '      <iframe title="Media Picker" style="width: 100%; height: 70vh; border: 0;" referrerpolicy="same-origin"></iframe>'
            + '    </div>'
            + '  </div>'
            + '</div>';

        const iframe = modalRoot.querySelector('iframe');
        iframe.src = pickerUrl.url;

        global.document.body.appendChild(modalRoot);
        const modalInstance = new global.bootstrap.Modal(modalRoot, {
            backdrop: true,
            keyboard: true
        });

        return new Promise(function (resolve, reject) {
            const timeoutMs = typeof opts.timeoutMs === 'number' ? opts.timeoutMs : 5 * 60 * 1000;
            let done = false;

            const cleanup = function () {
                global.removeEventListener('message', onMessage);
                modalRoot.removeEventListener('hidden.bs.modal', onHidden);
                clearTimeout(timeout);
                if (modalRoot.parentNode) {
                    modalRoot.parentNode.removeChild(modalRoot);
                }
            };

            const finish = function (result, isError) {
                if (done) {
                    return;
                }
                done = true;
                cleanup();
                if (isError) {
                    reject(result);
                } else {
                    resolve(result);
                }
            };

            const onHidden = function () {
                finish(null, false);
            };

            const onMessage = function (event) {
                if (event.origin !== pickerUrl.origin) {
                    return;
                }
                if (event.source !== iframe.contentWindow) {
                    return;
                }
                if (!validateSelectionPayload(event.data, requestId)) {
                    return;
                }

                if (event.data.type === 'assets.cancelled') {
                    modalInstance.hide();
                    finish(null, false);
                    return;
                }

                modalInstance.hide();
                finish(event.data.assetIds, false);
            };

            const timeout = global.setTimeout(function () {
                modalInstance.hide();
                finish(new Error('Picker selection timed out'), true);
            }, timeoutMs);

            modalRoot.addEventListener('hidden.bs.modal', onHidden);
            global.addEventListener('message', onMessage);
            modalInstance.show();
        });
    }

    global.DamPickerClient = {
        openWindowPicker: openWindowPicker,
        openModalPicker: openModalPicker
    };
})(window);
