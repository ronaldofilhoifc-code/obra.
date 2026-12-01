<?php
session_start();
require_once("../model/Entity.class.php");
$Entity = new Entity();

if ($_SESSION["resetar"]) { // teve um erro
    unset($_SESSION["erroImagem"]);
} else {
    $_SESSION["erroCheck"] = 0;
}

?>

<!DOCTYPE html>
<html lang="pt-Br">

<head>
    <title>Seu perfil obra.</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Inserção do Bootstrap versão 4 -->
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <!-- Fim insercão Bootstrap Versão 4-->
    <!-- Javascript do site-->
    <!-- css do site-->
    <link rel="stylesheet" href="../assets/css/homepage.css" type="text/css">
</head>

<body>

    <input type="hidden" name="deuerro" id="deuErro" value="<?php

                                                if (isset($_SESSION["erroImagem"])) {
                                                    echo $_SESSION["erroImagem"];
                                                    $_SESSION["resetar"] = true;
                                                } else {
                                                    echo "";
                                                    $_SESSION["resetar"] = false;
                                                }


                                                ?>">
    <input type="hidden" name="primeira" id="primeira" value="<?php echo $_SESSION["erroCheck"] ?>">

    <div class="container-fluid color">
        <div class="row knocktotheleft">
            <div class="col-md-1 sidebar-boot">
                <div class="sidebar-holder">
                    <div class="apps-holder">
                        <div class="edit-holder">
                            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling"><img
                                    src="../assets/imagem/sandwich.png" class="sandwich" draggable="false">
                            </button>

                            <div class="botaoedit" id="botaoeditmain"><img src="../assets/imagem/caneta.png"
                                    draggable="false" class="resize">
                            </div>



                        </div>
                        <div class="local-holder">

                            <div class="new-page-holder">
                                <div class="split23">
                                    <div class="button-circle-holder homeA" id="home">
                                        <img src="../assets/imagem/home.png" class="resize-menu" draggable="false">
                                    </div>
                                </div>
                                <div class="split33">
                                    Início
                                </div>
                            </div>
                            <div class="new-page-holder">
                                <div class="split23">
                                    <div class="button-circle-holder perfilA" id="config">
                                        <img src="../assets/imagem/perfil.png" class="resize-menu" draggable="false">
                                    </div>
                                </div>
                                <div class="split33">
                                    Perfil
                                </div>
                            </div>
                            <div class="new-page-holder comely">
                                <div class="split23">
                                    <div class="new-page-holder">
                                        <div class="split23">
                                            <div class="button-circle-holder bola-perfil" id="bolaPerfil2">
                                                <input type="text" name="usuarioMini" id="usuarioMini" value=<?php

                                                                                                                if (isset($_SESSION["usuarioLogado"])) {
                                                                                                                    echo $Entity->formatIniciais($_SESSION["usuarioLogado"]);
                                                                                                                } else if (isset($_COOKIE["usuarioLogado"])) {
                                                                                                                    echo $Entity->formatIniciais($_COOKIE["usuarioLogado"]);
                                                                                                                }


                                                                                                                ?>>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="new-page-holder esconde-esconde" id="sairPratico">

                                <form name="unico" action="../controller/logoff.php">
                                    <button type="submit" class="btn btn-info">Sair?</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-11 main-boot">
                <div class="form-pesquisa">
                    <div class="info-holder">
                        <div class="pesquisa-holder">
                            <div class="itens-holder">
                                <div class="split75">

                                    <div class="super-input-holder perfil-titulo">


                                        <p>seu perfil.</p>

                                    </div>





                                </div>
                                <div class="split25">
                                    <div class="botao-holder">

                                    </div>
                                    <div class="sinos-holder-70">
                                        <div class="icone-sininho">
                                            <a href="homeConfig.php">
                                                <img src="../assets/imagem/config.png"
                                                    class="icone-sininho icone-sininho2" draggable="false">
                                            </a>
                                        </div>
                                        <div class="icone-sininho sino2">
                                            <a href="#">
                                                <img src="../assets/imagem/sino.png"
                                                    class="icone-sininho icone-sininho2" draggable="false">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="obras-holder holder-perfil" id="principal">




                            <div class="mimdepapai informacoes-etiqueta">
                                <div class="split50">

                                    <?php



                                    if (isset($_COOKIE["usuarioLogado"])) {
                                        echo $_COOKIE["usuarioLogado"] . "cookie";
                                    } else if (isset($_SESSION["usuarioLogado"])) {
                                        echo $_SESSION["usuarioLogado"] . "sessão";
                                    }

                                    ?>
                                </div>

                                <div class="split50 hollow">

                                    <div class="fotografia3x4">
                                        <form enctype="multipart/form-data" name="form-pfp" class="form-pfp" method="post" action="../controller/uploadPFP.php" enctype="multipart/form-data">
                                            <div class="camadaLetras">
                                                <?php

                                                if (isset($_SESSION["usuarioLogado"])) {
                                                    echo $Entity->formatIniciais($_SESSION["usuarioLogado"]);
                                                } else if (isset($_COOKIE["usuarioLogado"])) {
                                                    echo $Entity->formatIniciais($_COOKIE["usuarioLogado"]);
                                                }

                                                ?>
                                            </div>
                                            <div class="camadaInput" id="clickAppear">
                                                <input type="file" class="inputPFP" name="inputPFP">
                                            </div>

                                    </div>
                                    <div class="botao-secreto-upload" id="pfpUpload">

                                        <div class="separa50" id="button-holder"><button type="submit">teste</button></div>
                                        <div class="separa50" id="error-holder"></div>

                                        </form>
                                    </div>

                                </div>
                            </div>

                            <div class="linha-etiqueta-postagens">

                            </div>

                            <div class="informacoes-etiqueta" id="imagens">

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    include_once("offcanvasMaldito.php");
    ?>

    <script src="../assets/js/correcaoRedirect.js"></script>
    <script src="../assets/js/pfpConfirm.js"></script>


</body>



</html>