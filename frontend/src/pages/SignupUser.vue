<template>
    <form-page>
        <template #header>
            <h4 class="card-title">Sign up your personal account</h4>
        </template>

        <form @submit.prevent="submit" name="myform" class="signup_validate">
            <validate-field
                title="First Name"
                field="first_name"
                :validations="$v.first_name"
                placeholder="John"
            />

            <validate-field
                title="Last Name"
                field="last_name"
                :validations="$v.last_name"
                placeholder="Doe"
            />

            <validate-field
                title="Phone"
                field="phone"
                :validations="$v.phone"
                placeholder="123456"
            />

            <validate-field
                title="Email"
                field="email"
                :validations="$v.email"
                placeholder="hello@example.com"
            />

            <validate-field
                type="password"
                title="Password"
                field="password"
                :custom-errors="customErrors.password"
                :validations="$v.password"
            />

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-block">Sign up</button>
            </div>
        </form>
        <div class="new-account mt-3">
            <p>Already have an account? <router-link class="text-primary" to="sign-in">Sign in</router-link>
            </p>
        </div>
    </form-page>
</template>

<script>
    import formPage from '@app/components/FormPage.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import validateField from '@app/components/ValidateField.vue';

    export default {
        components: {validateField, formPage},

        data() {
            return {
                first_name: '',
                last_name: '',
                phone: '',
                email: '',
                password: '',
                customErrors: {
                    first_name: {required: 'Please enter your first name'},
                    last_name: {required: 'Please enter your last name'},
                    email: {required: 'Please enter your email'},
                    password: {required: 'Please provide a password'}
                }
            }
        },

        validations: {
            first_name: {required},
            last_name: {required},
            phone: {required},
            email: {required, email},
            password: {required, minLength: minLength(5)},
        },

        methods: {
            submit() {
                this.$v.$touch();

                if (!this.$v.$invalid) {
                    this.$router.push('sign-up-msg');
                }
            }
        }
    }
</script>