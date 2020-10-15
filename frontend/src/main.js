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
    components: { app },

    render: function(createElement) {
        return createElement(app);
    },

    router
});