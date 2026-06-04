    <style>
    #sidebar {
        position: fixed !important;
        top: 0;
        left: 0;
        width: 260px;
    }

    #main-content {
        margin-left: 260px !important;
        flex: 1;
        min-height: 100vh;
        width: calc(100% - 260px) !important;
    }
</style>
    <aside id="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo_panjang.png') }}" alt="Logo AFI">
        </div>

        <span class="sidebar-section-label">Main</span>
        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('dompet.index') }}" class="{{ request()->routeIs('dompet.index') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i> Dompet
                </a>
            </li>
            <li>
                <li>
                    <a href="{{ route('transaksi.index') }}"  class="{{ request()->routeIs('transaksi.index') ? 'active' : '' }}">
                    <i class="bi bi-file-text"></i> Transaksi
                </a>
            </li>
            </li>
            <li>
                <li>
                    <a href="{{ route('itemrutin.index') }}" class="{{ request()->routeIs('itemrutin.index') ? 'active' : '' }}">
                        <i class="bi bi-calendar3"></i> Pengeluaran Rutin
                    </a>
                </li>
            </li>
            <li>
                <a href="{{ route('anggaran.index') }}" class="{{ request()->routeIs('anggaran.index') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i> Anggaran
                </a>
            </li>
        </ul>

        <span class="sidebar-section-label">Tools</span>
        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.index') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Laporan
                </a>
            </li>
            <li>
                <a href="{{ route('pengaturan.index') }}" class="{{ request()->routeIs('pengaturan.index') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </li>
            <li>
                <a href="{{ route('bantuan.index') }}" class="{{ request()->routeIs('bantuan.index') ? 'active' : '' }}"> 
                    <i class="bi bi-question-circle"></i> Help & Support
                </a>
            </li>
        </ul>

    </aside>