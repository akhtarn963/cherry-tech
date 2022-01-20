import Vue from 'vue';
import axios from 'axios'
import VueRouter from 'vue-router';
import Vuelidate from 'vuelidate';
import BootstrapVue from 'bootstrap-vue';
//global registration
import VueFormWizard from 'vue-form-wizard';
import VueFormWizardCss from 'vue-form-wizard/dist/vue-form-wizard.min.css';
import VueGoodTablePlugin from 'vue-good-table';
import CKEditor from 'ckeditor4-vue';
import VueSession from 'vue-session';
import VueIziToast from 'vue-izitoast';
import 'izitoast/dist/css/iziToast.min.css';
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import lodash from 'lodash';
import Multiselect from 'vue-multiselect';
import moment from 'moment';
import InputMask from 'vue-input-mask';
import Datepicker from 'vuejs-datepicker';
//import datetime from 'vuejs-datetimepicker';
import DateTimePicker from 'vue-vanilla-datetime-picker';
import "vue-vanilla-datetime-picker/dist/DateTimePicker.css";
import VuePhoneNumberInput from 'vue-phone-number-input';
import 'vue-phone-number-input/dist/vue-phone-number-input.css';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
Vue.component('vue-phone-number-input', VuePhoneNumberInput);
import VueSidebarMenu from 'vue-sidebar-menu'


// import the styles
import 'vue-good-table/dist/vue-good-table.css'
Vue.use(VueRouter);
Vue.use(Vuelidate);
Vue.use(BootstrapVue);
Vue.use(VueFormWizard);
Vue.use(VueFormWizardCss);
Vue.use(axios);
Vue.use( CKEditor );
Vue.use(VueGoodTablePlugin);
Vue.use(VueSession);
Vue.use(VueIziToast);
Vue.use(Loading);
Vue.use(lodash);
Vue.component('multiselect', Multiselect);
Vue.use(moment);
Vue.component('input-mask', InputMask)
Vue.component("datepicker", Datepicker);
//Vue.component("datetime", datetime);
Vue.component('date-time-picker', DateTimePicker);
Vue.component('v-select', vSelect);
Vue.use(VueSidebarMenu)

///
const VueInputMask = require('vue-inputmask').default;
Vue.use(VueInputMask)

import routes from './routes';
import app from './App.vue';


const router = new VueRouter({
    mode: 'history',
    routes: routes,
    scrollBehavior(to, from, savedPosition) {
        return { x: 0, y: 0 };
    }
});

const main = new Vue({
    el: '#app',
    components: { app,Multiselect,moment,VueInputMask,Datepicker,DateTimePicker,VuePhoneNumberInput},

    render: function(createElement) {
        return createElement(app);
    },

    router
});