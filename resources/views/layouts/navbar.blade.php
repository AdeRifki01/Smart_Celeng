<div class="topbar d-flex justify-content-between align-items-center bg-white shadow-sm rounded-4 p-3 mb-4 border border-light" style="background: linear-gradient(135deg, #ffffff 0%, #f0f8ff 100%);">
    <div class="d-flex align-items-center gap-3">
        <!-- Hamburger -->
        <button class="btn btn-warning rounded-circle shadow-sm d-flex align-items-center justify-content-center p-0" id="menu-toggle" style="width: 45px; height: 45px;">
            <i class="bi bi-list text-white fs-3"></i>
        </button>

        <div class="d-flex align-items-center gap-3">
            <!-- <div class="profile-icon bg-info-subtle text-info rounded-circle d-none d-md-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px; font-size: 28px;">
                🚀
            </div> -->
            <div>
                <h4 class="fw-bold mb-1 text-primary" style="font-family: 'Nunito', sans-serif;">
                    Halo Pahlawan Cilik & Ayah/Bunda! 🌟
                </h4>
                <small class="text-secondary fw-semibold">
                    Ayo semangat menabung hari ini untuk meraih mimpimu! 
                </small>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="position-relative notification-btn bg-warning-subtle text-warning rounded-circle d-flex justify-content-center align-items-center shadow-sm hover-scale" style="width: 45px; height: 45px; cursor: pointer; transition: transform 0.2s ease;">
            <i class="bi bi-bell-fill fs-5"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light shadow-sm">
                3
                <span class="visually-hidden">notifikasi belum dibaca</span>
            </span>
        </div>
        
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false" style="transition: transform 0.2s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <img src="https://ui-avatars.com/api/?name=Ade&background=random&color=fff&rounded=true" alt="User" width="45" height="45" class="rounded-circle shadow-sm border border-2 border-primary">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2" aria-labelledby="dropdownUser">
                <li><a class="dropdown-item fw-semibold text-secondary py-2" href="#"><i class="bi bi-person-circle me-2 text-primary"></i> Profil Anak</a></li>
                <li><a class="dropdown-item fw-semibold text-secondary py-2" href="#"><i class="bi bi-gear-fill me-2 text-warning"></i> Pengaturan Orang Tua</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item fw-bold text-danger py-2" href="#"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
            </ul>
        </div>
    </div>
</div>

<style>
    .hover-scale:hover {
        transform: scale(1.1);
    }
</style>