/* eslint-disable no-var */

define([], function () {

    'use strict';

    /**
     * Initialise advanced profile field behaviour.
     */
    function init() {

        // Add class
        const container = document.getElementById('fitem_id_profile_field_tou');
        const fieldId = document.getElementById('id_profile_field_tou');

        container.classList.add('state-ut-police');

        fieldId.addEventListener('change', function () {
            if (fieldId.value === 'State / UT Police') {
                container.classList.add('state-ut-police');
                container.classList.remove('cpo-capf');
            } else if (fieldId.value === 'CPO / CAPF') {
                container.classList.remove('state-ut-police');
                container.classList.add('cpo-capf');
            } else {
                container.classList.remove('state-ut-police');
                container.classList.remove('cpo-capf');
            }
        });
    }

    return {
        init: init
    };
});
