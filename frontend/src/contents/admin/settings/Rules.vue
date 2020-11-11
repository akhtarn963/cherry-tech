<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Rules</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="Title" field="title" :validations.sync="$v.form.title" class="form-group col-4" placeholder="Rule Title"/>
                            <validate-field title="Field Name" field="name" :validations.sync="$v.form.name" class="form-group col-4" placeholder="Field Name"/> 
                            <validate-field title="Field Value" field="value" :validations.sync="$v.form.value" class="form-group col-4" placeholder="Field Value"/>  
                            <div class="form-group">
                                <button class="btn btn-success pl-5 pr-5">Add</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Listing</h4>
                </div>
                 <div class="card-body">
                        <div class="transaction-table">
                            <div class="table-responsive">
                                <table class="table mb-0 table-responsive-sm">
                                        <thead>
                                        <tr>
                                        <th>Title</th>
                                        <th>Field Name</th>
                                        <th>Field Value</th>
                                        <th>Action</th>
                                        </tr>
                                        
                                        </thead>
                                    <tbody>
                                    <tr v-if="rules.length > 0" v-for="rule in rules">
                                        <td>
                                           {{rule.title}}
                                        </td>
                                        <td>
                                             {{rule.name}}
                                        </td>
                                        <td> {{rule.value}}</td>
                                         <td>
                                        <router-link :to="'/admin/settings/edit-rule/'+rule.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link>
                                        </td>
                                    </tr>
                                    <tr v-if="rules.length=='0'">
                                        <td colspan="4">
                                            No Rule found.
                                        </td>                                        
                                    </tr>  
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </div>
            </div>
        </div>
    </div>
</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast';

    const toast = {
        error: (message, title = 'Error') => {
            return iZtoast.error({
                title: title,
                message: message,
                position: 'topRight',
                backgroundColor: '#FF788E',
                messageColor: '#FFF',
            });
        },
        success: (message, title = 'Success') => {
            return iZtoast.success({
                title: title,
                message: message,
                position: 'topRight',
                backgroundColor: '#63b43e',
                messageColor: '#FFF',
            });
        }
    };

    export default {
        extends: app,
        components: {validateField},

        data() {
            return {                
                 fullPage:false,   
                 rules:{},
                form: {                    
                    title: '',
                    name:'',
                    value:'',
                }
            }
        },

        validations: {
             form: {
                title: {required},
                name: {required},
                value: {required},
             }
        },
        mounted() {
            this.getRules()
        },
        methods: {
             submit() {
                this.$v.$touch();
                console.log(this.form);
                if (!this.$v.$invalid) {
                                let headers = {
                                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                                        Accept: 'application/json',
                                    }
                                axios.post(API_BASE_URL + '/add/rule', this.form,{headers})
                                .then((res) => {
                                    toast.success(res.data.response);
                                    //this.$router.push('/admin/settings/cards');
                                    this.getRules();
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);                                     
                                }).finally((error) => {
                                        //loader.hide();
                                })
                }
            },
            getRules() {
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                         color: '#342C58',
                        });
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                //console.log(headers);
                return axios.get(API_BASE_URL + '/get/rules',
                {headers}).then((res) => {
                    this.rules = res.data.response;
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
            },
        }
    }
</script>
