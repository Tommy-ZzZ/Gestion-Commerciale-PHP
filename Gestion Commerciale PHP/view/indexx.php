<?php require_once "view/partiesup.php" ?>

<div class="container">
<script src="vue.min.js"></script>

<link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.js"></script>

<div id="myApp">
	<div class="container">

		<div class="row">
			<div class="offset-md-3 col-md-6">
				<form method="POST" action="create.php" v-on:submit.prevent="doCreate">
					<div class="form-group">
						<label>Nom</label>
						<input type="text" name="anarana" class="form-control" />
					</div>

					<div class="form-group">
						<label>nombre de jours</label>
						<input type="number" name="fanampini" class="form-control" />
					</div>

					<div class="form-group">
						<label>Taux de journalier</label>
						<input type="number" name="mailaka" class="form-control" />
					</div>

					<input type="submit" value="Ajouter" class="btn btn-success" /><br><br>
				</form>
			</div>
		</div>

		
		<table class=" table table-bordered ">
		   <tr class="text-light text-center bg-primary">
				<th>NumEmp</th>
				<th>Nom</th>
				<th>Nombre de jours</th>
				<th>taux journaliers</th>
				<th>Salaire</th>
				<th>Action</th>
			</tr>

			<tr class="text-center" v-for="(fandeani, index) in fandeanis">
				<td v-text="fandeani.id"></td>
				<td v-text="fandeani.nom"></td>
				<td v-text="fandeani.nombrejours"></td>
				<td v-text="fandeani.tauxjournaliers"></td>
				<td v-text=" fandeani.nombrejours * fandeani.tauxjournaliers"></td>
				<td>
					<button type="button" v-bind:data-id="fandeani.id" v-on:click="showEditfandeaniModal" class="btn btn-primary">Modifier</button>

					<form method="POST" action="delete.php" v-on:submit.prevent="doDelete" style="display: contents;">
						<input type="hidden" name="id" v-bind:value="fandeani.id" />
						<input type="submit" name="submit" class="btn btn-danger" value="Supprimer" />
					</form>
				</td>
			</tr>
		</table>
	

	<!-- Modal -->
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
					<form method="POST" action="update.php" v-on:submit.prevent="doUpdate" id="form-edit-fandeani" v-if="fandeani != null">
						<input type="hidden" name="id" v-bind:value="fandeani.id" />

						<div class="form-group">
							<label>Nom</label>
							<input type="text" name="anarana" v-bind:value="fandeani.nom" class="form-control" />
						</div>

						<div class="form-group">
							<label>Nombre de jours</label>
							<input type="number" name="fanampini" v-bind:value="fandeani.nombrejours" class="form-control" />
						</div>

						<div class="form-group">
							<label>Taux journalier</label>
							<input type="number" name="mailaka" v-bind:value="fandeani.tauxjournaliers" class="form-control" />
						</div>
					</form>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
					<button type="submit" name="submit" class="btn btn-primary" form="form-edit-fandeani">Enregistre</button>
				</div>
			</div>
		</div>
	</div>
</div>


<script>
	// initialize Vue JS
	const myApp = new Vue({
		el: "#myApp",
		data: {
			fandeanis: [],
			fandeani: null
		},
		methods: {
			// delete fandeani
			doDelete: function () {
				const self = this;
				const form = event.target;

				const ajax = new XMLHttpRequest();
				ajax.open("POST", form.getAttribute("action"), true);

				ajax.onreadystatechange = function () {
					if (this.readyState == 4) {
						if (this.status == 200) {
							// console.log(this.responseText);

							// remove from local array
							for (var a = 0; a < self.fandeanis.length; a++) {
								if (self.fandeanis[a].id == form.id.value) {
									self.fandeanis.splice(a, 1);
									break;
								}
							}
						}
					}
				};

				const formData = new FormData(form);
				ajax.send(formData);
			},

			// update the fandeani
			doUpdate: function () {
				const self = this;
				const form = event.target;

				const ajax = new XMLHttpRequest();
				ajax.open("POST", form.getAttribute("action"), true);

				ajax.onreadystatechange = function () {
					if (this.readyState == 4) {
						if (this.status == 200) {
							// console.log(this.responseText);

							const fandeani = JSON.parse(this.responseText);
							// console.log(fandeani);

							// update in local array
							// get index from local array
							var index = -1;
							for (var a = 0; a < self.fandeanis.length; a++) {
								if (self.fandeanis[a].id == fandeani.id) {
									index = a;
									break;
								}
							}

							// create temporary array
							const tempfandeanis = self.fandeanis;

							// update in local temporary array
							tempfandeanis[index] = fandeani;

							// update the local array by removing all old elements and inserting the updated fandeanis
							self.fandeanis = [];
							self.fandeanis = tempfandeanis;
						}
					}
				};

				const formData = new FormData(form);
				ajax.send(formData);

				// hide the modal
				$("#editfandeaniModal").modal("hide");
			},

			showEditfandeaniModal: function () {
				const id = event.target.getAttribute("data-id");
				
				// get fandeani from local array and save in current object
				for (var a = 0; a < this.fandeanis.length; a++) {
					if (this.fandeanis[a].id == id) {
						this.fandeani = this.fandeanis[a];
						break;
					}
				}

				$("#editfandeaniModal").modal("show");
			},

			// get all fandeanis from database
			getData: function () {
				const self = this;

				const ajax = new XMLHttpRequest();
				ajax.open("POST", "read.php", true);

				ajax.onreadystatechange = function () {
					if (this.readyState == 4) {
						if (this.status == 200) {
							// console.log(this.responseText);
							const fandeanis = JSON.parse(this.responseText);
							self.fandeanis = fandeanis;
						}
					}
				};

				const formData = new FormData();
				ajax.send(formData);
			},

			doCreate: function () {
				const self = this;
				const form = event.target;

				const ajax = new XMLHttpRequest();
				ajax.open("POST", form.getAttribute("action"), true);

				ajax.onreadystatechange = function () {
					if (this.readyState == 4) {
						if (this.status == 200) {
							// console.log(this.responseText);

							const fandeani = JSON.parse(this.responseText);

							// prepend in local array
							self.fandeanis.unshift(fandeani);
						}
					}
				};

				const formData = new FormData(form);
				ajax.send(formData);
			}
		},
		// call an AJAX to fetch data when Vue JS is mounted
		mounted: function () {
			this.getData();
		}
	});
</script>

<style>
	table, th, td {
		border: 1px solid black;
		border-collapse: collapse;
	}
	th, td {
		padding: 25px;
	}
</style>
</div>

<?php require_once "view/partieinf.php" ?>
