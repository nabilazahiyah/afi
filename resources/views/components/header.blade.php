
        <div id="top-header">
            
            <div id="header-right">
                <div class="notif-wrapper" style="position:relative;">
                    <button class="header-icon-btn" onclick="toggleNotifPanel()" id="btnNotif">
                        <i class="bi bi-bell"></i>
                        <span class="notif-dot" id="notifDot" style="display:none;"></span>
                    </button>
                    
                    <div id="notifPanel" style="
        display: none;
        position: absolute;
        top: 48px;
        right: 0;
        width: 360px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        z-index: 999;
        overflow: hidden;
    ">
        <div style="padding: 16px 20px; border-bottom: 1px solid #f0f0f0; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <p style="font-weight:700; font-size:16px; margin:0;">Notifikasi</p>
                <p style="font-size:12px; color:#aaa; margin:0;" id="notifCount">Memuat...</p>
            </div>
            <button onclick="toggleNotifPanel()"
                    style="background:none; border:none; font-size:18px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div id="notifList" style="max-height: 400px; overflow-y: auto; padding: 8px 0;">
            <p style="text-align:center; color:#aaa; padding:20px; font-size:14px;">Memuat...</p>
        </div>

        <div style="padding: 12px 20px; border-top: 1px solid #f0f0f0; text-align:center;">
            <button onclick="muatNotifikasi()"
                    style="background:none; border:none; color: var(--primary-main, #4361ee); font-size:14px; font-weight:600; cursor:pointer;">
                Refresh
            </button>
        </div>
    </div>
</div>
                
                <div style="width:1px; height:32px; background:#eee;"></div>
                @php $user = Auth::user(); @endphp
                <a href="pengaturan" style="text-decoration: none">
                <div class="header-profile">
                    <div style="text-align: right;">
                        <div class="header-profile-name">{{ $user->nama_lengkap }}</div>
                        <div class="header-profile-email">{{ $user->email }}</div>
                    </div>

                    @if($user->foto)
                    <img src="{{ asset($user->foto) }}" alt="Profile">
                    @else
                    <img src="{{ asset('images/user-default.jpg') }}" alt="Profile">
                    @endif
                </div>
                </a>
            </div>
        </div>