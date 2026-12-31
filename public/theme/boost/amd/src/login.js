
define([], function() {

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
        if (!window.isSecureContext || !window.crypto || !window.crypto.subtle) {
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

    /**
     * Clear all password and text input fields.
     *
     * @returns {void}
     */
    function clearInputs() {
        var inputs = document.querySelectorAll('input[type=password], input[type=text]');
        var i;

        for (i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
    }

    /**
     * Initialise login form encryption handler.
     *
     * @param {Object} config
     * @returns {void}
     */
    function init(config) {

        var form = document.getElementById('login');
        if (!form) {
            return;
        }

        var pwd = document.getElementById('password');
        if (pwd) {
            pwd.setAttribute('autocomplete', 'off');
        }

        var encryptionEndpoint = config && config.url ? config.url : 'encryption_key.php';
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            var pwdField = document.getElementById('password');
            if (!pwdField || !pwdField.value) {
                form.submit();
                return;
            }
            var password = pwdField.value;

            getEncryptionConfig(encryptionEndpoint).then(function(configData) {
                return encryptValue(password, configData);
            }).then(function(payload) {
                pwdField.value = payload;
                return form.submit();
            }).catch(function(error) {
                // Log the failure details without exposing the password or encrypted payload.
                // eslint-disable-next-line no-console
                console.error('Secure login password encryption failed:', error);
                pwdField.value = password;
                var errorMessage = form.querySelector('.encryption-error');
                if (!errorMessage) {
                    errorMessage = document.createElement('div');
                    errorMessage.className = 'alert alert-danger encryption-error';
                    errorMessage.setAttribute('role', 'alert');
                    form.insertBefore(errorMessage, form.firstChild);
                }
                errorMessage.textContent = window.isSecureContext
                    ? 'Unable to securely encrypt your password. Please try again.'
                    : 'Secure login requires HTTPS. Please reopen this page using HTTPS.';
                return false;
            });
        });

        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                clearInputs();
            }
        });
    }

    return {
        init: init
    };
});
