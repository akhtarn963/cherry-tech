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
        
        <form @submit.prevent="submit" method="post">

            <!--Category Drop Down List-->
            <validate-field title="Choose a category" field="category" :validations="$v.form.category">
                <div class="input-group mb-3">
                    <select
                        v-model="$v.form.category.$model"
                        id="category"
                        class="form-control"
                        name="category"
                    >
                        <option value=""> </option>
                        <option value="signup">Sign-Up</option>
                        <option value="manageacct">Manage My Account</option>
                        <option value="cardapply">Card Application</option>
                        <option value="fees">Fees</option>
                        <option value="security">Security</option>
                        <option value="transactions">Transactions</option>
                        <option value="topup">Top-Up</option>
                        <option value="others">Others</option>
                    </select>
                </div>
            </validate-field>

            <!--Comments Section
            <p class="msgtitle">Comments:</p>
            <textarea type="text" title="Comments" field="comments" :validations="$v.form.comments" class="textarea01"></textarea>-->

            <p class="msgtitle">Comments:</p>
            <b-form-textarea class="textarea01" field="comments" id="textarea" v-model="$v.form.comments.$model" rows="3" max-rows="6"></b-form-textarea>

            <!--Submit Button
            <button type="submit" name="submit" class="btn btn-success btn-block" style="width:10%;">Send</button>-->
            <button class="btn btn-success pl-5 pr-5">Send</button>
            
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
        components: {validateField, currencyForm, contentBody},

        data() {
            return {       
                fullPage:false,         
                form: {                    
                    category: '',
                    comments: '',
                }
            }
        },

        validations: {
             form: {
                category: {required},
                comments: {required},
             }
        },

        methods: {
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
                        axios.post(API_BASE_URL + '/add/ticket', this.form,{headers})
                        .then((res) => {
                            toast.success(res.data.response);
                            // this.$router.push('/admin/settings/email-templates');
                        })
                        .catch((error) => {
                            console.log(error.response.data.error);
                            if(error.response.data.error['category'])
                                toast.error(error.response.data.error['category']);
                            elseif(error.response.data.error['comments'])
                                toast.error(error.response.data.error['comments']);
                            // elseif(error.response.data.error['template_body'])
                            //     toast.error(error.response.data.error['template_body']);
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