<template>
    <content-body>
        <div class="row">
            <div class="col-xl-5 col-lg-5 col-md-12">
                <div class="card">
                    <div class="card-body">
                    </div>
                </div>
            </div>
        </div>

        <!--For the Help Centre row-->
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 center">
                <h1 class="h1contactus">How can we help you?</h1>
            </div>
        </div>
        
        <form @submit.prevent="submit" method="post" name="myform" class="support_ticket_manage">
            <validate-field title="Choose a category" field="category" :validations="$v.supporttics.category">
                <div class="input-group mb-3">
                    <select
                        v-model="$v.supporttics.category.$model"
                        id="category"
                        class="form-control"
                        name="category"
                    >
                        <option value=""> </option>
                        <option value="signupst">Sign-Up</option>
                        <option value="manageacctst">Manage My Account</option>
                        <option value="cardapplyst">Card Application</option>
                        <option value="feesst">Fees</option>
                        <option value="securityst">Security</option>
                        <option value="transactionsst">Transactions</option>
                        <option value="topupst">Top-Up</option>
                        <option value="othersst">Others</option>
                    </select>
                </div>
            </validate-field>

            <!--<validate-field type="text" title="Message" field="message" :validations="$v.supporttics.message" placeholder=" ">
            </validate-field>-->
            <p class="msgtitle">Message:</p>
            <textarea type="text" title="Message" field="message" :validations="$v.supporttics.message" class="textarea01"></textarea>

            
            <!--<validate-field type="number" title="Enter your amount" field="amount" :validations="$v.supporttics.amount" placeholder="125.00 USD">
            </validate-field>

            <div class="d-flex justify-content-between mb-3">
                <p class="mb-0">Monthly Limit</p>
                <h6 class="mb-0">$49750 remaining</h6>
            </div>-->

            <button type="submit" name="submit" class="btn btn-success btn-block" style="width:10%;">Send</button>
        </form>
    </content-body>
</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required} from 'vuelidate/lib/validators';
    import currencyForm from '@app/components/CurrencyForm.vue';
    import contentBody from '@app/components/dashboard/ContentBody.vue';
    import { API_BASE_URL } from './../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'

    import axios from 'axios';

    const toast = {
        error: (message, title = 'Error') => {
            return iZtoast.error({
                title: title,
                message: message,
                position: 'bottomCenter'
            });
        },
        success: (message, title = 'Success') => {
            return iZtoast.success({
                title: title,
                message: message,
                position: 'bottomCenter'
            });
        }
    };

    export default {
        extends: app,
        components: {validateField, currencyForm, contentBody},

        data() {
            return {
                supporttics: {                    
                    category: '',
                    message: '',
                }
            }
        },

        validations: {
            supporttics: {
                category: {required},
                message: {required},  
            }
        },

        methods: {
            submit() {
                this.$v.$touch();
                console.log(this.supporttics);
                if (!this.$v.$invalid) {
                    //this.$router.go(0);
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                        color: '#342C58',
                    });

                    let formData = {
                        category: this.category,
                        message: this.message,
                    }

                    // let headers = {
                    //     Authorization: 'Bearer '+this.$session.get('authtoken'),
                    //     Accept: 'application/json',
                    // }

                    axios.post(API_BASE_URL + '/createSupportTicket', formData)

                    .then((res) => {
                        if(res.data.status== 1){
                            toast.success('Support Ticket created successfully, Please check you email..');
                        }
                        else{
                            toast.error(res.data.message);
                        }                        
                    })
                    .catch((error) => {
                        console.log(error.response.data.error);
                        if(error.response.data.error['category'])
                            toast.error(error.response.data.error['category']);
                        elseif(error.response.data.error['message'])
                            toast.error(error.response.data.error['message']);
                    }).finally((error) => {
                        loader.hide();
                    })
                }
            }
        }
    }
</script>

<style scoped>

.h1contactus{
    padding-bottom: 30px;
}

.textarea01{
    background: #423a6f;
    border: 1px solid #423a6f;
    border-radius: 15px;
    font-size: 16px;
    font-weight: 500;
    color: #fff;
    width: 100%;
    margin-bottom: 50px;
    padding-bottom: 100px;
}
.msgtitle{
    color: white;
}

</style>