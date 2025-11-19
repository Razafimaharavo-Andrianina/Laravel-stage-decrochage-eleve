<template>
  <div class="container">
<div class="flex content-auto">
    <!-- ====================== SECTION ÉLÈVE ====================== -->
    <div class="card  shadow-lg mx-2 mb-5" style="width: 600px; border-radius: 20px;">
      <div class="card-header text-white text-center d-flex justify-content-center align-items-center gap-4">
        <i class="fa-solid fa-user-graduate fa-lg"></i>
        <h3 class="mb-0">{{ eleve.id ? "Mon profil" : "Compléter mes informations" }}</h3>
      </div>

      <div class="card-body p-4">
        <form @submit.prevent="saveEleve">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Nom</label>
              <input type="text" v-model="eleve.nom" class="form-control" required />
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Prénom</label>
              <input type="text" v-model="eleve.prenom" class="form-control" required />
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label fw-bold">Établissement d'origine</label>
              <input type="text" v-model="eleve.etablissement" class="form-control" required />
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Classe</label>
              <select v-model="eleve.classe" class="form-select" required>
                <option value="">-- Sélectionne une classe --</option>
                <option value="6ème">6ème</option>
                <option value="5ème">5ème</option>
                <option value="4ème">4ème</option>
                <option value="3ème">3ème</option>
                <option value="2nde">2nde</option>
                <option value="1ère">1ère</option>
                <option value="Terminale Scientifique">Terminale Scientifique</option>
                <option value="Terminale Littéraire">Terminale Littéraire</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Date de naissance</label>
              <input type="date" v-model="eleve.date_naissance" class="form-control" required />
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Adresse</label>
              <input type="text" v-model="eleve.adresse" class="form-control" required />
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label fw-bold">Email</label>
              <input type="email" v-model="eleve.email" class="form-control" required />
            </div>
          </div>
          <div class="text-center mt-4 text-center d-flex justify-content-center align-items-center gap-2">
            <button type="submit" class="btn px-4">
             {{ eleve.id ? "Mettre à jour" : "Enregistrer" }}
            </button>
          </div>
        </form>
      </div>

      <div class="card-footer text-center text-muted small">
        Dernière mise à jour : {{ eleve.updated_at ? formatDate(eleve.updated_at) : "Jamais" }}
      </div>
    </div>

    <!-- ====================== SECTION FAMILLE ====================== -->
    <div class="card shadow-lg mx-2 mb-5" style="width: 600px; border-radius: 20px;">
      <div class="card-header bg-info text-white text-center d-flex justify-content-center align-items-center gap-4">
        <i class="fa-solid fa-people-roof fa-lg"></i>
        <h3 class="mb-0">Informations familiales</h3>
      </div>

      <div class="card-body p-4">
        <div v-if="loadingFamille" class="text-center text-muted">Chargement des données...</div>

        <div v-else>
          <form @submit.prevent="saveFamille">
            <div class="form-group mb-3">
              <label>Situation financière</label>
              <select v-model="famille.situation_financiere" class="form-control" required>
                <option disabled value="">Choisir une situation</option>
                <option value="Aisé">Aisé</option>
                <option value="Classe moyenne">Classe moyenne</option>
                <option value="En difficulté">En difficulté</option>
              </select>
            </div>
            <div class="form-group mb-3">
              <label>Profession des parents</label>
              <!--<input v-model="famille.profession_parents" type="text" class="form-control" placeholder="Ex : Fonctionnaire, commerçant..." />-->
              <select v-model="famille.profession_parents" class="form-select" >
                      <option value="" disabled selected>Choisir une profession</option>
                      <option value="Profession Administratif">Profession Administratif</option>
                      <option value="Profession agricole">Profession Agricole</option>
                      <option value="Profession commerciale">Profession Commerciale</option>
                      <option value="Profession  médicale">Profession  Médicale</option>
                      <option value="Autre">Autre</option>
              </select>
            </div>
            <div class="form-group mb-3">
              <label>Nombre d’enfants dans la famille</label>
              <input v-model="famille.nombre_enfants" type="number" min="0" class="form-control" />
            </div>

            <div class=" text-center mt-4 text-center d-flex justify-content-center align-items-center gap-2">
              <button type="submit" class="btn btn-success px-4" style="margin-top: 200px;">Mettre à jour</button>
            </div>
          </form>
        </div>
      </div>
                  <div class="card-footer text-muted text-center">
             Dernière mise à jour : {{ famille.updated_at ? formatDate(famille.updated_at) : "Jamais" }}
            </div>
    </div>
