<aside class="sidebar">
    <div class="logo"><i class="fas fa-user-shield"></i> لوحة المسؤول</div>
    <ul class="menu">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> الإحصائيات
            </a>
        </li>
        <li>
            <a href="{{ route('admin.students.index') }}"
                class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> إدارة الطلاب
            </a>
        </li>
        <li>
            <a href="{{ route('admin.reports.index') }}"
                class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="fas fa-file-signature"></i> مراجعة التقارير
            </a>
        </li>
        <li>
            <a href="{{ route('admin.subscriptions.index') }}"
                class="{{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}">
                <i class="fas fa-credit-card"></i> الاشتراكات
            </a>
        </li>

         <li >
            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                @csrf
            </form>

            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                style="color: #ef4444;">
                 <i class="fas fa-sign-out-alt"></i>  تسجيل الخروج
            </a>
        </li>

    </ul>
</aside>
