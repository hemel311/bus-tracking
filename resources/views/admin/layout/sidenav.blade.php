<div class="nk-sidebar">
    <div class="nk-nav-scroll">
        <ul class="metismenu" id="menu">
            <li>
                <a href="javascript:void()" aria-expanded="false">
                    <i class="icon-speedometer menu-icon"></i><span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="mega-menu mega-menu-sm">
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="fa fa-map menu-icon"></i><span class="nav-text">Routes</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{route('addroute')}}">Add Route</a></li>
                    <li><a href="{{route('manageroute')}}">Manage Route</a></li>

                </ul>
            </li>
            <li class="mega-menu mega-menu-sm">
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="fa fa-bus menu-icon"></i><span class="nav-text">Busses</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{route('addbus')}}">Add Busses</a></li>
                    <li><a href="{{route('managebus')}}">Manage Busses</a></li>

                </ul>
            </li>
            <li class="mega-menu mega-menu-sm">
                <a  href="{{route('schedule')}}">
                    <i class="fa fa-clock-o menu-icon"></i><span class="nav-text">Schedule</span>
                </a>
                {{--<ul aria-expanded="false">--}}
                {{--<li><a href="">Bus Schedules</a></li>--}}
                {{--</ul>--}}
            </li>
            <li class="mega-menu mega-menu-sm">
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="fa fa-male menu-icon"></i><span class="nav-text">Drivers</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{route('adddriver')}}">Add Drivers</a></li>
                    <li><a href="{{route('managedriver')}}">Manage Drivers</a></li>

                </ul>
            </li>
            <li class="mega-menu mega-menu-sm">
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="fa fa-building menu-icon"></i><span class="nav-text">Department</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{route('adddepartment')}}">Add Department</a></li>
                    <li><a href="{{route('managedepartment')}}">Manage Department</a></li>
                </ul>

            </li>
            <li class="mega-menu mega-menu-sm">
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="fa fa-graduation-cap menu-icon"></i><span class="nav-text">Batch</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{route('addbatch')}}">Add Batch</a></li>
                    <li><a href="{{route('managebatch')}}">Manage Batch</a></li>
                </ul>

            </li>
            <li class="mega-menu mega-menu-sm">
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="fa fa-user menu-icon"></i><span class="nav-text">Students</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{route('addstudent')}}">Add Students</a></li>
                    <li><a href="{{route('managestudent')}}">Manage Students</a></li>
                </ul>

            </li>
        </ul>
    </div>
</div>