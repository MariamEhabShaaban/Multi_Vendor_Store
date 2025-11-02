<!-- Sidebar Menu -->
<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        @foreach ($items as $item)
            <li class="nav-item">
                <a class="nav-link {{ $item['active'] == $active ? 'active' : '' }}" href="{{ route($item['route']) }}">
                    <i class="  {{ $item['icon'] }}"></i>

                    <p>
                        {{ $item['title'] }}
                    </p>

                </a>
            </li>
        @endforeach

    </ul>
</nav>
<!-- /.sidebar-menu -->
