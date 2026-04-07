<ul class="menu">
    <li class="sidebar-title">Menu</li>

    <li
        class="sidebar-item active ">
        <a href="{{ route('index.home') }}" class='sidebar-link'>
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>


    </li>

    <li
        class="sidebar-item  has-sub">
        <a href="#" class='sidebar-link'>
            <i class="bi bi-stack"></i>
            <span>Menu</span>
        </a>

        <ul class="submenu ">

            <li class="submenu-item  ">
                <a href="{{route('index.user')}}" class="submenu-link">Data User</a>

            </li>
            <li class="submenu-item  ">
                <a href="{{route('index.kategori')}}" class="submenu-link">Data Kategori</a>
            </li>
            </li>
            <li class="submenu-item  ">
                <a href="{{route('index.manage.complain')}}" class="submenu-link">Data Complain</a>
            </li>
            <li class="submenu-item  ">
                <a href="{{route('index.respon')}}" class="submenu-link">Data Respon</a>
            </li>
        </ul>
    </li>

    <li class="sidebar-item bold">
        <a href="{{route('logout')}}"
            onclick="event.preventDefault();
                     document.getElementById('logout-form').submit();" class="sidebar-link">
            <i class="bi bi-box-arrow-right"></i>
            <span>Log Out</span>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </a>
    </li>
</ul>