/* eslint-disable linebreak-style */
/* eslint-disable no-var */

define([], function () {
    'use strict';

    /**
     * Initialise CAPTCHA behaviour.
     *
     * @param {Object} config
     * @param {string} config.url AJAX endpoint for captcha
     * @returns {void}
     */
    function init(config) {
        if (!config || !config.url) {
            return;
        }

        /**
         * Load CAPTCHA content via AJAX.
         *
         * @private
         * @returns {void}
         */
        function loadCaptcha() {
            var el = document.getElementById('local_captcha_display');
            var btn = document.getElementById('captcha_reload_btn');

            if (el) {
                el.textContent = 'Loading...';
            }
            if (btn) {
                btn.disabled = true;
            }

            fetch(config.url + '?ts=' + Date.now(), {
                credentials: 'same-origin'
            })
                .then(function (response) {
                    return response.text();
                })
                .then(function (text) {
                    if (el) {
                        el.textContent = text;
                    }
                    if (btn) {
                        btn.disabled = false;
                    }
                })
                .catch(function () {
                    if (el) {
                        el.textContent = 'Error';
                    }
                    if (btn) {
                        btn.disabled = false;
                    }
                });
        }

        loadCaptcha();

        var reloadBtn = document.getElementById('captcha_reload_btn');
        if (reloadBtn) {
            reloadBtn.addEventListener('click', function (e) {
                e.preventDefault();
                loadCaptcha();
            });
        }
    }

    return {
        init: init
    };
});
