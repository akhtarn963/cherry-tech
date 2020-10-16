<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Time Slot</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="Time From" field="time_from" :validations.sync="$v.form.time_from" type="time" class="col-xl-6" placeholder="Time From"/> 
                            <validate-field title="Time To" field="time_to" :validations.sync="$v.form.time_to" type="time" class="col-xl-6" placeholder="Time To"/> 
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
                    time_from: '09:00',
                    time_to:'10:00',
                }
            }
        },

        validations: {
             form: {
                time_from: {required},
                time_to: {required},
             }
        },

        methods: {
            submit() {
                this.$v.$touch();
                console.log(this.form);
                if (!this.$v.$invalid) {
                    this.$router.push('/admin/settings/time-updated');
                }

            },
        }
    }
</script>
