<div class="sidebar">
    <div class="logo">
        <i class="fas fa-wand-magic-sparkles"></i> AI Filter
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('student.dashboard') }}"
                class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> لوحة التحكم
            </a>
        </li>
        <li>
            <a href="{{ route('student.scan') }}" class="{{ request()->routeIs('student.scan') ? 'active' : '' }}">
                <i class="fas fa-file-upload"></i> فحص جديد
            </a>
        </li>
        <li>
            <a href="{{ route('student.reports') }}"
                class="{{ request()->routeIs('student.reports') ? 'active' : '' }}">
                <i class="fas fa-history"></i> تقاريري السابقة
            </a>
        </li>
        <li>
            <a href="{{ route('student.settings') }}"
                class="{{ request()->routeIs('student.settings') ? 'active' : '' }}">
                <i class="fas fa-user-cog"></i> إعدادات الحساب
            </a>
        </li>

        <li >
            <form id="logout-form" action="{{ route('student.logout') }}" method="POST" style="display: none;">
                @csrf
            </form>

            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                style="color: #ef4444;">
                <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
            </a>
        </li>


    </ul>
</div>
