$(document).ready(function () {
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        iconColor: 'white',
        showConfirmButton: false,
        customClass: {
            popup: 'colored-toast',
        },
        timer: 2000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });
    
    document.getElementById('btn-login').addEventListener('click', function () {
        
        event.preventDefault();
        var email = $("#InputEmail").val();
        var password = $("#InputPassword").val();

        if(!email || !password){
            Toast.fire({
                icon: 'warning',
                title: 'Mohon Isi Semua Data',
            });
            return;
        }

        $.ajax({
            url: '/login-user',
            type: 'POST',
            dataType: 'json',
            data: JSON.stringify({ email: email, password: password }),
            contentType: 'application/json',
            success: function (response) {
                if (response.status === 'success') {
                    Toast.fire({
                        icon: 'success',
                        title: "Berhasil Masuk"
                    }).then(() => {
                        window.location.href = response.redirect;
                    });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: 'Email atau Password Salah!',
                    });
                }
            },
            error: function (xhr, textStatus, errorThrown) {
                if (xhr.status === 0) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Tidak dapat terhubung ke server. Harap coba lagi.'
                    });
                } else if (xhr.status === 404) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Halaman tidak ditemukan.'
                    });
                } else if (xhr.status === 500) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Kesalahan internal server. Harap coba lagi.'
                    });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: 'Terjadi kesalahan. Harap coba lagi.'
                    });
                }
            }
        });
    });
});
