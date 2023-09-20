<template>
  <div class="sidebar">
    <nav
      class="navbar navbar-expand-lg navbar-light px-0 justify-content-between"
    >
      <router-link to="/" class="navbar-brand"
        ><img src="/images/w_logo.png" alt="" style="width: 28%" />
        <span>CherryPayroll</span></router-link
      >
    </nav>
    <div class="menu">
      <ul>
        <li>
          <router-link
            to="/dashboard/home"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Home"
          >
            <i class="la la-igloo"></i>
            <span>Home</span>
          </router-link>
        </li>
        <li v-if="this.$session.get('ref_model_id') != '1'">
          <router-link
            to="/dashboard/top-up"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="TopUp"
          >
            <i class="la la-exchange-alt"></i>
            <span>TopUp</span>
          </router-link>
        </li>
        <li
          v-if="
            this.$session.get('user_type') == 'individual' ||
            this.$session.get('user_type') == 'staff'
          "
        >
          <router-link
            to="/dashboard/accounts"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Account"
          >
            <i class="la la-user"></i>
            <span>Account</span>
          </router-link>
        </li>
        <li v-if="this.$session.get('user_type') == 'company'">
          <router-link
            to="/dashboard/company-account"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Account"
          >
            <i class="la la-user"></i>
            <span>Account</span>
          </router-link>
        </li>
        <li v-if="this.$session.get('ref_model_id') != '1'">
          <router-link
            to="/dashboard/settings"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Setting"
          >
            <i class="la la-tools"></i>
            <span>Setting</span>
          </router-link>
        </li>
        <li v-else>
          <router-link
            to="/dashboard/user-account-setting"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Setting"
          >
            <i class="la la-tools"></i>
            <span>Setting</span>
          </router-link>
        </li>
        <li v-if="this.$session.get('user_type') == 'company'">
          <router-link
            to="/dashboard/company-reports"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Reports"
          >
            <i class="la la-file"></i>
            <span>Reports</span>
          </router-link>
        </li>
        <li v-else>
          <router-link
            to="/dashboard/reports"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Reports"
          >
            <i class="la la-file"></i>
            <span>Reports</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/dashboard/user-guide"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="User Guide"
          >
            <i class="la la-question-circle"></i>
            <span>User Guide</span>
          </router-link>
        </li>
      </ul>
    </div>
  </div>
</template>
<style scoped>
.menu {
  margin-top: 35px;
}
.navbar {
  border-bottom: 1px solid #423a6f;
  padding: 0.9rem 1rem;
}
.navbar-brand span {
  color: #fff;
  font-weight: 700;
  margin-left: 5px;
  font-size: 17px;
}
</style>