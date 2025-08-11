function frmLogin(e) {
    e.preventDefault();
    const email = document.getElementById("email");
    const senha = document.getElementById("senha");
    if (email.value == "") {
        senha.classList.remove("is-invalid");
        email.classList.add("is-invalid");
        email.focus();
    } else if (senha.value == "") {
        email.classList.remove("is-invalid");
        senha.classList.add("is-invalid");
        senha.focus();
    } else {
        const url = base_url + "Login/validar";
        const frm = document.getElementById("frmLogin");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                const res = JSON.parse(this.responseText);
                if (res.icone == "success") {
                    window.location = base_url + "Configuracao/perfil";
                } else {
                    //Notify
                    $.notify({
                        icon: 'icon-bell',
                        title: 'HME',
                        message: res.msg,
                    },{
                        type: res.icone,
                        placement: {
                            from: "top",
                            align: "right"
                        },
                        time: 1000,
                    });
                }
            }
        }
    }
}