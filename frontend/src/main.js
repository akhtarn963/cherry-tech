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
    components: { app,Multiselect,moment },

    render: function(createElement) {
        return createElement(app);
    },

    router
});