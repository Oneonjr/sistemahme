<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | HME</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="assets/img/HME/logo.png" type="image/x-icon"/>
    <!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script>
	<script>
		WebFont.load({
			google: {"families":["Public Sans:300,400,500,600,700"]},
			custom: {"families":["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['assets/css/fonts.min.css']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>
    <!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/plugins.min.css">
	<link rel="stylesheet" href="assets/css/kaiadmin.min.css">

    <!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">

</head>
    <body >
        <div class="login" style="background-color: #1a2035;">
            <div class="wrapper wrapper-login">
                <div class="container-login">
                     <!-- Logo -->
                    <div style="display: flex;
                        flex-wrap: nowrap;
                        /* align-content: center; */
                        align-items: center;
                        flex-direction: column;">
                        <img src="assets/img/HME/logo.png" alt="Logo" class="logo-img">
                        <h3 class="fw-bold">Bem - Vindo</h3>
                    </div>
                    <form class="login-box-form" id="frmLogin" onsubmit="frmLogin(event);" >
                        
                        <!-- Campo E-mail -->
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Digite seu e-mail" required>
                        </div>
                        
                        <!-- Campo Senha -->
                        <div class="form-group" style="position: relative;">
                            <label for="senha">Senha</label>
                            <input type="password" name="senha" id="senha" class="form-control" placeholder="Digite sua senha" required>
                            <span class="show-password">👁</span>
                        </div>

                        <!-- Botão Entrar -->
                        <div class="form-action">
                            <button type="submit" class="btn btn-login btn-primary">Entrar</button>
                        </div>

                        <!-- Link Criar Conta -->
                        <div class="login-account">
                            <span>Não tem conta?</span>
                            <a href="cadastro.html">Cadastre-se</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!--   Core JS Files   -->
        <script src="assets/js/core/jquery-3.7.1.min.js"></script>
        <script src="assets/js/core/popper.min.js"></script>
        <script src="assets/js/core/bootstrap.min.js"></script>

        <!-- jQuery Scrollbar -->
        <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

        <!-- Chart JS -->
        <script src="assets/js/plugin/chart.js/chart.min.js"></script>

        <!-- jQuery Sparkline -->
        <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

        <!-- Chart Circle -->
        <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

        <!-- Datatables -->
        <script src="assets/js/plugin/datatables/datatables.min.js"></script>

        <!-- Bootstrap Notify -->
        <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

        <!-- jQuery Vector Maps -->
        <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
        <script src="assets/js/plugin/jsvectormap/world.js"></script>

        <!-- Sweet Alert -->
        <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

        <!-- Kaiadmin JS -->
        <script src="assets/js/kaiadmin.min.js"></script>

        <!-- Kaiadmin DEMO methods, don't include it in your project! -->
        <script src="assets/js/setting-demo.js"></script>
        <script src="assets/js/demo.js"></script>
        <script>
            const base_url = '<?php echo base_url; ?>';
        </script>
        <script src="<?php echo base_url; ?>assets/js/login.js"></script>
        <script type="text/javascript">
            // Login Page Flipbox control
            $('.container-login [data-toggle="flip"]').click(function() {
                $('.login-box-form').toggleClass('flipped');
                return false;
            });
        </script>
        <script>
            $('#lineChart').sparkline([102,109,120,99,110,105,115], {
                type: 'line',
                height: '70',
                width: '100%',
                lineWidth: '2',
                lineColor: '#177dff',
                fillColor: 'rgba(23, 125, 255, 0.14)'
            });

            $('#lineChart2').sparkline([99,125,122,105,110,124,115], {
                type: 'line',
                height: '70',
                width: '100%',
                lineWidth: '2',
                lineColor: '#f3545d',
                fillColor: 'rgba(243, 84, 93, .14)'
            });

            $('#lineChart3').sparkline([105,103,123,100,95,105,115], {
                type: 'line',
                height: '70',
                width: '100%',
                lineWidth: '2',
                lineColor: '#ffa534',
                fillColor: 'rgba(255, 165, 52, .14)'
            });
        </script>
</body>
</html>