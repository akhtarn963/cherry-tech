<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Public Holiday in Hong Kong</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="Title of Holiday" field="holiday_title" :validations.sync="$v.form.holiday_title" class="col-xl-6" placeholder="Title of Holiday"/> 
                            <div class="form-group col-xl-4"></div>
                            <validate-field title="Date" field="holiday_date" :validations.sync="$v.form.holiday_date" class="col-xl-6" placeholder="Holiday date"> 
                                <datepicker 
                                        v-model="form.holiday_date" 
                                        name="holiday_date" 
                                        :format="DatePickerFormat"
                                        :disabledDates="disabledDates"
                                        :inline="true" 
                                        input-class="form-control"
                                        @selected="dateSelected()"
                                        >
                                    </datepicker>
                            </validate-field>
                            <div class="form-group col-12">
                                <button class="btn btn-success pl-5 pr-5">Save</button>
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
                                        <th>Date</th>
                                        <th>Action</th>
                                        </tr>                                        
                                        </thead>
                                    <tbody v-if="holidays.length > 0">
                                    <tr  v-for="pd in holidays" :key="pd.id">
                                        <td>
                                           {{pd.holiday_title}}
                                        </td>
                                        <td> {{pd.holiday_date}}</td>
                                         <td>
                                        <router-link :to="'/admin/settings/edit-holiday/'+pd.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link>
                                        <a href="javascript:;" v-on:click="deleteHoliday(pd.id)" class="badge badge-danger" title="Delete Holiday"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <tr v-if="holidays.length=='0'">
                                        <td colspan="4">
                                            No Public Holiday found.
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
    import moment from 'moment';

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
                 holidays:{},
                  DatePickerFormat: "yyyy-MM-dd",
                   disabledDates: {
                        to: new Date(Date.now() - 8640000),
                        //from: new Date(new Date().setDate(new Date().getDate()+9)),
                       // days: [6, 0],
                    },
                form: {                    
                    holiday_title: '',
                    holiday_date:''
                }
            }
        },

        validations: {
             form: {
                holiday_title: {required},
                holiday_date: {required},
             }
        },
        mounted() {
            this.getHolidays()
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
                                axios.post(API_BASE_URL + '/add/public/holiday', this.form,{headers})
                                .then((res) => {
                                    toast.success(res.data.message);
                                    //this.$router.push('/admin/settings/cards');
                                    this.getHolidays();
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);                                     
                                }).finally((error) => {
                                        //loader.hide();
                                })
                }
            },
            getHolidays() {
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
                return axios.get(API_BASE_URL + '/get/public/holidays',
                {headers}).then((res) => {
                    this.holidays = res.data.response;
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
            },
            deleteHoliday:function(id){
                if(confirm("Do you really want to delete?")){
                   
                    let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                    //console.log(headers);
                    return axios.get(API_BASE_URL + '/delete/holiday/'+id,
                    {headers}).then((res) => {
                        toast.success(res.data.message);
                    }).catch((error) => {
                            //console.log(error.response.data.error['confirm_password']);
                            //toast.error(error.response.data.error['confirm_password']);
                    }).finally((error) => {
                            this.getHolidays();
                        }) 
                }
          },
        }
    }
</script>
