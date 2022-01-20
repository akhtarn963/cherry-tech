<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Public Holiday in Hong Kong</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="Title of Holiday" field="holiday_title" :validations.sync="$v.holiday.holiday_title" class="col-xl-6" placeholder="Title of Holiday"/> 
                            <div class="form-group col-xl-4"></div>
                            <validate-field title="Date" field="holiday_date" :validations.sync="$v.holiday.holiday_date" class="col-xl-6" placeholder="Holiday date"> 
                                <datepicker 
                                        v-model="holiday.holiday_date" 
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
                                <button class="btn btn-success pl-5 pr-5">Update Holiday</button>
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
                 holiday: {},
                  DatePickerFormat: "yyyy-MM-dd",
                   disabledDates: {
                        to: new Date(Date.now() - 8640000),
                        //from: new Date(new Date().setDate(new Date().getDate()+9)),
                       // days: [6, 0],
                    }
            }
        },

        validations: {
             holiday: {
                holiday_title: {required},
                holiday_date: {required},
             }
        },
        mounted() {
            this.getHoliday()
        },
        methods: {
             submit() {
                this.$v.$touch();
                if (!this.$v.$invalid) {
                                let headers = {
                                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                                        Accept: 'application/json',
                                    }
                                axios.post(API_BASE_URL + '/update/public/holiday', this.holiday,{headers})
                                .then((res) => {
                                    toast.success(res.data.message);
                                    this.$router.push('/admin/settings/public-holidays');
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);                                     
                                }).finally((error) => {
                                        //loader.hide();
                                })
                }
            },
            getHoliday() {
                let holidayID = this.$route.params.id;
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
                return axios.get(API_BASE_URL + '/edit/holiday/'+holidayID,
                {headers}).then((res) => {
                    this.holiday = res.data.response;
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
            },
        }
    }
</script>
