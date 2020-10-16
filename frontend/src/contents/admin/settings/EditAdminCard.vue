<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Card</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="Card Number" field="card_no" :validations.sync="$v.form.card_no" type="number" class="col-xl-6" placeholder="16 digitMmaster Card"/> 
                            <validate-field title="CVV Number" field="cvv_no" :validations.sync="$v.form.cvv_no" type="number" class="col-xl-6" placeholder="4 digit number"/> 
                            <validate-field title="Expiry Date" field="expiry_date" :validations.sync="$v.form.expiry_date" type="date" class="col-xl-6" placeholder="Expiry Date"/> 
                            <div class="form-group col-12">
                                <button class="btn btn-success pl-5 pr-5">Update</button>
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

    export default {
        extends: app,
        components: {validateField},

        data() {
            return {                
                form: {                    
                    card_no: '5412751234123456',
                    cvv_no:'1234',
                    expiry_date:'2023-12-30'
                }
            }
        },

        validations: {
             form: {
                card_no: {required, minLength: minLength(16)},
                cvv_no:{required, minLength: minLength(4)},
                expiry_date:{required},
             }
        },

        methods: {
            submit() {
                this.$v.$touch();
                console.log(this.form);
                if (!this.$v.$invalid) {
                    this.$router.push('/admin/settings/card-updated');
                }
            }
        }
    }
</script>
