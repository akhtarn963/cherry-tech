<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Email Template</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="Template Title" field="temp_name" :validations.sync="$v.form.temp_name" class="col-xl-6" placeholder="Template for ..."/> 
                            <validate-field title="Subject" field="subject" :validations.sync="$v.form.subject" class="col-xl-6" placeholder="Subject"/>
                            <div class="form-group col-xl-12">
                            <label class="mr-sm-2">Template</label>
                            <ckeditor tag-name="textarea" v-model="form.editorData" :config="editorConfig"></ckeditor>
                            </div>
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
    import CKEditor from 'ckeditor4-vue';

    export default {
        extends: app,
        components: {validateField,ckeditor: CKEditor.component},

        data() {
            return {                
                editorConfig: {
                    // The configuration of the editor.
                },
                form: {                    
                    temp_name: 'Template for User Signup Notification',
                    subject: 'Signed Up for Cherry Technology	',
                    editorData: '<p>You have signed up for Cherry Technology </p>'
                }
            }
        },

        validations: {
             form: {
                temp_name: {required, minLength: minLength(4)},
                subject: {required, minLength: minLength(4)},
             }
        },

        methods: {
            submit() {
                this.$v.$touch();
                console.log(this.form);
                if (!this.$v.$invalid) {
                    this.$router.push('/admin/settings/template-updated');
                }
            }
        }
    }
</script>
