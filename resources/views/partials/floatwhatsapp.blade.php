@php
    // Fetch admins from the admin table
    $admins = DB::table('admin')->select('username', 'no_hp')->get();
    
    // Fetch menu settings from whatsapp_menu_settings table
    $menuSettings = DB::table('whatsapp_menu_settings')->pluck('value', 'key')->toArray();
    $adminMenuTitle = $menuSettings['admin_menu_title'] ?? 'Hubungi Admin';
    $purposeMenuTitle = $menuSettings['purpose_menu_title'] ?? 'Tujuan Pesan';
    $purposeAdministrasi = $menuSettings['purpose_administrasi'] ?? 'Administrasi';
    $purposePendaftaran = $menuSettings['purpose_pendaftaran'] ?? 'Pendaftaran';
    $purposeLaporan = $menuSettings['purpose_laporan'] ?? 'Laporan';
    $purposeLainnya = $menuSettings['purpose_lainnya'] ?? 'Lainnya';
@endphp

<div class="whatsapp-float-container" data-aos="fade-up" data-aos-delay="200">
    <!-- Main WhatsApp button -->
    <div class="whatsapp-float-btn" id="whatsappMainBtn">
        <i class="fab fa-whatsapp"></i>
        <span class="whatsapp-close-btn" id="whatsappCloseBtn">&times;</span>
    </div>

    <!-- Admin numbers menu -->
    <div class="whatsapp-menu" id="whatsappAdminMenu">
        <div class="whatsapp-menu-header">
            <h6>{{ $adminMenuTitle }}</h6>
        </div>
        <div class="whatsapp-menu-body">
            @foreach ($admins as $admin)
                <div class="whatsapp-admin-option" data-admin="{{ $admin->no_hp }}">
                    <div class="admin-info">
                        <i class="fas fa-user-tie"></i>
                        <span>{{ $admin->username }}</span>
                    </div>
                    <i class="fas fa-chevron-right"></i>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Purpose selection menu -->
    <div class="whatsapp-menu" id="whatsappPurposeMenu">
        <div class="whatsapp-menu-header">
            <h6>{{ $purposeMenuTitle }}</h6>
            <button class="back-btn" id="whatsappBackBtn">
                <i class="fas fa-arrow-left"></i>
            </button>
        </div>
        <div class="whatsapp-menu-body">
            <a href="#" class="whatsapp-purpose-option" data-purpose="administrasi">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>{{ $purposeAdministrasi }}</span>
            </a>
            <a href="#" class="whatsapp-purpose-option" data-purpose="pendaftaran">
                <i class="fas fa-user-plus"></i>
                <span>{{ $purposePendaftaran }}</span>
            </a>
            <a href="#" class="whatsapp-purpose-option" data-purpose="laporan">
                <i class="fas fa-flag"></i>
                <span>{{ $purposeLaporan }}</span>
            </a>
            <a href="#" class="whatsapp-purpose-option" data-purpose="lainnya">
                <i class="fas fa-ellipsis-h"></i>
                <span>{{ $purposeLainnya }}</span>
            </a>
        </div>
    </div>
</div>

