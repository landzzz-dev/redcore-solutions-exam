import '@mdi/font/css/materialdesignicons.css'
import 'vuetify/styles'
import { createVuetify } from 'vuetify'
import { VCardTitle } from 'vuetify/components';

const vuetify = createVuetify({
    aliases: {
        VTitle: VCardTitle
    },

    defaults: {
        VBtn: {
            class: 'text-none'
        },
        VTextField: {
            density: 'comfortable'
        },
        VAutocomplete: {
            density: 'comfortable'
        },
        VDataTable: {
            hover: true
        },
        VCardTitle: {
            class: 'd-flex align-center justify-space-between bg-primary'
        }
    }
});

export default vuetify;
