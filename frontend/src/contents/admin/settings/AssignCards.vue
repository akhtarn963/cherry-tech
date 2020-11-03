<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Assign Cards</h4>
                </div>
               
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="User /Company" field="user_id" :validations.sync="$v.form.user_id" class="col-xl-6">
                                <select
                                    v-model="$v.form.user_id.$model"
                                    id="user_id"
                                    class="form-control"
                                    name="user_id"
                                >
                                    <option value="">Select</option>
                                    <option v-for="user in users" :value="user.id">{{user.first_name}} {{user.last_name}}</option>
                                </select>
                            </validate-field>

                           <!-- <validate-field title="Cards" field="card_id" :validations.sync="$v.form.card_id" class="col-xl-6">
                                <select
                                    v-model="$v.form.card_id.$model"
                                    id="card_id"
                                    class="form-control"
                                    name="card_id"
                                >
                                    <option value="">Select</option>
                                    <option v-if="cards.length >0" v-for="card in cards" :value="card.id">{{card.card_no}}</option>
                                </select>
                            </validate-field> -->
                            <div class="form-group col-xl-6">
                            <label class="mr-sm-2">Choose Cards</label> 
                            <multiselect v-model="form.card_id" :options="options" :multiple="true" :close-on-select="false" :clear-on-select="false" :preserve-search="true" placeholder="Choose cards" label="card_no" track-by="id" :preselect-first="false">
                                <template slot="selection" slot-scope="{ card_id, search, isOpen }"></template>
                            </multiselect>
                            </div>
                            
                            <div class="form-group col-12">
                                <button class="btn btn-success pl-5 pr-5">Assign</button>
                            </div>
                        </div>
                    </form>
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
    import iZtoast from 'izitoast'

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
                users:{},
                cards:{},           
                 fullPage:false,   
                form: { },
                 options: []
            }
        },

        validations: {
            form: {     
                user_id:{},
                card_id:{},           
                }
        },
        mounted() {
            this.getusersAndCards()
        },
        methods: {
            getusersAndCards() {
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
                return axios.get(API_BASE_URL + '/get/cards/users/list',
                {headers}).then((res) => {
                    this.users = res.data.users;
                    this.cards = res.data.cards;
                    this.options = res.data.cards;
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
            },
             submit() {
                this.$v.$touch();
                console.log(this.form);
                if (!this.$v.$invalid) {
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
                                
                               axios.post(API_BASE_URL + '/assign/card', this.form,{headers})
                                .then((res) => {
                                    toast.success(res.data.response);
                                    this.form = {};
                                    this.getusersAndCards();
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);
                                    if(error.response.data.error['user_id'])
                                        toast.error('Please select user /company');
                                    else if(error.response.data.error['card_id'])
                                        toast.error('Please chose card');  
                                    else     
                                    toast.error(error.response.data.error);                              
                                }).finally((error) => {
                                 loader.hide();
                                })
                }
            }
        }
    }
</script>

<style>
    .multiselect__tags {
        border-radius: 15px;
    min-height: 50px;
    border: 1px solid #423a6f;
    padding: 0px 22px;
    font-size: 16px;
    font-weight: 500;
    color: #fff;
    transition: all .3s ease-in-out;
    background: #423a6f;
    }
    .multiselect__content-wrapper{
        font-size: 16px;
        font-weight: 500;
        color: #fff;
        background: #423a6f;
    }
</style>
