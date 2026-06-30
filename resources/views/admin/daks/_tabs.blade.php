<ul class="nav nav-pills mb-3 gap-2 flex-wrap">
    <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() == 'admin.daks' ? 'active bg-primary' : 'bg-light text-dark' }}"
            href="{{ route('admin.daks') }}">
            <i class="fas fa-inbox me-1"></i> सक्रिय / Active
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() == 'admin.daks.overdue' ? 'active bg-danger' : 'bg-light text-danger' }}"
            href="{{ route('admin.daks.overdue') }}">
            <i class="fas fa-exclamation-triangle me-1"></i> अति विलंबित / Overdue
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() == 'admin.daks.completed' ? 'active bg-success' : 'bg-light text-success' }}"
            href="{{ route('admin.daks.completed') }}">
            <i class="fas fa-check-circle me-1"></i> पूर्ण / Completed
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() == 'admin.daks.all' ? 'active bg-dark' : 'bg-light text-dark' }}"
            href="{{ route('admin.daks.all') }}">
            <i class="fas fa-list me-1"></i> सभी / All
        </a>
    </li>
</ul>