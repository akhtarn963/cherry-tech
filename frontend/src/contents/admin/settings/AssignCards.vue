<template>
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Assign Cards 123</h4>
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
                title="Choose User Type"
                field="user_type"
                :validations.sync="$v.form.user_type"
                class="col-xl-6"
              >
                <select
                  v-model="$v.form.user_type.$model"
                  id="user_type"
                  class="form-control"
                  name="user_type"
                  @change="getusersAndCards"
                >
                  <option value="">Select</option>
                  <option value="individual">Individual</option>
                  <option value="company">Company</option>
                </select>
              </validate-field>
              <validate-field
                title="User /Company"
                field="user_id"
                :validations.sync="$v.form.user_id"
                class="col-xl-6"
              >
                <v-select
                  v-model="$v.form.user_id.$model"
                  label="user_name"
                  :options="users"
                  class="form-control"
                ></v-select>
              </validate-field>
              <div
                class="form-group col-xl-6"
                v-if="form.user_type == 'company'"
              >
                <label class="mr-sm-2">Choose Cards</label>
                <multiselect
                  v-model="form.card_id"
                  :options="options"
                  :multiple="true"
                  :close-on-select="false"
                  :clear-on-select="false"
                  :preserve-search="true"
                  placeholder="Choose cards"
                  label="card_no"
                  track-by="id"
                  :preselect-first="false"
                >
                  <template
                    slot="selection"
                    slot-scope="{ card_id, search, isOpen }"
                  ></template>
                  <template slot="option" slot-scope="props">
                  <span>{{ props.option.card_no }}</span><span v-if="props.option.new=='1'">&nbsp;&nbsp;&nbsp;&nbsp;<i class="las la-trash"></i></span>
                </template>
                  
                </multiselect>
              </div>
              <validate-field
                v-else
                title="Cards"
                field="card_id"
                :validations.sync="$v.form.card_id"
                class="col-xl-6"
              >
                <v-select
                  v-model="$v.form.card_id.$model"
                  label="card_no"
                  :options="options"
                  class="form-control"
                ></v-select>
              </validate-field>

              <div class="form-group col-12">
                <button class="btn btn-success pl-5 pr-5">Assign</button>
              </div>
            </div>
          </form>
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
      users: [],
      cards: {},
      fullPage: false,
      form: {
        user_type: "individual",
        user_id: "",
        card_id: "",
      },
      options: [],
    };
  },

  validations: {
    form: {
      user_type: {},
      user_id: {},
      card_id: {},
    },
  },
  mounted() {
    this.getusersAndCards();
  },
  methods: {
    getusersAndCards() {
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
        .get(
          API_BASE_URL +
            "/get/cards/users/list?user_type=" +
            this.form.user_type,
          { headers }
        )
        .then((res) => {
          this.users = res.data.users;
          this.cards = res.data.cards;
          this.options = res.data.cards;
          //(this.options).push({id: 212, card_no: "5432 8765 9876 1232", new: 1});
        })
        .catch((error) => {})
        .finally((error) => {
          loader.hide();
        });
    },
    submit() {
      this.$v.$touch();
      console.log(this.form);
      if (!this.$v.$invalid) {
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

        axios
          .post(API_BASE_URL + "/assign/card", this.form, { headers })
          .then((res) => {
            toast.success(res.data.response);
            this.form = {
              user_type: "individual",
              user_id: "",
              card_id: "",
            };
            this.getusersAndCards();
          })
          .catch((error) => {
            console.log(error.response.data.error);
            if (error.response.data.error["user_id"])
              toast.error("Please select user /company");
            else if (error.response.data.error["card_id"])
              toast.error("Please choose card");
            else toast.error(error.response.data.error);
          })
          .finally((error) => {
            loader.hide();
          });
      }
    },
  },
};
</script>

<style>
.multiselect__tags {
  border-radius: 15px;
  min-height: 50px;
  border: 1px solid #423a6f;
  padding: 0px 22px;
  font-size: 16px;
  font-weight: 500;
  color: #fff;
  transition: all 0.3s ease-in-out;
  background: #423a6f;
}
.multiselect__tag span {
  display: block;
}
.multiselect__content-wrapper {
  font-size: 16px;
  font-weight: 500;
  color: #fff;
  background: #423a6f;
}
.multiselect__element {
  padding: 5px;
}
.multiselect__option--selected {
  background: #342c58;
  padding: 5px;
}
.vs__open-indicator,
.vs__clear {
  fill: rgb(255 255 255) !important;
}
.vs__selected {
  color: #fff !important;
}
.vs__dropdown-toggle {
  border: none !important;
  padding-top: 11px;
}
</style>
