<nav class="navbar">
    <div class="nav-container">

        <a href="{{ route('dashboard') }}" class="brand">
            Training Institute
        </a>

        <div class="nav-links">

            @auth
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            @endauth

            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>

            @auth
                <span style="margin-left:16px;">{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}" style="display:inline; margin-left:8px;">
                    @csrf
                    <button type="submit" class="btn">Logout</button>
                </form>
            @endauth

        </div>
    </div>
</nav>