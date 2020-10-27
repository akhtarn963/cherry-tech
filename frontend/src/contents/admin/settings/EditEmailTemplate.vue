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
                            <validate-field title="Template Title" field="title" :validations.sync="$v.form.title" class="col-xl-6" placeholder="Template for ..."/> 
                            <validate-field title="Subject" field="subject" :validations.sync="$v.form.subject" class="col-xl-6" placeholder="Subject"/>
                            <div class="form-group col-xl-12">
                            <label class="mr-sm-2">Template</label>
                            <ckeditor tag-name="textarea" v-model="form.template_body" :config="editorConfig"></ckeditor>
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
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';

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
        extends: app,
        components: {validateField,ckeditor: CKEditor.component},

        data() {
            return {     
                 fullPage:false,              
                editorConfig: {
                    // The configuration of the editor.
                },
                form: {}
            }
        },

        validations: {
             form: {
                title: {required, minLength: minLength(4)},
                subject: {required, minLength: minLength(4)},
             }
        },
        mounted() {
            this.EditRecord()
        },
        methods: {
            submit() {
                this.$v.$touch();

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

                return axios.post(API_BASE_URL + '/update/email-template/'+this.form.id,
                        this.form,
                        {headers}
                        ).then((res) => {
                            console.log(res.data.response);
                            toast.success(res.data.response);
                            this.$router.push('/admin/settings/email-templates');
                        }).catch((error) => {
                               // toast.error(error.response.data.error);
                        }).finally((error) => {
                                loader.hide();
                            }) 

                }
            },
            EditRecord(){
                let ID = this.$route.params.id;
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
                return axios.get(API_BASE_URL + '/get/email-template/'+ID,
                {headers}).then((res) => {
                    this.form = res.data.response;
                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                        loader.hide();
                    }) 
            }
        }
    }
</script>
