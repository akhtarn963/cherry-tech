<template>
  <content-body>
      <div class="row">
                <div class="col-xl-4 col-lg-4 col-xxl-4">
                    <div class="section_heading_top">
                        <h3>Let us hear from you directly!</h3>
                        <p style="color:beige">You may drop us an email at <span style="color:red;">ops@cherrytech.sg</span></p>
                    </div>
                </div>
            </div>
    <!--For the first row-->
    <div class="row">
      <div class="col-xl-4 col-lg-4 col-xxl-4">
        <div class="card balance-widget">
          <div class="card-body pt-0">
            <div class="balance-widget">
              <div class="round-box round-box-yellow">
                <router-link to="/signup-guide" class="nav-link side">
                  <h3 class="mb-1">Sign-Up</h3>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-4 col-lg-4 col-xxl-4">
        <div class="card balance-widget">
          <div class="card-body pt-0">
            <div class="balance-widget">
              <div class="round-box round-box-orange">
                <router-link to="/manageacct-guide" class="nav-link side">
                  <h3 class="mb-1">Manage My Account</h3>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-4 col-lg-4 col-xxl-4">
        <div class="card balance-widget">
          <div class="card-body pt-0">
            <div class="balance-widget">
              <div class="round-box round-box-green">
                <router-link to="/cardapply-guide" class="nav-link side">
                  <h3 class="mb-1">Card Application</h3>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!--For the second row-->
    <div class="row">
      <div class="col-xl-4 col-lg-4 col-xxl-4">
        <div class="card balance-widget">
          <div class="card-body pt-0">
            <div class="balance-widget">
              <div class="round-box round-box-blue">
                <router-link to="/fees-guide" class="nav-link side">
                  <h3 class="mb-1">Fees</h3>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-4 col-lg-4 col-xxl-4">
        <div class="card balance-widget">
          <div class="card-body pt-0">
            <div class="balance-widget">
              <div class="round-box round-box-grey">
                <router-link to="/security-guide" class="nav-link side">
                  <h3 class="mb-1">Security</h3>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-4 col-lg-4 col-xxl-4">
        <div class="card balance-widget">
          <div class="card-body pt-0">
            <div class="balance-widget">
              <div class="round-box round-box-lightyellow">
                <router-link to="/transactions-guide" class="nav-link side">
                  <h3 class="mb-1">Transactions</h3>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!--For the third row-->
    <div class="row">
      <div class="col-xl-4 col-lg-4 col-xxl-4">
        <div class="card balance-widget">
          <div class="card-body pt-0">
            <div class="balance-widget">
              <div class="round-box round-box-pink">
                <router-link to="/topup-guide" class="nav-link side">
                  <h3 class="mb-1">Top Up</h3>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </content-body>
</template>

<script>
import contentBody from "@app/components/dashboard/ContentBody.vue";
import currencyForm from "@app/components/CurrencyForm.vue";
import app from "@app/App.vue";

export default {
  extends: app,
  components: { currencyForm, contentBody },
};
</script>

<style scoped>
.round-box {
  border-radius: 15px;
  padding: 20px 20px;
  margin-bottom: 15px;
}
.round-box h3 {
  color: black;
  padding-bottom: 5px;
  text-align: center;
}
.round-box h4 {
  color: black;
  padding-bottom: 5px;
}

.round-box-yellow {
  background: #ffc000;
  border: 10px solid #bc8c00;
}
.round-box-orange {
  background: #ed7d31;
  border: 10px solid #ae5a21;
}
.round-box-green {
  background: #70ad47;
  border: 10px solid #507e32;
}
.round-box-blue {
  background: #5b9bd5;
  border: 10px solid #41719c;
}
.round-box-grey {
  background: #a5a5a5;
  border: 10px solid #787878;
}
.round-box-lightyellow {
  background: #fff44f;
  border: 10px solid #b4b000;
}
.round-box-purple {
  background: #ff99ff;
  border: 10px solid #7030a0;
}
.round-box-pink {
  background: #ff9999;
  border: 10px solid #ff6161;
}
.center {
  text-align: center;
  padding-bottom: 30px;
}
.answers {
  color: black;
  line-height: 2;
  font-size: large;
}
.section_heading_top{
    position: relative;
    margin-left: 30px;
    margin-bottom: 50px;
}
.section_heading_top h3 {
    font-size: 30px;
    line-height: 45px;
    margin-bottom: 10px;
    color: #f5f5f5;
    font-weight: 600;
}
</style>