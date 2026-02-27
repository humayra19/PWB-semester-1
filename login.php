<?php 
// ambil kalo eror
$email_eror = $_GET['email_eror'] ?? '';
$pass_eror = $_GET['errpass'] ?? '';

$has_error = !empty($email_eror) || !empty($pass_eror);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk | AJUK</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
    <link href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="./css/login.css" />
    <style>
        
.alert-custom {
    background-color: #fff2f2;
    border: 1px solid #fcc2c3;
    border-left: 5px solid #dc3545;
    color: #a71d2a;
    padding: 9px;
    border-radius: 6px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    animation: slideDown 0.4s ease-out;
}
.alert-custom i { font-size: 1.5rem; }
.alert-custom p { margin: 0; font-weight: 500; font-size: 14px; }
.error-message {
    color: #ff0000; font-size: 0.85rem; margin-top: 5px;
    display: flex; align-items: center; gap: 5px; font-weight: 500;
}
.form-control.is-invalid {
    border-color: #dc3545;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5zM6 8.2af.43.43 0 010 .86.43.43 0 010-.86z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}
.form-control:focus { box-shadow: none; border-color: #000; }
.form-control.is-invalid:focus { box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25); border-color: #dc3545; }

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.lupa-overlay {
    display: none; 
    position: fixed;
    z-index: 1050; 
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.6); 
    backdrop-filter: blur(5px); 
    transition: opacity 0.3s ease;
}

.lupa-content {
    background-color: #fefefe;
    margin: 5% auto; /* Jarak dari atas */
    padding: 0;
    border: 1px solid #888;
    width: 90%;
    max-width: 450px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    position: relative;
    animation: modalSlide 0.4s ease-out;
}

@keyframes modalSlide {
    from { transform: translateY(-50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.lupa-header {
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.lupa-header h5 {
    margin: 0;
    font-weight: 700;
    color: #333;
}

.btn-close-custom {
    cursor: pointer;
    font-size: 1.5rem;
    color: #aaa;
    transition: 0.2s;
}

.btn-close-custom:hover { color: #000; }

.lupa-body { padding: 20px; }

.lupa-info {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 20px;
    line-height: 1.5;
}
    </style>
</head>

<body>

    <main class="daftar d-flex justify-content-center">
        <a class="text-light fw-bold p-3 back" onclick="history.back()"><i class="bi bi-arrow-left-circle"></i></a>
        
        <!--    
        ===========================
        modal kalo lupa password
        ============================
        -->
        <div id="lupa" class="lupa-overlay">
            <div class="lupa-content">
                <div class="lupa-header">
                    <h5>Reset Password</h5>
                    <i class="bi bi-x btn-close-custom" onclick="lupa(event)"></i>
                </div>

                <div class="lupa-body">
                    <p class="lupa-info text-center">
                        Masukkan username dan email yang terdaftar. Kami akan mengirimkan instruksi pemulihan.
                    </p>
                    
                    <form action="config/_reset_password.php" method="POST">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" name="username_reset" placeholder="Masukkan username" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" name="email_reset" placeholder="nama@email.com" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-dark py-2 fw-bold" type="submit">
                                <i class="bi bi-send me-2"></i> Kirim 
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- main kontent -->

        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-md-8 col-sm-12">
                    <div class="d-flex justify-content-center align-center">
                        <img class="" src="./assets/logo.svg" alt="" />
                    </div>

                    <div class="card mt-4 shadow-sm">
                        <div class="card-body mt-3 p-4">
                            <h3 class="mb-2 fw-bold">LOGIN</h3>

                            <form action="./config/_login.php" method="POST">
                                
                            <!-- muncul pop up eror  -->
                                <?php if($has_error): ?>
                                <div class="alert-custom">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                    <div>
                                        <p>Login Gagal</p>
                                        <small style="color:#721c24;">Periksa kembali email dan password Anda.</small>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <label class="form-label fw-semibold">Email (aktif)</label>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       class="form-control <?php echo !empty($email_eror) ? 'is-invalid' : ''; ?>" 
                                       required 
                                       placeholder="contoh@email.com" />
                                
                                <?php if(!empty($email_eror)): ?>
                                    <div class="error-message">
                                        <i class="bi bi-info-circle-fill"></i> 
                                        <span><?php echo $email_eror ?></span>
                                    </div>
                                <?php endif; ?>

                                <label class="form-label mt-3 fw-semibold">Password</label>
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       class="form-control <?php echo !empty($pass_eror) ? 'is-invalid' : ''; ?>" 
                                       required />

                                <?php if(!empty($pass_eror)): ?>
                                    <div class="error-message">
                                        <i class="bi bi-x-circle-fill"></i> 
                                        <span><?php echo $pass_eror ?></span>
                                    </div>
                                <?php endif; ?>


                                <!-- main utama form -->
                                <div class="d-grid mt-5">
                                    <button title="login" class="btn btn-dark loginBtn py-2 fw-bold" type="submit" name="kirim">
                                        Login
                                    </button>
                                </div>

                                <div class="koll container-fluid d-flex justify-content-between fs-8 mt-3 align-items-center">
                                    <p class="mb-0 fs-8 fw-medium">Belum Punya Akun? <a class="fs-8 fw-bold text-dark text-decoration-none" href="daftar.php">Daftar</a>
                                    </p>

                                    <a class="koll text-black fs-8 fw-normal text-decoration-none"  onclick="lupa(event)">Lupa Password?</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </main>
    <footer>
        <p class="fw-bold">AJUK - Copyright © 2025. All rights reserved.</p>
    </footer>
</body>

<script>
    function lupa(event) {
        if(event) event.preventDefault();
        const modalLupa = document.getElementById("lupa");
        
        // Cek apakah sedang tersembunyi atau tidak ada style display-nya
        if (modalLupa.style.display === "flex") {
            modalLupa.style.display = "none";
        } else {
            modalLupa.style.display = "flex"; // INI YANG PENTING: Menampilkan modal
            modalLupa.style.justifyContent = "center";
            modalLupa.style.alignItems = "center"; // Tambahan agar modal benar-benar di tengah
        }
    }

    // Menutup modal jika area di luar box putih diklik
    window.onclick = function(event) {
        const modalLupa = document.getElementById("lupa");
        if (event.target == modalLupa) {
            modalLupa.style.display = "none";
        }
    }
</script>

</html>