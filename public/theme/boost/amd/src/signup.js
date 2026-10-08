

define([], function () {

    'use strict';

    var encryptionConfig = null;

    /**
     *
     * @param {string|Uint8Array} value
     */
    function base64UrlEncode(value) {
        var binary = '';
        var index;

        if (typeof value === 'string') {
            binary = value;
        } else {
            for (index = 0; index < value.length; index++) {
                binary += String.fromCharCode(value[index]);
            }
        }

        return btoa(binary)
            .replace(/\+/g, '-')
            .replace(/\//g, '_')
            .replace(/[=]+$/g, '');
    }

    /**
     *
     * @param {string} pem
     */
    function pemToArrayBuffer(pem) {
        var base64 = pem
            .replace('-----BEGIN PUBLIC KEY-----', '')
            .replace('-----END PUBLIC KEY-----', '')
            .replace(/\s+/g, '');
        var binary = atob(base64);
        var bytes = new Uint8Array(binary.length);
        var i;

        for (i = 0; i < binary.length; i++) {
            bytes[i] = binary.charCodeAt(i);
        }

        return bytes.buffer;
    }

    /**
     *
     * @param {string} url
     */
    function getEncryptionConfig(url) {
        var endpoint = url || 'encryption_key.php';

        if (encryptionConfig) {
            return Promise.resolve(encryptionConfig);
        }

        return fetch(endpoint, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(function(response) {
            if (!response.ok) {
                throw new Error('Unable to load encryption configuration.');
            }
            return response.json();
        }).then(function(config) {
            if (!config || !config.publickey || !config.keyid) {
                throw new Error('Encryption configuration is missing.');
            }
            encryptionConfig = config;
            return config;
        });
    }

    /**
     *
     * @param {string} value
     * @param {Object} config
     */
    function encryptValue(value, config) {
        if (!window.crypto || !window.crypto.subtle) {
            return Promise.reject(new Error('WebCrypto is unavailable.'));
        }

        var keyBytes = new Uint8Array(32);
        var iv = new Uint8Array(12);
        var encoder = new TextEncoder();
        var plaintext = encoder.encode(value);
        var ciphertext;

        window.crypto.getRandomValues(keyBytes);
        window.crypto.getRandomValues(iv);

        return window.crypto.subtle.importKey('raw', keyBytes, 'AES-GCM', false, ['encrypt'])
            .then(function(aesKey) {
                return window.crypto.subtle.encrypt({name: 'AES-GCM', iv: iv}, aesKey, plaintext);
            })
            .then(function(encryptedValue) {
                ciphertext = encryptedValue;
                return window.crypto.subtle.importKey(
                    'spki',
                    pemToArrayBuffer(config.publickey),
                    {name: 'RSA-OAEP', hash: 'SHA-1'},
                    false,
                    ['encrypt']
                );
            })
            .then(function(publicKey) {
                return window.crypto.subtle.encrypt({name: 'RSA-OAEP'}, publicKey, keyBytes);
            })
            .then(function(wrappedKey) {
                return JSON.stringify({
                    alg: 'rsa-aes-gcm',
                    kid: config.keyid,
                    k: base64UrlEncode(new Uint8Array(wrappedKey)),
                    iv: base64UrlEncode(iv),
                    ct: base64UrlEncode(new Uint8Array(ciphertext))
                });
            });
    }

    /* ===============================
       UI HELPERS
    =============================== */

    /**
     * Show OTP message.
     *
     * @param {string} msg Message text
     * @param {string} type Alert type
     */
    function showMessage(msg, type) {
        var messageDiv = document.getElementById('otp_message');
        if (!messageDiv) {
            return;
        }

        messageDiv.className = 'alert alert-' + type;
        messageDiv.innerHTML = msg;
        messageDiv.style.display = 'block';
    }

    /**
     * Start resend OTP countdown.
     *
     * @param {string} label Button label
     */
    function startResendCountdown(label) {
        var resendBtn = document.getElementById('id_resend_otp_btn');
        if (!resendBtn) {
            return;
        }

        resendBtn.disabled = true;
        var countdown = 60;

        var interval = setInterval(function () {
            resendBtn.innerHTML = 'Resend in ' + countdown + 's';
            countdown--;

            if (countdown < 0) {
                clearInterval(interval);
                resendBtn.innerHTML = label;
                resendBtn.disabled = false;
            }
        }, 1000);
    }

    /* ===============================
       OTP HANDLER
    =============================== */

    /**
     * Send OTP to email.
     *
     * @param {Object} config Configuration object
     */
    function sendOTP(config) {
        var emailInput = document.getElementById('id_email');
        if (!emailInput) {
            return;
        }

        var email = emailInput.value.replace(/^\s+|\s+$/g, '');

        if (!email) {
            showMessage('Please enter your email address first.', 'danger');
            return;
        }

        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showMessage('Please enter a valid email address.', 'danger');
            return;
        }

        var sendBtn = document.getElementById('id_send_otp_btn');
        var resendBtn = document.getElementById('id_resend_otp_btn');
        var loader = document.getElementById('otp_loader');

        if (loader) {
            loader.style.display = 'inline-block';
        }
        if (sendBtn) {
            sendBtn.disabled = true;
        }
        if (resendBtn) {
            resendBtn.disabled = true;
        }

        var xhr = new XMLHttpRequest();
        xhr.open('POST', config.signupurl, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {

                if (loader) {
                    loader.style.display = 'none';
                }
                if (sendBtn) {
                    sendBtn.disabled = false;
                }
                if (resendBtn) {
                    resendBtn.disabled = false;
                }

                if (xhr.status === 200) {

                    var response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        showMessage('Invalid server response.', 'danger');
                        return;
                    }

                    if (response.success) {

                        if (sendBtn) {
                            sendBtn.style.display = 'none';
                        }

                        var otpSection = document.getElementById('otp_section');
                        if (otpSection) {
                            otpSection.style.display = 'block';
                        }

                        showMessage('OTP sent to your email.', 'success');
                        startResendCountdown(config.resendlabel);

                    } else {
                        showMessage(response.message || 'Failed to send OTP.', 'danger');
                    }
                } else {
                    showMessage('Network error. Please try again.', 'danger');
                }
            }
        };

        xhr.send('ajax_send_otp=1&email=' + encodeURIComponent(email));
    }

    /* ===============================
       INIT
    =============================== */

    /**
     * Initialise signup OTP handler.
     *
     * @param {Object} config Configuration object
     */
    function init(config) {

        if (config && config.otpenabled) {
            window.sendOTP = function () {
                sendOTP(config);
            };
        }

        var form = document.querySelector('form');
        if (!form) {
            return;
        }

        form.addEventListener('submit', function(event) {
            if (event.defaultPrevented) {
                return;
            }

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
                return;
            }

            event.preventDefault();

            var fields = [];
            var ein = form.querySelector('#id_profile_field_EIN');
            var password = form.querySelector('#id_password');

            if (ein && ein.value) {
                fields.push({element: ein, value: ein.value});
            }
            if (password && password.value) {
                fields.push({element: password, value: password.value});
            }

            if (!fields.length) {
                form.submit();
                return;
            }

            getEncryptionConfig(config && config.url).then(function(encryption) {
                return Promise.all(fields.map(function(field) {
                    return encryptValue(field.value, encryption);
                }));
            }).then(function(payloads) {
                fields.forEach(function(field, index) {
                    field.element.value = payloads[index];
                });
                return form.submit();
            }).catch(function() {
                fields.forEach(function(field) {
                    field.element.value = field.value;
                });
                var errorMessage = form.querySelector('.encryption-error');
                if (!errorMessage) {
                    errorMessage = document.createElement('div');
                    errorMessage.className = 'alert alert-danger encryption-error';
                    errorMessage.setAttribute('role', 'alert');
                    form.insertBefore(errorMessage, form.firstChild);
                }
                errorMessage.textContent = 'Unable to securely encrypt your signup details. Please try again.';
                return false;
            });
        }, false);

        // remove d-flex.
        const containertoucpo = document.getElementById('fitem_id_profile_field_toucpo');
        if (containertoucpo) {
            containertoucpo.querySelectorAll('.d-flex').forEach(function(el) {
                el.classList.remove('d-flex');
            });
        }
        // remove d-flex.
        const containersp = document.getElementById('fitem_id_profile_field_sp');
        if (containersp) {
            containersp.querySelectorAll('.d-flex').forEach(function(el) {
                el.classList.remove('d-flex');
            });
        }
    }

    return {
        init: init
    };
});
