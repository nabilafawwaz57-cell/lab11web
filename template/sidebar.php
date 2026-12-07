<aside>
    <h3>Menu Navigasi</h3>

    <ul>
        <?php if (Auth::check()): ?>

            <li>
                <a href="/dashboard/index">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="/artikel/index">
                    Data Artikel
                </a>
            </li>

            <li>
                <a href="/artikel/tambah">
                    Tambah Artikel
                </a>
            </li>

            <li>
                <a href="/auth/logout">
                    Logout
                </a>
            </li>

        <?php else: ?>

            <li>
                <a href="/auth/register">
                    Register
                </a>
            </li>

            <li>
                <a href="/auth/login">
                    Login
                </a>
            </li>

        <?php endif; ?>
    </ul>

    <hr>
</aside>