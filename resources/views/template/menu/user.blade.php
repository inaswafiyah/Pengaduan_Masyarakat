<ul class="menu">
    <li class="sidebar-title">Menu</li>

    <li
        class="sidebar-item active ">
        <a href="index.html" class='sidebar-link'>
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>


    </li>

    <li
        class="sidebar-item">
        <a href="{{ route('complain.index')}}" class='sidebar-link'>
            <i class="bi bi-book-fill"></i>
            <span>Laporan</span>
        </a>
    </li>
    <li
        class="sidebar-item">
        <a href="{{ route('profile.user.home')}}" class='sidebar-link'>
            <i class="bi bi-people-fill"></i>
            <span>Profile</span>
        </a>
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