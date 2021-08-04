<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">                
                <div class="col-xl-10 col-lg-10 col-md-12">
                    <div class="card profile_card">
                        <div class="card-body">
                            <div class="media">
                                <img class="mr-3 rounded-circle mr-0 mr-sm-3" src="/images/profile/3.png" width="60" height="60" alt="">

                                <div class="media-body">

                                    <h4 class="mb-2">{{data.first_name}} {{data.last_name}}</h4>

                                    <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span>
                                       {{data.email}}
                                    </p>

                                </div>

                            </div>

                            <ul class="card-profile__info"> 

                                <li>
                                    <h5 class="mr-4">Ticket Ref#</h5>
                                    <span class="text-content">{{data.ticket_id}}</span>
                                </li>  

                                <li>
                                    <h5 class="mr-4">Ticket Status :</h5>
                                    <span class="text-content">
                                    <span class="badge badge-success" v-if="data.status=='open'">  Open </span>
                                    <span class="badge badge-warning" v-if="data.status=='inprogress'">  In Progress </span>
                                    <span class="badge badge-info" v-if="data.status=='onhold'">  On Hold </span>
                                    <span class="badge badge-default" v-if="data.status=='close'">  Closed </span>
                                    </span>
                                </li>   

                                <li>
                                    <h5 class="mr-4">Category :</h5>
                                    <span class="text-content">{{data.category}}</span>
                                </li>

                                <li>
                                    <h5 class="mr-4">Comments :</h5>
                                    <span class="text-content">{{data.comments}}</span>
                                </li>

                                <li>
                                    <h5 class="mr-4">Ticket Raised Date :</h5>
                                    <span class="text-content">{{data.raised_date}}</span>
                                </li>

                                <li>
                                    <h5 class="mr-4">Handled By :</h5>
                                    <span class="text-content">{{data.handled_by}}</span>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <form @submit.prevent="submit" name="myform" class="personal_validate"  style="width:100%;">
                        <div class="form-row card-body">

                                <validate-field title="Handled By" field="handled_by" :validations="$v.data.handled_by" class="col-xl-6"/>

                                <validate-field title="Application Status" ref="status" field="status" :validations.sync="$v.data.status" class="col-xl-6">
                                    <select
                                        v-model="$v.data.status.$model"
                                        id="status"
                                        class="form-control"
                                        name="status"
                                    >
                                        <option value="open">Open</option>
                                        <option value="inprogress">In Progress</option>
                                        <option value="onhold">On Hold</option>
                                        <option value="close">Closed</option>
                                    </select>
                                </validate-field>         

                                <div class="btn-group mb-3">
                                    <button class="btn btn-success btn-block">Update Now</button>
                                </div>

                                </div>
                            </form>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                    </div>
                    <div class="col-xl-4 col-lg-4">
                     
                    </div>

            </div>

        </div>
    </div>
</template>

<script>
    import contentBody from '@app/components/admin/ContentBody.vue';
    import 'vue-good-table/dist/vue-good-table.css'
    import { VueGoodTable } from 'vue-good-table';
    import app from '@app/App.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'
    import validateField from '@app/components/ValidateField.vue';
    import {required} from 'vuelidate/lib/validators';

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
        components: {contentBody,VueGoodTable,validateField},

       data(){
            return {
                data: {},      
                docs:{},
            };
        },
        validations: {
            data:{
                handled_by: {required},
                status: {required},
            }
        },
        mounted() {
            this.getRecords()
        },
        methods:{

            getRecords() {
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
                    let ID = this.$route.params.id;
                return axios.get(API_BASE_URL + '/view/ticket/'+ID,{headers})
                .then((res) => {
                    this.data = res.data.response;
                     this.docs = res.data.media;
                    console.log( this.data);
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
            },

            submit() {
                this.$v.$touch();
                if (!this.$v.$invalid) {
                    // if(this.data.status=='open'){
                    //     toast.error("Ticket status not completed.");
                    //     return false;
                    // }
                    let ID = this.$route.params.id;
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
                let API_URL = API_BASE_URL + '/update/ticket/'+ID;
                return axios.post(API_URL, this.data,{headers})
                .then((res) => {
                    toast.success(res.data.message);
                   this.$router.push('/admin/view-support-ticket/'+ID);
                }).catch((error) => {
                    // toast.error(error.response.data.error);
                }).finally((error) => {
                    loader.hide();
                })
                    
                }
            },
        },
    };
</script>

<style scoped>
th.tdwidth{
    width: 15% !important;
    min-width: 15% !important;
}
.card-profile__info h5{
    width:20%;
}
.mb-1{
    color: white;
}
.mr-4{
    font-size: large;
    color: #FFC000;
}
.text-content {
    color: #FFFFFF;
    font-size: medium;
}
.badge-default{
    background-color: darkblue;
}
</style>