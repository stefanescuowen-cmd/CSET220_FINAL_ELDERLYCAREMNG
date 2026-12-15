<ul class="navigation-list">
    @auth
        @php($level = (int) auth()->user()->role->access_level)
        <li><a class="navigation-link" href="{{ route('dashboard') }}">Dashboard</a></li>
        @if($level >= 10)<li><a class="navigation-link" href="{{ route('rosters.index') }}">Roster</a></li>@endif
        @if($level >= 50)<li><a class="navigation-link" href="{{ route('patients.index') }}">Patients</a></li>@endif
        @if($level >= 60)<li><a class="navigation-link" href="{{ route('appointments.index') }}">Appointments</a></li>@endif
        @if($level >= 50 && auth()->user()->role->name === 'Caregiver')<li><a class="navigation-link" href="{{ route('caregiver.home') }}">Daily care</a></li>@endif
        @if(in_array(auth()->user()->role->name, ['Patient', 'Family Member']))<li><a class="navigation-link" href="{{ route('my-care') }}">My care</a></li>@endif
        @if($level >= 80)<li><a class="navigation-link" href="{{ route('employees.index') }}">Employees</a></li><li><a class="navigation-link" href="{{ route('approvals.index') }}">Approvals</a></li><li><a class="navigation-link" href="{{ route('reports.activities') }}">Reports</a></li>@endif
        @if($level >= 100)
            <li><a class="navigation-link" href="{{ route('billing.index') }}">Billing</a></li>
            <li><a class="navigation-link" href="{{ route('roles.index') }}">Roles</a></li>
        @endif
        <li><form method="post" action="{{ route('logout') }}">@csrf<button class="button button-outline" type="submit">Log out</button></form></li>
    @else
        <li><a class="navigation-link" href="{{ route('login') }}">Log in</a></li><li><a class="navigation-link" href="{{ route('register') }}">Request an account</a></li>
    @endauth
</ul>
