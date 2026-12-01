<?php
require_once(__DIR__ . "/../model/Entity.class.php");

$avatarEntity = new Entity();
$avatarUser = isset($_SESSION["usuarioLogado"])
    ? $_SESSION["usuarioLogado"]
    : (isset($_COOKIE["usuarioLogado"]) ? $_COOKIE["usuarioLogado"] : "");
$avatarInitials = $avatarUser !== "" ? $avatarEntity->formatIniciais($avatarUser) : "";
$avatarPhotoPath = "";

if ($avatarUser !== "") {
    $avatarUserInfo = $avatarEntity->getInfoUser("usuario", $avatarUser);
    if (!empty($avatarUserInfo[0]["fotoDePerfil"])) {
        $avatarPhotoPath = $avatarUserInfo[0]["fotoDePerfil"];
    }
}

?>
<div class="new-page-holder comely">
    <div class="split23">
        <div class="button-circle-holder bola-perfil profile-avatar" role="button" tabindex="0"
            title="Mostrar ou ocultar o botão Sair">
            <img class="profile-avatar-image" alt=""
                src="<?php echo htmlspecialchars($avatarPhotoPath, ENT_QUOTES, "UTF-8"); ?>"
                <?php echo $avatarPhotoPath === "" ? "hidden" : ""; ?>>
            <span class="profile-avatar-initials"
                <?php echo $avatarPhotoPath !== "" ? "hidden" : ""; ?>><?php
                echo htmlspecialchars($avatarInitials, ENT_QUOTES, "UTF-8");
            ?></span>
        </div>
    </div>
</div>
