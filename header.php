<!-- Barre de navigation, choix de la collection-->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1">Mes collections</span>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="collection.php" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-whatever="Timbres">Timbres</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="collection.php" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-whatever="Pièces">Monnaies</a>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled">Disabled</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- fenetre modale de connexion -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true"> >
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        
        <!-- Modal Header -->
        <div class="modal-header">
          <h3 class="modal-title">Connection</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">
          <form action="submit_login.php" method="post">
            <input type="text" class="form-control form-control-sm " name="login" id="login" placeholder="Username" aria-label="Username">
            <input type="password" class="form-control form-control-sm mt-2 " name="mdp" id="mdp" placeholder="Password" aria-label="Password">
            <!-- input utilisé pour la récuperation de la collection -->
            <input class="form-control" type="hidden" name="baseId" id = "baseId" value = ''>
            <button type="submit" class="btn btn-primary closemodal btn-sm mt-2" id="btnConnect" name="valider">Connect</button>
          </form>
        </div>
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
</div>


<script type="text/javascript">
//fenêtre modale de connection à l'une des bases
    const loginModal = document.getElementById('loginModal')
    loginModal.addEventListener('show.bs.modal', event => {
  // Button that triggered the modal
    const button = event.relatedTarget
  // Extract info from data-bs-* attributes
    const recipient = button.getAttribute('data-bs-whatever')
  // Update the modal's content.
  const modalTitle = loginModal.querySelector('.modal-title')
  modalTitle.textContent = `${recipient}`
  // Mise à jour du choix de la collection
  document.getElementById('baseId').value = recipient
  //test
  // const baseId = document.getElementById('baseId')
  // console.log('test' + baseId.value)
})
 //réinitilisation du champs login de la fenêtre modale à sa fermeture
  loginModal.addEventListener('hide.bs.modal', event => {
  document.getElementById('login').value =''
})

</script>
