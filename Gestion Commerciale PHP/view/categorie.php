<?php require_once "view/partiesup.php" ?>
<!-- Ajouter nouveau categorie-->
<div class="modal" id="editfandeaniModal">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Mofification Employer</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				
				<div class="modal-body">
					
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
					<button type="submit" name="submit" class="btn btn-primary" form="form-edit-fandeani">Enregistre</button>
				</div>
			</div>
		</div>
	</div>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h3 class="d-inline">Inforamtion Categorie</h3>
                    <button type="button" class="btn btn-primary float-right" data-bs-toggle="modal" data-bs-target="#editfandeaniModal">
                      Nouveau categorie
                     </button>
                </div>
                <div class="card-body">

                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once "view/partieinf.php" ?>