</div>
<div class="flex content-auto">
    <!-- ====================== SECTION TRAJET ====================== -->
    <div class="card shadow-lg mx-2 mb-5" style="width: 600px; border-radius: 20px;">
      <div class="card-header bg-warning text-white text-center d-flex justify-content-center align-items-center gap-4">
        <i class="fa-solid fa-route fa-lg"></i>
        <h3 class="mb-0">Mon trajet</h3>
      </div>

      <div class="card-body p-4">
        <form @submit.prevent="saveTrajet">
          <div class="form-group mb-3">
            <label>Durée du trajet (en minutes)</label>
            <input type="number" class="form-control" v-model="trajet.duree_minutes" placeholder="Ex: 30" required />
          </div>
          <div class="form-group mb-3">
            <label>Moyen de transport</label>
            <select v-model="trajet.moyen_transport" class="form-control" required>
              <option disabled value="">Choisir un moyen</option>
              <option value="À pied">À pied</option>
              <option value="Vélo">Vélo</option>
              <option value="Bus">Bus</option>
              <option value="Voiture">Voiture</option>
              <option value="Autre">Autre</option>
            </select>
          </div>
          <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary" style="margin-top: 70px;">{{ trajet.id ? 'Mettre à jour' : 'Enregistrer' }}</button>
          </div>
        </form>
      </div>
      <div class="card-footer text-muted text-center">
             Dernière mise à jour : {{ trajet.updated_at ? formatDate(trajet.updated_at) : "Jamais" }}
            </div>
    </div>
    <!-- ====================== SECTION SANTÉ ====================== -->
<div class="card shadow-lg mx-2 mb-5" style="width: 600px; border-radius: 20px;">
  <div class="card-header bg-success text-white text-center d-flex justify-content-center align-items-center gap-4">
    <i class="fa-solid fa-heartbeat fa-lg"></i>
    <h3 class="mb-0">Informations de santé</h3>
  </div>

  <div class="card-body p-4">
    <form @submit.prevent="saveSante">
      <div class="mb-3">
        <label class="form-label">État de santé</label>
        <select v-model="sante.condition" class="form-select" required>
          <option disabled value="">Choisir un état</option>
          <option value="Bonne santé">Bonne santé</option>
          <option value="Maladie chronique">Maladie chronique</option>
          <option value="Fragile">Fragile</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Remarques</label>
        <textarea v-model="sante.remarques" class="form-control" rows="3" placeholder="Ajoutez des précisions si nécessaire..."></textarea>
      </div>

      <div class="text-center mt-4">
        <button type="submit" class="btn btn-success px-4">
          {{ sante.id ? "Mettre à jour" : "Enregistrer" }}
        </button>
        
      </div>
    </form>
  </div>
  <div class="card-footer text-muted text-center">
    Dernière mise à jour : {{ sante.updated_at ? formatDate(sante.updated_at) : "Jamais" }}
  </div>
</div>
</div>
  </div>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
defineOptions({ layout: AuthenticatedLayout })

import { ref, onMounted } from 'vue'
import axios from 'axios'

// ====================== ÉLÈVE ======================
const eleve = ref({
  id: null,
  nom: "",
  prenom: "",
  etablissement: "",
  classe: "",
  date_naissance: "",
  adresse: "",
  email: "",
  updated_at: null,
})