<style>
    .whatsapp-float-container {
        position: fixed;
        left: 20px;
        bottom: 20px;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    /* Main button styles */
    .whatsapp-float-btn {
        width: 60px;
        height: 60px;
        background-color: #25D366;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 30px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        position: relative;
        transition: all 0.3s ease;
    }

    .whatsapp-float-btn:hover {
        background-color: #128C7E;
        transform: scale(1.05);
    }

    .whatsapp-close-btn {
        position: absolute;
        top: -8px;
        right: -8px;
        background-color: #ff4444;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: white;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .whatsapp-float-container:hover .whatsapp-close-btn {
        opacity: 1;
        visibility: visible;
    }

    /* Menu styles */
    .whatsapp-menu {
        position: absolute;
        left: 70px;
        bottom: 0;
        width: 250px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        transform: translateX(-20px);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .whatsapp-menu.active {
        transform: translateX(0);
        opacity: 1;
        visibility: visible;
    }

    .whatsapp-menu-header {
        background-color: #075E54;
        color: white;
        padding: 12px 15px;
        position: relative;
    }

    .whatsapp-menu-header h6 {
        margin: 0;
        font-weight: 600;
        text-align: center;
        color: white;
    }

    .back-btn {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: white;
        font-size: 16px;
        cursor: pointer;
        padding: 5px;
    }

    .whatsapp-menu-body {
        padding: 10px 0;
        max-height: 300px;
        overflow-y: auto;
    }

    /* Admin option styles */
    .whatsapp-admin-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 15px;
        cursor: pointer;
        transition: all 0.2s;
        color: #333;
    }

    .whatsapp-admin-option:hover {
        background-color: #f5f5f5;
    }

    .admin-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .whatsapp-admin-option i.fa-user-tie {
        color: #075E54;
        font-size: 18px;
    }

    .whatsapp-admin-option i.fa-chevron-right {
        color: #999;
        font-size: 14px;
    }

    /* Purpose option styles */
    .whatsapp-purpose-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        color: #333;
        text-decoration: none;
        transition: all 0.2s;
    }

    .whatsapp-purpose-option:hover {
        background-color: #f5f5f5;
        color: #333;
    }

    .whatsapp-purpose-option i {
        color: #075E54;
        font-size: 18px;
        width: 24px;
        text-align: center;
    }

    /* Dark theme for menus */
    .whatsapp-menu.dark-theme {
        background-color: #075E54;
        border: 1px solid #054d43;
    }

    .whatsapp-menu.dark-theme .whatsapp-menu-header {
        background-color: #054d43;
    }

    .whatsapp-menu.dark-theme .whatsapp-menu-body {
        background-color: #075E54;
    }

    .whatsapp-menu.dark-theme .whatsapp-admin-option,
    .whatsapp-menu.dark-theme .whatsapp-purpose-option {
        color: white;
    }

    .whatsapp-menu.dark-theme .whatsapp-admin-option:hover,
    .whatsapp-menu.dark-theme .whatsapp-purpose-option:hover {
        background-color: #054d43;
    }

    .whatsapp-menu.dark-theme .whatsapp-admin-option i,
    .whatsapp-menu.dark-theme .whatsapp-purpose-option i {
        color: white;
    }

    .whatsapp-menu.dark-theme .whatsapp-admin-option i.fa-chevron-right {
        color: rgba(255, 255, 255, 0.7);
    }

    /* Hidden state */
    .whatsapp-float-container.hidden {
        transform: translateX(-80px);
    }

    .whatsapp-float-container.hidden .whatsapp-float-btn {
        opacity: 0.7;
        transform: scale(0.9);
    }

    /* Responsive adjustments */
    @media (max-width: 576px) {
        .whatsapp-float-container {
            left: 10px;
            bottom: 10px;
        }

        .whatsapp-float-btn {
            width: 50px;
            height: 50px;
            font-size: 26px;
        }

        .whatsapp-menu {
            width: 220px;
            left: 60px;
        }
    }

    /* Animation for toast */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Toast notification */
    .whatsapp-toast {
        position: fixed;
        bottom: 80px;
        left: 20px;
        background-color: #333;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        z-index: 1100;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: fadeIn 0.3s ease-out;
        max-width: 80%;
    }

    .whatsapp-toast i {
        font-size: 18px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.querySelector('.whatsapp-float-container');
        const mainBtn = document.getElementById('whatsappMainBtn');
        const closeBtn = document.getElementById('whatsappCloseBtn');
        const adminMenu = document.getElementById('whatsappAdminMenu');
        const purposeMenu = document.getElementById('whatsappPurposeMenu');
        const backBtn = document.getElementById('whatsappBackBtn');
        const adminOptions = document.querySelectorAll('.whatsapp-admin-option');
        const purposeOptions = document.querySelectorAll('.whatsapp-purpose-option');
        
        let selectedAdmin = null;
        let darkThemeEnabled = false;

        // Check user preference for dark theme
        function checkDarkThemePreference() {
            return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        }

        // Apply theme based on preference
        function applyTheme() {
            darkThemeEnabled = checkDarkThemePreference();
            if (darkThemeEnabled) {
                adminMenu.classList.add('dark-theme');
                purposeMenu.classList.add('dark-theme');
            } else {
                adminMenu.classList.remove('dark-theme');
                purposeMenu.classList.remove('dark-theme');
            }
        }

        // Initialize theme
        applyTheme();

        // Listen for theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', applyTheme);

        // Show toast notification
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'whatsapp-toast';
            toast.innerHTML = `<i class="fas fa-info-circle"></i><span>${message}</span>`;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(20px)';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Toggle menu visibility
        mainBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            if (container.classList.contains('hidden')) {
                container.classList.remove('hidden');
                localStorage.setItem('whatsappFloatHidden', 'false');
            } else {
                adminMenu.classList.toggle('active');
                purposeMenu.classList.remove('active');
            }
        });

        // Close button hides the entire widget
        closeBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            container.classList.add('hidden');
            adminMenu.classList.remove('active');
            purposeMenu.classList.remove('active');
            localStorage.setItem('whatsappFloatHidden', 'true');
        });

        // Admin option click handler
        adminOptions.forEach(option => {
            option.addEventListener('click', function() {
                selectedAdmin = this.getAttribute('data-admin');
                adminMenu.classList.remove('active');
                purposeMenu.classList.add('active');
            });
        });

        // Back button handler
        backBtn.addEventListener('click', function() {
            purposeMenu.classList.remove('active');
            adminMenu.classList.add('active');
        });

        // Purpose option click handler
        purposeOptions.forEach(option => {
            option.addEventListener('click', function(e) {
                e.preventDefault();
                const purpose = this.getAttribute('data-purpose');
                let message = 'Halo, saya ingin bertanya tentang ';
                
                switch(purpose) {
                    case 'administrasi':
                        message += '{{ $purposeAdministrasi }}';
                        break;
                    case 'pendaftaran':
                        message += '{{ $purposePendaftaran }}';
                        break;
                    case 'laporan':
                        message += '{{ $purposeLaporan }}';
                        break;
                    case 'lainnya':
                        message += '{{ $purposeLainnya }}';
                        showToast('Maaf, saat ini belum ada informasi untuk kategori ini.');
                        return;
                }

                if (selectedAdmin) {
                    const whatsappUrl = `https://wa.me/${selectedAdmin}?text=${encodeURIComponent(message)}`;
                    window.open(whatsappUrl, '_blank');
                }

                // Close menus after selection
                adminMenu.classList.remove('active');
                purposeMenu.classList.remove('active');
            });
        });

        // Close menus when clicking outside
        document.addEventListener('click', function() {
            adminMenu.classList.remove('active');
            purposeMenu.classList.remove('active');
        });

        // Prevent menu close when clicking inside
        adminMenu.addEventListener('click', e => e.stopPropagation());
        purposeMenu.addEventListener('click', e => e.stopPropagation());

        // Check localStorage for hidden state
        if (localStorage.getItem('whatsappFloatHidden') === 'true') {
            container.classList.add('hidden');
        }

        // Initialize AOS
        if (typeof AOS !== 'undefined') {
            AOS.init();
        }
    });
</script>