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

                            <div class="form-group col-12">
                                <button class="btn btn-success pl-5 pr-5">Save</button>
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
                    card_no: '5412751234123456'
                }
            }
        },

        validations: {
             form: {
                card_no: {required, minLength: minLength(16)},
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