const loadEleve = async () => {
  try {
    const { data } = await axios.get("/eleves-data")
    if (data.length > 0) eleve.value = data[0]
  } catch (err) {
    console.error(err)
  }
}

const saveEleve = async () => {
  try {
    if (eleve.value.id) {
      await axios.put(`/eleves-data/${eleve.value.id}`, eleve.value)
      alert("✅ Informations mises à jour avec succès !")
    } else {
      await axios.post("/eleves-data", eleve.value)
      alert("✅ Informations enregistrées !")
    }
  } catch (err) {
    console.error(err)
  }
}

const formatDate = (date) => new Date(date).toLocaleDateString("fr-FR")

// ====================== FAMILLE ======================
const famille = ref({
  situation_financiere: "",
  profession_parents: "",
  nombre_enfants: "",
})
const loadingFamille = ref(true)

const loadFamille = async () => {
  try {
    const res = await axios.get("/famille")
    if (res.data) famille.value = res.data
  } catch (err) {
    console.warn("Impossible de charger les infos familiales :", err)
  } finally {
    loadingFamille.value = false
  }
}

const saveFamille = async () => {
  try {
    await axios.put("/famille", famille.value)
    alert("✅ Informations familiales mises à jour avec succès !")
  } catch (err) {
    console.error(err)
    alert("❌ Erreur lors de la mise à jour des infos familiales")
  }
}

// ====================== TRAJET ======================
const trajet = ref({
  id: null,
  duree_minutes: '',
  moyen_transport: ''
})

const loadTrajet = async () => {
  try {
    const res = await axios.get('/trajet-data')
    if (res.data) trajet.value = res.data
  } catch (err) {
    console.error('Impossible de charger le trajet :', err)
  }
}

const saveTrajet = async () => {
  try {
    if (trajet.value.id) {
      await axios.put(`/trajet-data/${trajet.value.id}`, trajet.value)
      alert('Trajet mis à jour ✅')
    } else {
      const res = await axios.post('/trajet-data', trajet.value)
      trajet.value.id = res.data.id
      alert('Trajet enregistré ✅')
    }
  } catch (err) {
    console.error(err)
    alert("Erreur lors de l'enregistrement ❌")
  }
}
// ====================== SANTÉ ======================
const sante = ref({
  id: null,
  condition: '',
  remarques: '',
  updated_at: null
})

const loadSante = async () => {
  try {
    const res = await axios.get('/sante-data')
    if (res.data) sante.value = res.data
  } catch (err) {
    console.error('Impossible de charger les infos de santé :', err)
  }
}

const saveSante = async () => {
  try {
    const payload = {
      condition: sante.value.condition,
      remarques: sante.value.remarques
    }

    const res = await axios.post('/sante-data', payload) // toujours POST
    sante.value.id = res.data.id ?? sante.value.id
    sante.value.updated_at = res.data.updated_at ?? new Date().toISOString()
    alert('✅ Informations de santé enregistrées !')
  } catch (err) {
    console.error(err)
    alert('❌ Erreur lors de l’enregistrement des infos de santé')
  }
}


const resetSanteForm = () => {
  sante.value = { id: null, condition: '', remarques: '', updated_at: null }
  loadSante()
}


// ====================== ON MOUNT ======================
onMounted(async () => {
  await loadEleve()
  await loadFamille()
  await loadTrajet()
  await loadSante()
})
</script>

<style scoped>
.container {
  max-width: 1700px;
}
.card {
  border-radius: 30px;
}
.form-label {
  color: #333;
}

.card-header {
  background: linear-gradient(135deg, #3730a3, #1e3a8a);
  height: 70px;
}
.btn,i{
   background: linear-gradient(135deg, #3730a3, #1e3a8a);
   color: white;
}
</style>
