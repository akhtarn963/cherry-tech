<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card profile_card">
                        <div class="card-body">
                            <div class="media">
                                <img class="mr-3 rounded-circle mr-0 mr-sm-3" src="/frontend/public/images/profile/2.png" width="60"
                                     height="60" alt="">
                                <div class="media-body">
                                    <h4 class="mb-2">Maria Pascle</h4>
                                    <p class="mb-1"> <span><i class="fa fa-phone mr-2 text-primary"></i></span> +1
                                        235 5547</p>
                                    <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span>
                                        hello@example.com
                                    </p>
                                </div>
                            </div>

                            <ul class="card-profile__info"> 
                            <li>
                                    <h5 class="mr-4">Application Status</h5>
                                    <span class="text-muted">
                                    <span class="badge badge-primary">  Submitted </span>
                                    </span>
                                </li>                               
                                <li class="mb-1">
                                    <h5 class="mr-4">Date of birth</h5>
                                    <span>Feb 01, 1988</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Gender</h5>
                                    <span class="">Female</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Country</h5>
                                    <span class="text-muted">Singapore</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Present Address</h5>
                                    <span class="text-muted">House 14, Road 9, Singapore</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Submission Date</h5>
                                    <span class="text-muted">Oct 15, 2020</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Video Meeting Date</h5>
                                    <span class="text-muted">Oct 20, 2020</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Video Meeting Status</h5>
                                    <span class="text-muted">
                                    <span class="badge badge-warning">  Pending </span>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card acc_balance">
                        <div class="card-header">
                            <h4 class="card-title">Identity Proof</h4>
                        </div>
                        <div class="card-body">
                                <img class="mr-3 mr-0 mr-sm-3" src="/frontend/public/images/id.png" alt="" style="width:100%;">
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Address Verification</h4>
                        </div>
                        <div class="card-body">
                            <img class="mr-3 mr-0 mr-sm-3" src="/frontend/public/images/routing.png" alt="" style="width:100%;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="btn-group mb-3">
                            <router-link to="/admin/application/edit/1" class="mt-5"><button class="btn btn-success btn-block">Edit Application</button></router-link>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                    </div>
                    <div class="col-xl-4 col-lg-4">
                     
                    </div>

            </div>
        </div>
    </div>
</template>