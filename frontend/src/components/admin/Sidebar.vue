<template>
  <div class="sidebar">
    <nav
      class="navbar navbar-expand-lg navbar-light px-0 justify-content-between"
    >
      <router-link to="/admin" class="navbar-brand"
        ><img src="/images/w_logo.png" alt="" />
        <span>CherryPayroll</span></router-link
      >
    </nav>
    <div class="menu">
      <ul>
        <li>
          <router-link
            to="/admin/home"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Home"
          >
            <i class="la la-igloo"></i>
            <span>Home</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/admin/card-applications"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Card Application Management"
          >
            <img src="/images/card.png" alt="" style="width: 12%" />
            <span>Card Application</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/admin/company-verification"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Company Verification Management"
          >
            <img src="/images/verification.png" alt="" style="width: 12%" />
            <span>Company Verification</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/admin/top-up"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Top Up Management"
          >
            <i class="la la-exchange-alt"></i>
            <span>Top Up by Fiat</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/admin/crypto-top-up"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Crypto Top Up Management"
          >
            <i class="la la-exchange-alt"></i>
            <span>Top Up by Crypto</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/admin/accounts"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Account Management"
          >
            <i class="la la-user"></i>
            <span>Account</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/admin/settings"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Setting"
          >
            <i class="la la-tools"></i>
            <span>Setting</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/admin/reports"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Reports"
          >
            <i class="la la-file"></i>
            <span>Reports</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/admin/support-ticket"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Support Tickets"
          >
            <i class="la la-comments"></i>
            <span>Support Tickets</span>
          </router-link>
        </li>
        <li>
          <router-link
            to="/admin/account"
            v-b-tooltip.hover="{ placement: 'right' }"
            title="Create Account"
          >
            <i class="la la-user"></i>
            <span>Create Account</span>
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
.sidebar {
  width: 260px !important;
  overflow: auto;
}
.navbar {
  border-bottom: 1px solid #423a6f;
  padding: 0.65rem 1rem;
}
.navbar-brand span {
  color: #fff;
  font-weight: 700;
  margin-left: 20px;
  font-size: 24px;
}
</style>