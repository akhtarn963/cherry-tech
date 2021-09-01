<template>
    <content-body>
        <div class="row">
            <div class="col-xl-6 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Top Up For {{cards.card_no}}</h4>
                    </div>
                    <div class="card-body">
                        <table class="table mb-0 table-responsive-sm">
                            <tbody v-if="(cards.top_ups).length > 0" >
                                <tr v-for="top in cards.top_ups" :key="top.id">
                                    <td>
                                        Using - {{top.payment_method}}
                                    </td>
                                    <td class="text-success">{{top.amount}} USD</td>
                                    <td>
                                        <span v-if="top.status== 'submitted'" class="badge badge-info">Submitted</span>
                                        <span v-else-if="top.status== 'inprogress'" class="badge badge-warning">In Progress</span>
                                        <span v-else-if="top.status== 'success'" class="badge badge-success">Success</span>
                                        <span v-else-if="top.status== 'failed'" class="badge badge-danger">Failed</span>
                                    </td>
                                </tr>                            
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <form @submit.prevent="submit" name="myform" class="personal_validate"  style="width:100%;">
                        <div class="form-row">
                                <validate-field title="Card Status" ref="status" field="status" :validations.sync="$v.form.status" class="col-xl-6">
                                    <select
                                        v-model="$v.form.status.$model"
                                        id="status"
                                        class="form-control"
                                        name="status"
                                    >
                                        <option value="">Select</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                        <option value="freezed">Freezed</option>
                                        <option value="blocked">Blocked</option>
                                        </select>
                                </validate-field>
                                <validate-field type="textarea" title="Remarks" ref="remarks" field="remarks" :validations.sync="$v.form.remarks" class="col-xl-6">
                                </validate-field>
                                <div class="btn-group mb-3">
                                <button class="btn btn-success btn-block">Update</button>
                                </div>
                                </div>
                            </form>
                    </div>
                    
            </div>
    </content-body>
</template>

<script>
    import contentBody from '@app/components/dashboard/ContentBody.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required} from 'vuelidate/lib/validators';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';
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
        components: {validateField,contentBody},

        data() {
            return {
            cards:{},
            form:{}
            }
        },

        computed: {
            amount() {
               /* return this.currencyAmount && this.usdAmount ? `${this.currencyAmount} ${this.usdAmount}` : ''; */
            }
        },

        validations: {
        form:{
            status: {},
            remarks: {}
            }
        },
         mounted() {
            this.getTopUp();
        },
        methods: {
            getTopUp() {
                let ID = this.$route.params.id;
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                //console.log(headers);
                return axios.get(API_BASE_URL + '/card/top-up/'+ID,
                {headers}).then((res) => {
                    this.cards = res.data.response;
                    this.form.status = res.data.response.status;
                    this.form.remarks = res.data.response.remarks;
                    console.log(this.form);
                }).catch((error) => {

                }).finally((error) => {
                    }) 
            },
            submit() {
                this.$v.$touch();
                let ID = this.$route.params.id;
                if (!this.$v.$invalid) {
                 let headers = {
                                Authorization: 'Bearer '+this.$session.get('authtoken'),
                                Accept: 'application/json',
                            }                                
                    axios.post(API_BASE_URL + '/status/update/card/'+ID, this.form,{headers})
                    .then((res) => {
                        toast.success(res.data.message);
                        this.$router.push('/admin/accounts');
                    })
                    .catch((error) => {   
                        toast.error(error.response.data.error);                              
                    }).finally((error) => {
                    })
                }
            }
        }
    }
</script>
<style scoped>
.content-body {
    margin-left: 350px !important;
}
</style>