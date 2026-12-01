

if (document.getElementById("deuErro").value == "" && document.getElementById("primeira").value == 0) {
    document.getElementById("pfpUpload").style.display = "none";
} else {
    document.getElementById("pfpUpload").style.display = "flex";
}

if (document.getElementById("deuErro") == "" ) {
    document.getElementById("button-holder").style.height = "100%";
    document.getElementById("error-holder").style.height = "0%";
} else {
    document.getElementById("button-holder").style.height = "60%";
    document.getElementById("error-holder").style.height = "30%";
    document.getElementById("error-holder").innerText = document.getElementById("deuErro").value;
}

document.getElementById("clickAppear").addEventListener("click", function(){
    document.getElementById("pfpUpload").style.display = "flex";
});
document.getElementById("inputPFP").addEventListener("change", function(){
    // alert("teste");

    let arquivo = this.files[0];
    let imagemURL = URL.createObjectURL(arquivo);

    console.log(imagemURL);

    document.getElementById("georgeWashington").style.backgroundImage = "url("+imagemURL+")";
});


