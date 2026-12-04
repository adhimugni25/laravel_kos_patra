<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Kosan Patra'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('Assets/CSS/auth.css')); ?>">
</head>
<body>
    <?php echo $__env->yieldContent('content'); ?>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/12.14.0/firebase-app.js";
        import { getAuth, signInWithPopup, GoogleAuthProvider } from "https://www.gstatic.com/firebasejs/12.14.0/firebase-auth.js";

        const firebaseConfig = {
            apiKey: "<?php echo e(env('FIREBASE_API_KEY', 'AIzaSyAgEWla5csI6wv24FpQHYINUjXNrRgiho8')); ?>",
            authDomain: "kos-patra.firebaseapp.com",
            projectId: "kos-patra",
            storageBucket: "kos-patra.firebasestorage.app",
            messagingSenderId: "376531561924",
            appId: "1:376531561924:web:eef1b5cfba66d4253d8891"
        };

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const provider = new GoogleAuthProvider();
        const btnGoogle = document.getElementById('btn-google');

        function resetTombol() {
            if(btnGoogle) {
                btnGoogle.disabled = false;
                btnGoogle.innerHTML = `<img src="https://www.svgrepo.com/show/475656/google-color.svg" width="20" alt="Google"> <?php echo $__env->yieldContent('google_btn_text', 'Masuk dengan Google'); ?>`;
            }
        }

        function loadingTombol() {
            if(btnGoogle) {
                btnGoogle.disabled = true;
                btnGoogle.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status"></span> Memproses...`;
            }
        }

        if(btnGoogle) {
            btnGoogle.addEventListener('click', async () => {
                loadingTombol();
                try {
                    const result = await signInWithPopup(auth, provider);
                    const user = result.user;
                    await kirimKeBackend({
                        google_id: user.uid,
                        nama_lengkap: user.displayName,
                        email: user.email,
                        foto_profil: user.photoURL
                    });
                } catch (error) {
                    const pesanDiabaikan = [
                        'auth/popup-closed-by-user',
                        'auth/cancelled-popup-request',
                        'auth/user-cancelled',
                    ];
                    if (pesanDiabaikan.includes(error.code)) {
                        resetTombol();
                    } else {
                        console.error("Firebase error:", error.code, error.message);
                        alert("Terjadi kesalahan: " + error.message);
                        resetTombol();
                    }
                }
            });
        }

        async function kirimKeBackend(userData) {
            try {
                const response = await fetch('<?php echo e(url("/auth/google")); ?>', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify(userData)
                });
                if (!response.ok) throw new Error(`HTTP error: ${response.status}`);

                const data = await response.json();
                if (data.status === 'success') {
                    window.location.replace(data.redirect);
                } else {
                    alert(data.message || 'Login gagal, coba lagi.');
                    resetTombol();
                }
            } catch (error) {
                console.error('Fetch error:', error.message);
                alert('Gagal terhubung ke server. Periksa koneksi internet kamu.');
                resetTombol();
            }
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\Adhi\Documents\backup web\laravel_kos_patra\resources\views/layouts/auth.blade.php ENDPATH**/ ?>