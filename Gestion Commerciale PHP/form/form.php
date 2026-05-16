<?php require_once "view/partiesup.php" ?>
<div class="container">
<div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Ajouter Ecole
                            <a href="ecoleliste.php" class="btn btn-danger float-end">Retour</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="ecolecode.php" method="post">
                         <div class="mb-3">
                            <label >NumEcole</label>
                            <input type="text" name="num_ecole" class="form-control">
                         </div>
                         <div class="mb-3">
                            <label >Desing</label>
                            <input type="text" name="desing" class="form-control">
                         </div>
                         <div class="mb-3">
                            <label >Adresse</label>
                            <input type="text" name="adresse" class="form-control">
                         </div>
                         <div class="mb-3">
                            <button type="submit" name="ajoute_ecole" class="button btn btn-success">Ajouter</button>
                           
                         </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
</div>
<?php require_once "view/partieinf.php" ?>