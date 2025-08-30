<div class="d-flex flex-column flex-shrink-0 p-3 bg-light vh-100" style="width: 250px;">
      <h4 class="text-center mb-4">Admin Panel</h4>
      <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
          <a href="{{ route('admin.admin') }}"
             class="nav-link {{ request()->routeIs('admin.admin') ? 'active' : '' }}">
             Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('manage-news.index') }}"
             class="nav-link {{ request()->routeIs('manage-news.index') ? 'active' : '' }}">
             Manage Berita
          </a>
        </li>
        <li>
          <a href="{{ route('manage-activity.index') }}"
             class="nav-link {{ request()->routeIs('admin.kegiatan') ? 'active' : '' }}">
             Manage Kegiatan
          </a>
        </li>
        <li>
          <a href="{{ route('manage-contact.index') }}"
             class="nav-link {{ request()->routeIs('admin.reply') ? 'active' : '' }}">
             Manage Reply
          </a>
        </li>
        <li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link btn btn-link" style="nav-link">
                    Logout
                </button>
            </form>
        </li>
      </ul>
    </div>
