<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color:#1F1C3A; !important; ">
    <!-- Brand Logo -->
    <a href="/dashboard" class="brand-link">
        <img src="{{asset('dist/img/SurveyLancerNewLogo.png')}}" alt="Survey lancer Logo" class="brand-image">
        <div style="margin-bottom: 30px"></div>
        <span class="brand-text font-weight-light"></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        {{--<div class="user-panel mt-3 pb-3 mb-3 align-items-center" style="display: flex">
            <div class="image">
                <img style="height: 30px; width: 30px" src="{{asset(Auth::user()->user_profile_image?Auth::user()->user_profile_image:'assets/images/profile.png')}}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <span class="d-block" style="color: white"><a href="/view-profile">{{ Auth::user()->name }}</a> </span>
                --}}{{--<div class="btn-group">
                    <button type="button" class="btn btn-danger dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" >
                        <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu" style="top: 70px !important;left: 205px !important;position: fixed !important;">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <a class="dropdown-item" href="#">Something else here</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>--}}{{--
            </div>

            </div>--}}



        <!-- SidebarSearch Form -->


        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->
                {{--<li class="nav-item menu-open">
                    <a href="#" class="nav-link active">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="./index.html" class="nav-link active">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dashboard v1</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="./index2.html" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dashboard v2</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="./index3.html" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dashboard v3</p>
                            </a>
                        </li>
                    </ul>
                </li>--}}


                {{--<li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>
                            Charts
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="pages/charts/chartjs.html" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>ChartJS</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="pages/charts/flot.html" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Flot</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="pages/charts/inline.html" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Inline</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="pages/charts/uplot.html" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>uPlot</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="pages/gallery.html" class="nav-link">
                        <i class="nav-icon far fa-image"></i>
                        <p>
                            Gallery
                        </p>
                    </a>
                </li>--}}

               {{-- <li class="nav-item">
                    --}}{{--<a href="/campaign" class="nav-link">--}}{{--
                    <a href="/campaign-create" class="nav-link">
                        <i class="nav-icon fas fa-columns"></i>
                        <p>
                            Campaign
                        </p>
                    </a>
                </li>--}}

                 <li class="nav-item">
                    <a href="/dashboard" class="nav-link {{ (request()->path()=='dashboard')?'active':''}}">
                        <i class="nav-icon fas fa-laptop"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <!-- <li class="nav-item {{ (request()->path()=='campaign' or request()->path()=='campaign-create')?'menu-open':''}}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-map"></i>
                        <p>
                            Campaign
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="/campaign" class="nav-link {{ (request()->path()=='campaign')?'active':''}}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/campaign-create" class="nav-link {{ (request()->path()=='campaign-create')?'active':''}}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Create</p>
                            </a>
                        </li>

                    </ul>
                </li> -->
                <li class="nav-item">
                  
                    <a href="{{route('campaign')}}" class="nav-link {{ (request()->path()=='campaign')?'active':''}}">
                        <i class="nav-icon fas fa-map"></i>
                        <p>
                            Campaign
                        </p>
                    </a>
                </li>
                <!-- <li class="nav-item {{ (request()->path()=='conditional-question' or request()->path()=='question')?'menu-open':''}}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-map"></i>
                        <p>
                            Question
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="/question" class="nav-link {{ (request()->path()=='question')?'active':''}}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Question List</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/conditional-question" class="nav-link {{ (request()->path()=='conditional-question')?'active':''}}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Conditional Question List</p>
                            </a>
                        </li>

                    </ul>
                </li> -->
                {{--<li class="nav-item">
                    --}}{{--<a href="/question-create" class="nav-link">--}}{{--
                    <a href="/question" class="nav-link">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>
                            Question
                        </p>
                    </a>
                </li>--}}
                <li class="nav-item">
                    {{--<a href="/question/campaign/participate/countdown" class="nav-link">--}}
                    <a href="/question-report" class="nav-link {{ (request()->path()=='question/campaign/participate/countdown')?'active':''}}">
                        <i class="nav-icon fas fa-signal"></i>
                        <p>
                            Report
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    {{--<a href="/campaign" class="nav-link">--}}
                    <a href="/template" class="nav-link {{ (request()->path()=='template')?'active':''}}">
                        <i class="nav-icon fas fa-shopping-basket"></i>
                        <p>
                            Template
                        </p>
                    </a>
                </li>
                {{--<li class="nav-item">
                    <a href="/promotion" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Promotion Plan
                        </p>
                    </a>
                </li>--}}
                <!-- promotion plan off by KF 20/01/2025-->
                <!-- <li class="nav-item {{ (request()->path()=='promotion-view' or request()->path()=='promotion')?'menu-open':''}}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Promotion
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="/promotion-view" class="nav-link {{ (request()->path()=='promotion-view')?'active':''}}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>My Plan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/promotion" class="nav-link {{ (request()->path()=='promotion')?'active':''}}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Plan Create</p>
                            </a>
                        </li>

                    </ul>
                </li> -->


            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
