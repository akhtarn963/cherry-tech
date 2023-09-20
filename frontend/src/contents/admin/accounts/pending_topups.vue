<template>
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Pending Top Ups</h4>
        </div>
        <div class="card-body">
          <form
            @submit.prevent="submit"
            method="post"
            name="myform"
            class="personal_validate"
          >
            <div class="form-row">
              <validate-field
                title="Company"
                field="company_id"
                :validations.sync="$v.form.company_id"
                class="col-xl-6"
              >
                <v-select
                  v-model="$v.form.company_id.$model"
                  label="company_name"
                  :options="users"
                  class="form-control"
                ></v-select>
              </validate-field>
              <validate-field
                title="Amount"
                field="amount"
                :validations.sync="$v.form.amount"
                class="form-group col-6"
                placeholder="Enter Pending Top Up"
              />

              <div class="form-group">
                <button class="btn btn-success pl-5 pr-5">Save</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Listing</h4>
        </div>
        <div class="card-body">
          <div class="transaction-table">
            <div class="table-responsive">
              <table class="table mb-0 table-responsive-sm">
                <thead>
                  <tr>
                    <th>Company</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody v-if="pending_top_ups.length > 0">
                  <tr v-for="pt in pending_top_ups" :key="pt.id">
                    <td>
                      {{ pt.company_name }}
                    </td>
                    <td>
                      {{ pt.amount }}
                    </td>
                    <td>
                      {{ pt.createdAt }}
                    </td>
                    <td>
                      <select
                        name="is_visible"
                        @change="changeStatus(pt.id, $event)"
                      >
                        <option value="0" :select="pt.is_visible == 0">
                          Pending
                        </option>
                        <option value="1" :selected="pt.is_visible == 1">
                          Completed
                        </option>
                      </select>
                    </td>
                  </tr>
                </tbody>
                <tbody v-if="pending_top_ups.length == '0'">
                  <tr>
                    <td colspan="4">No TopUp Found found.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import app from "@app/App.vue";
import validateField from "@app/components/ValidateField.vue";
import { required, email, minLength } from "vuelidate/lib/validators";
import axios from "axios";
import { API_BASE_URL } from "./../../../config";
import "izitoast/dist/css/iziToast.min.css";
import iZtoast from "izitoast";

const toast = {
  error: (message, title = "Error") => {
    return iZtoast.error({
      title: title,
      message: message,
      position: "topRight",
      backgroundColor: "#FF788E",
      messageColor: "#FFF",
    });
  },
  success: (message, title = "Success") => {
    return iZtoast.success({
      title: title,
      message: message,
      position: "topRight",
      backgroundColor: "#63b43e",
      messageColor: "#FFF",
    });
  },
};

export default {
  extends: app,
  components: { validateField },

  data() {
    return {
      fullPage: false,
      pending_top_ups: {},
      form: {
        amount: "",
        company_id: "",
      },
      users: [],
    };
  },

  validations: {
    form: {
      amount: { required },
      company_id: { required },
    },
  },
  mounted() {
    this.getCompanyUsers();
    this.getPendingTopUps();
  },
  methods: {
    getCompanyUsers() {
      /* let loader = this.$loading.show({
        // Optional parameters
        container: this.fullPage ? null : this.$refs.formContainer,
        canCancel: false,
        onCancel: this.onCancel,
        color: "#342C58",
      }); */
      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      //console.log(headers);
      return axios
        .get(API_BASE_URL + "/get/users/dropdownmenu?user_type=company", {
          headers,
        })
        .then((res) => {
          this.users = res.data.response;
        })
        .catch((error) => {})
        .finally((error) => {
          //loader.hide();
        });
    },
    submit() {
      this.$v.$touch();
      console.log(this.form);
      if (!this.$v.$invalid) {
        let headers = {
          Authorization: "Bearer " + this.$session.get("authtoken"),
          Accept: "application/json",
        };
        axios
          .post(API_BASE_URL + "/add/pending/top/up", this.form, { headers })
          .then((res) => {
            toast.success(res.data.message);
            this.form.company_id = "";
            this.form.amount = "";
            this.getPendingTopUps();
          })
          .catch((error) => {
            console.log(error.response.data.error);
          })
          .finally((error) => {
            //loader.hide();
          });
      }
    },
    getPendingTopUps() {
      let loader = this.$loading.show({
        // Optional parameters
        container: this.fullPage ? null : this.$refs.formContainer,
        canCancel: false,
        onCancel: this.onCancel,
        color: "#342C58",
      });
      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      //console.log(headers);
      return axios
        .get(API_BASE_URL + "/get/pending/topups", { headers })
        .then((res) => {
          this.pending_top_ups = res.data.response;
        })
        .catch((error) => {})
        .finally((error) => {
          loader.hide();
        });
    },
    changeStatus(id, event) {
      console.log(event.target.value);
      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      axios
        .post(
          API_BASE_URL + "/update/pending/top/up",
          { id: id, is_visible: event.target.value },
          { headers }
        )
        .then((res) => {
          toast.success(res.data.message);
          this.getPendingTopUps();
        })
        .catch((error) => {
          console.log(error.response.data.error);
        })
        .finally((error) => {
          //loader.hide();
        });
    },
  },
};
</script>
