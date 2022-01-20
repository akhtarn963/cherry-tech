<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-3 col-md-4">
                    <div class="card settings_menu">
                        <div class="card-header">
                            <h4 class="card-title">Settings</h4>
                        </div>
                        <div class="card-body">
                            <ul class="side">
                                <li class="nav-item">
                                    <router-link to="/admin/settings" class="nav-link side">
                                        <i class="la la-users"></i>
                                        <span>Sub-admin Users</span>
                                    </router-link>
                                </li>
                                <li class="nav-item">
                                    <router-link to="/admin/settings/accounts" class="nav-link side">
                                        <i class="la la-user"></i>
                                        <span>User Management</span> 
                                    </router-link>
                                </li>
                                 <li class="nav-item">
                                    <router-link to="/admin/settings/cards" class="nav-link side">
                                        <i class="las la-credit-card"></i>
                                        <span>Cards List</span>                                        
                                    </router-link>
                                </li>
                                <li class="nav-item">
                                    <router-link to="/admin/settings/assign/cards" class="nav-link side">
                                        <i class="las la-credit-card"></i>
                                        <span>Assign Cards</span>
                                    </router-link>
                                </li>
                                 <li class="nav-item">
                                    <router-link to="/admin/settings/time-slot" class="nav-link side">
                                        <i class="la la-cog"></i>
                                        <span>Timeslot Settings</span>
                                    </router-link>
                                </li> 
                                <li class="nav-item">
                                    <router-link to="/admin/settings/email-templates" class="nav-link side">
                                        <i class="la la-envelope"></i>
                                        <span>Email Templates</span>
                                    </router-link>
                                </li>    
                                <li class="nav-item">
                                    <router-link to="/admin/settings/rules" class="nav-link side">
                                       <i class="las la-clipboard-list"></i>
                                        <span>Rules</span>
                                    </router-link>
                                </li>
                                <li class="nav-item">
                                    <router-link to="/admin/settings/currency" class="nav-link side">
                                       <i class="las la-exchange-alt"></i>
                                        <span>Conversion / Exchange Rate</span>
                                    </router-link>
                                </li> 
                                <li class="nav-item">
                                    <router-link to="/admin/settings/public-holidays" class="nav-link side">
                                       <i class="las la-calendar-alt"></i>
                                        <span>Public Holidays in HK</span>
                                    </router-link>
                                </li>                                  
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-md-8">

                    <router-view/>

                </div>
            </div>
        </div>
    </div>
</template>

<style>
.table thead th {
    font-size: 19px;
}
</style>
<style scoped>
.content-body {
    margin-left: 260px !important;
}
</style>