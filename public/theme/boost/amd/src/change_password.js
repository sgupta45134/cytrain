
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
     */
    function getEncryptionConfig() {
        if (encryptionConfig) {
            return Promise.resolve(encryptionConfig);
        }

        return fetch('encryption_key.php', {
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

    /**
     *
     */
    function clearInputs() {
        var inputs = document.querySelectorAll('input[type=password], input[type=text]');
        var i;

        for (i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
        }
    }

    /**
     *
     * @param {Object} config
     */
    function init(config) {
        var form = document.querySelector('form');
        if (!form) {
            return;
        }

        var pwd = document.getElementById('id_password');
        if (pwd) {
            pwd.setAttribute('autocomplete', 'off');
        }

        var newpwd1 = document.getElementById('id_newpassword1');
        if (newpwd1) {
            newpwd1.setAttribute('autocomplete', 'off');
        }

        var newpwd2 = document.getElementById('id_newpassword2');
        if (newpwd2) {
            newpwd2.setAttribute('autocomplete', 'off');
        }

        var encryptionEndpoint = config && config.url ? config.url : 'encryption_key.php';

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            var fields = [];
            var pwdField = document.getElementById('id_password');
            var newpwd1Field = document.getElementById('id_newpassword1');
            var newpwd2Field = document.getElementById('id_newpassword2');

            if (pwdField && pwdField.value) {
                fields.push({element: pwdField, value: pwdField.value});
            }
            if (newpwd1Field && newpwd1Field.value) {
                fields.push({element: newpwd1Field, value: newpwd1Field.value});
            }
            if (newpwd2Field && newpwd2Field.value) {
                fields.push({element: newpwd2Field, value: newpwd2Field.value});
            }

            if (!fields.length) {
                form.submit();
                return;
            }

            getEncryptionConfig(encryptionEndpoint).then(function(configData) {
                return Promise.all(fields.map(function(field) {
                    return encryptValue(field.value, configData);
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
                errorMessage.textContent = 'Unable to securely encrypt your password. Please try again.';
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