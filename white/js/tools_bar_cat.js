/*
----------------------------------------------------
 Auteur : Philippe MALADJIAN
 Version : 0.2
 Date : 07/01/2006
 License : GPL
 ChangeLog
    - 0.1 : Création du projet
    - 0.2 : correction de la non prise en compte du post des commentaires
 ----------------------------------------------------

 Changelog
 - 0.1 : Création du projet

 ToDo
 - ajouter <font size=""></font>
 - ajouter <a href="testlien.html"
           alt="test alt"
           title="test name">test lien</a>
 - ajouter <img src=""
           title="test title"
           alt="test alt">
 - ajouter <ol>
             <li>num 1
             <li>num 2
           </ol>
 - ajouter <hr>
 ----------------------------------------------------
*/

function up_area() {
    var formulaire = document.commentaire;
    formulaire.content.rows = formulaire.content.rows + 5
}

function down_area() {
    var formulaire = document.commentaire;
    formulaire.content.rows = formulaire.content.rows - 5
}

function paragraph() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<p></p>';
    formulaire.content.focus();
    return;
}

function bold() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<strong></strong>';
    formulaire.content.focus();
    return;
}

function italic() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<i></i>';
    formulaire.content.focus();
    return;
}

function under() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<u></u>';
    formulaire.content.focus();
    return;
}

function barre() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<s></s>';
    formulaire.content.focus();
    return;
}

function head_1() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<h1></h1>';
    formulaire.content.focus();
    return;
}

function head_2() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<h2></h2>';
    formulaire.content.focus();
    return;
}

function head_3() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<h3></h3>';
    formulaire.content.focus();
    return;
}

function head_4() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<h4></h4>';
    formulaire.content.focus();
    return;
}

function head_5() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<h5></h5>';
    formulaire.content.focus();
    return;
}

function head_6() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<h6></h6>';
    formulaire.content.focus();
    return;
}

function blockquote() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<blockquote></blockquote>';
    formulaire.content.focus();
    return;
}

function code() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<code></code>';
    formulaire.content.focus();
    return;
}

function comment() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<cite></cite>';
    formulaire.content.focus();
    return;
}

function paragraph() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<p></p>';
    formulaire.content.focus();
    return;
}

function sub_text() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<sub></sub>';
    formulaire.content.focus();
    return;
}

function sup_text() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<sup></sup>';
    formulaire.content.focus();
    return;
}

function list() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    formulaire.content.value = texte + '<ul>\n<li>Ajouter votre texte ici</li>\n</ul>';
    formulaire.content.focus();
    return;
}

function link() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    var url = '';
    var value_url = '';
    url = prompt("Entrer l'adresse du site :");
    if ((url == null) || (url == '')) {
        alert("Merci d'indiquer une adresse valide.");
        formulaire.content.value = texte;
        formulaire.content.focus();
    } else {
        value_url = prompt("Entrer une description pour l'adresse");
        if ((value_url == null) || (value_url == '')) {
            formulaire.content.value = texte + '<a href="' + url + '" alt="' + url + '" title="' + url + '">' + url + '</a>';
            formulaire.content.focus();
        } else {
            formulaire.content.value = texte + '<a href="' + url + '" alt="' + value_url + '" title="' + value_url + '">' + value_url + '</a>';
            formulaire.content.focus();
        }
    }
    return;
}

function email_link() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    var mail = '';
    mail = prompt("Entrer l'adresse e-mail :");
    if ((mail == null) || (mail == '')) {
        alert("Merci d'indiquer une adresse email valide.");
        formulaire.content.value = texte;
        formulaire.content.focus();
    } else {
        formulaire.content.value = texte + '<a href="mailto:' + mail + '">' + mail + '</a>';
        formulaire.content.focus();
    }
    return;
}

function image_link() {
    var formulaire = document.commentaire;
    var texte = formulaire.content.value;
    var image = '';
    image = prompt("Entrer l'adresse de l'image :");
    if ((image == null) || (image == '')) {
        alert("Merci d'indiquer l'adresse de l'image.");
        formulaire.content.value = texte;
        formulaire.content.focus();
    } else {
        formulaire.content.value = texte + '<img src="' + image + '" alt="' + image + '" title="' + image + '">';
        formulaire.content.focus();
    }
    return;
}

/*
function color() {
    var formulaire = document.commentaire;
    var texte = formulaire.comment.value;
    var color ='';
    color = prompt("Entrer la couleur du texte :");
    if ((color == null) || (color == '')) {
        alert("Merci d'indiquer une couleur :\n - black;\n- white;\n- red;\n- ...");
        formulaire.comment.value = texte;
        formulaire.comment.focus();
    } else {
        formulaire.comment.value = texte + '[color=' + color + '][/color]';
        formulaire.comment.focus();
    }
    return;
}

function size() {
    var formulaire = document.commentaire;
    var texte = formulaire.comment.value;
    var size ='';
    size = prompt("Entrer la taille du texte :");
    if ((size == null) || (size == '')) {
        alert("Merci d'indiquer une valeur pour la taille du texte.");
        formulaire.comment.value = texte;
        formulaire.comment.focus();
    } else {
        formulaire.comment.value = texte + '[size=' + size + '][/size]';
        formulaire.comment.focus();
    }
    return;
}*/