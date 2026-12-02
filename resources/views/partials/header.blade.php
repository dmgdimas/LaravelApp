<header class="bg-dark text-white p-3">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('blog.index') }}" class="text-white text-decoration-none fs-4 fw-bold">MyBlog</a>
        <nav>
            <ul class="nav">
                <li class="nav-item">
                    <a href="{{ route('blog.index') }}"
                       class="nav-link text-white {{ request()->routeIs('blog.*') ? 'fw-bold border-bottom border-2 border-warning' : '' }}">
                        Блог
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.posts.index') }}"
                       class="nav-link text-white {{ request()->routeIs('admin.posts.*') ? 'fw-bold border-bottom border-2 border-warning' : '' }}">
                        Посты (админ)
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.comments.index') }}"
                       class="nav-link text-white {{ request()->routeIs('admin.comments.*') ? 'fw-bold border-bottom border-2 border-warning' : '' }}">
                        Модерация
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>