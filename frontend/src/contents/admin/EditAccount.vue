<template>
    <content-body>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Edit User</h4>
                    </div>
                   <div class="card-body">
                    <form @submit.prevent="submit" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="First Name" field="first_name" :validations.sync="$v.first_name" class="col-xl-6"/> 
                             <validate-field title="Last Name" field="last_name" :validations.sync="$v.last_name" class="col-xl-6"/>
                            <validate-field title="Email" field="email" :validations.sync="$v.email" type="email" class="col-xl-6"/>
                            <validate-field title="Phone" field="phone" :validations.sync="$v.phone" class="col-xl-6"/>
                            <validate-field title="Status" field="status" :validations.sync="$v.status" class="col-xl-6">
                                <select
                                    v-model="$v.status.$model"
                                    id="status"
                                    class="form-control"
                                    name="status"
                                >
                                    <option value="">Select</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>                                    
                                </select>
                            </validate-field>

                            <div class="form-group col-12">
                                <button class="btn btn-success pl-5 pr-5">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
    </content-body>
</template>

<script>
    import contentBody from '@app/components/dashboard/ContentBody.vue';
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';

    export default {
        extends: app,
        components: {contentBody,validateField},

        data() {
            return {
                first_name: 'Maria',
                last_name: 'Pascle',
                email: 'hello@test.com',
                phone: '+92123456789',
                status: '1'
            }
        },

        validations: {
            first_name: {required, minLength: minLength(4)},
            last_name: {required, minLength: minLength(4)},
            email: {required, email},
            phone: {required},
            status: {required},
        },

        methods: {
            submit() {
                this.$v.$touch();

                if (!this.$v.$invalid) {
                    this.$router.push('/admin/account-updated');
                }
            }
        }
    }
</script>