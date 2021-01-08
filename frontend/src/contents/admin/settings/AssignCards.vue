<template>
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Assign Cards</h4>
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
                  @input="getStaff"
                ></v-select>
              </validate-field>
              <validate-field
                title="Company Staff"
                field="staff_id"
                :validations.sync="$v.form.staff_id"
                class="col-xl-6"
                v-if="form.user_type == 'company' && form.user_id"
              >
                <v-select
                  v-model="$v.form.staff_id.$model"
                  label="staff_name"
                  :options="staffs"
                  class="form-control"
                ></v-select>
              </validate-field>
              <!--<div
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
                  :taggable="true"
                  @tag="addTag"
                >
                  <template
                    slot="selection"
                    slot-scope="{ card_id, search, isOpen }"
                  ></template>
                  <template slot="option" slot-scope="props">
                    <span class="multiselect__tag" v-if="props.length <= 2" v-for="(item, index) in props">
                    {{ item.card_no }}
                   <i aria-hidden="true" tabindex="1" class="multiselect__tag-icon"></i>
                  </span>
                  </template>
                  <template slot="option" slot-scope="props">
                    <span>{{ props.option.card_no }}</span><span v-if="props.option.new=='1'" @click="deleteOption(props)">&nbsp;&nbsp;&nbsp;&nbsp;<i class="las la-trash"></i></span>
                  </template>
                  
                </multiselect>
              </div> -->
              <validate-field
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
        staff_id: "",
      },
      options: [],
      staffs: [],
      last_card_id:'',
    };
  },

  validations: {
    form: {
      user_type: {},
      user_id: {},
      card_id: {},
      staff_id: {},
    },
  },
  mounted() {
    this.getusersAndCards();
  },
  methods: {
      addTag(newTag) {
          const tag = {
            title: newTag,
            // you'll need to add other items specific to your objects        
          };
          this.last_card_id = parseInt(this.last_card_id) + 1;
          console.log(this.last_card_id);
         //(this.options).push({id: this.last_card_id, card_no: newTag, new: 1});          
        },
    deleteOption(data){    
        /*for(var i = 0; i < this.options.length; i++) {
          if(this.options[i].id == data.option.id) {
              this.options.splice(i, 1);             
              break;
          }          
        } */      
        console.log(this.form.card_id); return false;
        //this.updateData(data.option.id)
        
    },
    updateData(id){
    console.log(this.form.card_id);
      //setTimeout(function(){ 
      let app = this.form.card_id;
      console.log(this.form.card_id);
        // var removeIndex = app.map(function(item) { return item.id; }).indexOf(id);
             // console.log(removeIndex);
             console.log(app);
              //this.form.card_id.splice(removeIndex,1);
        //}, 1000);
       
    },
    getusersAndCards() {
      this.cards=[];
      this.options=[];
      this.staffs=[];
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
          this.last_card_id = res.data.last_card_id;
          //(this.options).push({id: 212, card_no: "5432 8765 9876 1232", new: 1});
        })
        .catch((error) => {})
        .finally((error) => {
          loader.hide();
        });
    },
    getStaff() {
      if(this.form.user_type=='company' && this.form.user_id){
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
            "/get/company/staff?company_id=" +
            this.form.user_id.id,
          { headers }
        )
        .then((res) => {
          this.staffs = res.data.response;
        })
        .catch((error) => {})
        .finally((error) => {
          loader.hide();
        });
      }else{
        this.staffs=[];
      }
    },
    submit() {
      this.$v.$touch();    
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
            toast.success(res.data.message);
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
/*.multiselect__tag span {
  display: block;
}*/
.multiselect__tag {
    position: relative;
    display: inline-block;
    padding: 4px 26px 4px 10px;
    border-radius: 5px;
    margin-right: 10px;
    color: #fff;
    line-height: 1;
    background: #342c58;
    margin-bottom: 5px;
    white-space: nowrap;
    overflow: hidden;
    max-width: 100%;
    text-overflow: ellipsis;
}

.multiselect__tag-icon {
    cursor: pointer;
    margin-left: 7px;
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    font-weight: 700;
    font-style: normal;
    width: 22px;
    text-align: center;
    line-height: 22px;
    transition: all .2s ease;
    border-radius: 5px;
}

.multiselect__tag-icon:after {
    content: "\D7";
    color: #7b6fff;
    font-size: 22px;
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
