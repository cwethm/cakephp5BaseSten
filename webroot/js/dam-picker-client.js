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

    function openWindowPicker(options) {
        const opts = options || {};
        const pickerBaseUrl = opts.pickerUrl || '/digital-asset-manager/assets/picker-window';
        const requestId = opts.requestId || randomRequestId();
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

        const popup = global.open(pickerBaseUrl + '?' + params.toString(), 'dam-picker', 'width=1100,height=800');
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
                if (event.origin !== origin) {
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

    global.DamPickerClient = {
        openWindowPicker: openWindowPicker
    };
})(window);
