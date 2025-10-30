<?php
include 'includes/header.inc.php';
?>
<div class="container">
    <h1 class="text-center my-4">Nouvelle publication</h1>
    <div class="row">
        <div class="col-12 col-md-6 offset-md-3">
            <!-- le / add est du routing -->
            <div class="bg-light p-3 card mt-4">
                <form class="my-4" method="POST" action="/add" enctype="multipart/form-data">
                    <input class="form-control my-4" type="text" name="articleTitre" placeholder="Titre de l'article" />
                    <textarea class="form-control" name="articleContenu" placeholder="Contenu du nouvel article"></textarea>
                    <input type="file" name="photo_intro" id="photo_intro" class="d-none"/>
                    <label for="photo_intro" class="btn btn-primary btn-sm my-4">Photo d'intro</label>
                    <div class="thumbnail" >
                        <img src="" class="img-fluid "/>
                        <div id="img-name" ></div>
                    </div>
                    <br>
                    <br>
                    <button class="btn btn-primary" type="submit">Envoyer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.inc.php';
?>

<script>
    $(function (){
       $('#photo_intro').on('change', function(){
            if(this.files && this.files[0]){
                // ici on sait qu'on a un fichier
                // donc on créer un lecteur
                var lecteur = new FileReader();
                // On prepare un évènement sur notre lecteur
                // Pour lui dire de changer l'attribut src de notre image
                lecteur.onload = function(event){
                    $('.thumbnail img').attr('src', event.target.result);
                };
                // Puis enfin , on déclenche notre évènement : 
                lecteur.readAsDataURL(this.files[0]);
                
                var filename = this.files[0].name;
                
                if(filename.length > 10){
                    var extension = filename.split('.').pop();
                    var nomSeul = filename.split('.').slice(0, -1).join('.');
                    var nomAAfficher = nomSeul.substring(0, 10) + "..." + extension;
                }else {
                    var nomAAfficher = filename;                    
                }
                                
                $('#img-name').html(nomAAfficher);
            }
       });
    });
</script>