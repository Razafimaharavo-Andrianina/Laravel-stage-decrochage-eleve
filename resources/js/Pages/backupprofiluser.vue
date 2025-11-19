<template>
  <div class="container">
<div class="flex content-auto">
    <!-- ====================== SECTION ÉLÈVE ====================== -->
    <div class="card shadow-lg mx-2 mb-5" style="width: 600px; border-radius: 20px;">
      <div class="card-header text-white text-center">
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
          <div class="text-center mt-4">
            <button type="submit" class="btn btn-success px-4">
              💾 {{ eleve.id ? "Mettre à jour mes informations" : "Enregistrer" }}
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
      <div class="card-header bg-info text-white text-center">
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

            <div class="text-center mt-4" style="margin-top: 30%;">
              <button type="submit" class="btn btn-success px-4">💾 Mettre à jour</button>
            </div>
          </form>
        </div>
        <div class="card-footer text-muted text-center">
             Dernière mise à jour : {{ famille.updated_at ? formatDate(famille.updated_at) : "Jamais" }}
            </div>
      </div>
    </div>
</div>
<div class="flex content-auto">
    <!-- ====================== SECTION TRAJET ====================== -->
    <div class="card shadow-lg mx-2 mb-5" style="width: 600px; border-radius: 20px;">
      <div class="card-header bg-warning text-white text-center">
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
            <button type="submit" class="btn btn-primary">💾 {{ trajet.id ? 'Mettre à jour' : 'Enregistrer' }}</button>
          </div>
        </form>
      </div>
    </div>
    <!-- ====================== SECTION SANTÉ ====================== -->
<div class="card shadow-lg mx-2 mb-5" style="width: 600px; border-radius: 20px;">
  <div class="card-header bg-success text-white text-center">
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
          💾 {{ sante.id ? "Mettre à jour" : "Enregistrer" }}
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
  border-radius: 20px;
}
.form-label {
  color: #333;
}

.card-header {
  background: linear-gradient(135deg, #3730a3, #1e3a8a);
}
</style>
<!-----------------------backup prediction controller-->
<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Prediction;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function index()
    {
        // charger relations nécessaires
        $eleves = Eleve::with(['note', 'absence', 'sante', 'trajet', 'famille'])->get();

        $predictions = $eleves->map(function ($eleve) {
            $score = 0;
            $reasons = [];

            // définition des poids maximums (pourcentage final = score / MAX * 100)
            // poids totaux choisis = 18 (modifiable)
            // composantes :
            // - Notes : jusqu'à 5 (moyenne + redoublement)
            // - Absences : jusqu'à 4
            // - Retards : jusqu'à 2
            // - Santé : jusqu'à 3
            // - Famille (situation_financiere) : 3
            // - Trajet : 1
            $MAX_SCORE = 18;

            // --- Notes (moyenne)
$notes = $eleve->note; // c'est une collection
$moyenne = null;

if ($notes->isNotEmpty()) {
    $allVals = [];
    foreach ($notes as $note) {
        $vals = array_filter([$note->trimestre1, $note->trimestre2, $note->trimestre3], fn($v) => $v !== null && $v !== '');
        $allVals = array_merge($allVals, $vals);
    }

    if (count($allVals) > 0) {
        $moyenne = array_sum($allVals) / count($allVals);
    }

    if (!is_null($moyenne)) {
        if ($moyenne < 10) {
            $score += 4;
            $reasons[] = "Moyenne faible (" . number_format($moyenne, 2) . ")";
        } elseif ($moyenne < 12) {
            $score += 2;
            $reasons[] = "Moyenne basse (" . number_format($moyenne, 2) . ")";
        } elseif ($moyenne > 12) {
            $score -= 2;
        }
    }

   // --- Redoublement
$nbRedoublements = $notes->where('redouble', 1)->count();

if ($nbRedoublements > 0) {
    $score += 2; // ou le poids que tu veux
    $reasons[] = "Historique de redoublement ({$nbRedoublements})";
}

}
// --- Classe
if (!empty($eleve->classe)) {
    switch ($eleve->classe) {
        case '6ème':
        case '5ème':
            $score += 0; // peu de risque
            break;
        case '4ème':
        case '3ème':
            $score += 1; // risque modéré
            $reasons[] = "Classe intermédiaire ({$eleve->classe})";
            break;
        case '2nde':
        case '1ère':
            $score += 1; // risque élevé
            $reasons[] = "Classe avancée ({$eleve->classe})";
            break;
        case 'Terminale':
        case 'Terminale Scientifique':
        case 'Terminale Littéraire':
            $score += 1; // risque très élevé
            $reasons[] = "Classe terminale ({$eleve->classe})";
            break;
    }
}
// --- Famille
$famille = $eleve->famille;

if ($famille) {

    // --- Profession des parents
    if (!empty($famille->profession_parents)) {

        switch ($famille->profession_parents) {

            case 'Profession Administratif':
                $score += 0;
                break;

            case 'Profession  Médicale':
                $score += 0;
                break;

            case 'Profession Commerciale':
                $score += 1;
                $reasons[] = "Parents commerçants";
                break;

            case 'Profession Agricole':
                $score += 2;
                $reasons[] = "Parents agriculteurs";
                break;

            case 'Autre':
                $score += 1;
                $reasons[] = "Profession des parents : autre";
                break;
        }
    }

    // --- Nombre d'enfants
    if (isset($famille->nombre_enfants)) {
        $nb = (int) $famille->nombre_enfants;

        if ($nb >= 5) {
            $score += 3;
            $reasons[] = "Famille très nombreuse ({$nb} enfants)";
        } elseif ($nb == 4) {
            $score += 2;
            $reasons[] = "Famille nombreuse ({$nb} enfants)";
        } elseif ($nb == 3) {
            $score += 1;
            $reasons[] = "Famille de 3 enfants";
        }
        // 1–2 enfants : +0 → pas de commentaire
    }
    // --- Situation financière
if ($famille && !empty($famille->situation_financiere)) {
    switch ($famille->situation_financiere) {

        case 'Aisé':
            $score -= 1;
            break;

        case 'Classe moyenne':
            $score += 1;
            $reasons[] = "Situation financière : classe moyenne";
            break;

        case 'En difficulté':
            $score += 3;
            $reasons[] = "Situation financière difficile";
            break;
    }
}

}


          // --- Absences
$absences = $eleve->absence; // collection

if ($absences->isNotEmpty()) {
    $totalAbsences = $absences->sum(fn($a) => (int)$a->total_absences);
    $totalRetards = $absences->sum(fn($a) => (int)$a->total_retards);

    if ($totalAbsences > 15) {
        $score += 4;
        $reasons[] = "Absences élevées ({$totalAbsences} jrs)";
    } elseif ($totalAbsences > 7) {
        $score += 2;
        $reasons[] = "Absences modérées ({$totalAbsences} jrs)";
    }

    if ($totalRetards > 140) {
        $score += 2;
        $reasons[] = "Beaucoup de retards ({$totalRetards} mn)";
    } elseif ($totalRetards >60) {
        $score += 1;
        $reasons[] = "Retards fréquents ({$totalRetards} mn)";
    }
}

           // --- Santé
$sante = $eleve->sante;

if ($sante && !empty($sante->condition)) {
    switch ($sante->condition) {
        case 'Bonne santé':
            $score += 0;
            break;

        case 'Fatigue fréquente':
        case 'Stress fréquente':
            $score += 1;
            $reasons[] = "Stress ou fatigue";
            break;

        case 'Santé fragile':
            $score += 2;
            $reasons[] = "Santé fragile";
            break;

        case 'Maladie chronique':
            $score += 3;
            $reasons[] = "Maladie chronique";
            break;
    }
}


            // --- Famille (situation financière)
            $famille = $eleve->famille;
            if ($famille && !empty($famille->situation_financiere)) {
                $sf = strtolower($famille->situation_financiere);
                if (in_array($sf, ['en difficulté', 'faible', 'pauvre'])) {
                    $score += 3;
                    $reasons[] = "Situation financière fragile";
                }
            }

            // --- Trajet
$trajet = $eleve->trajet;

if ($trajet) {

    // --- Durée du trajet
    if (isset($trajet->duree_minutes)) {
        $duree = (int)$trajet->duree_minutes;

        if ($duree < 15) {
            $score += 0;
        } elseif ($duree < 30) {
            $score += 1;
            $reasons[] = "Trajet assez long ({$duree} min)";
        } elseif ($duree < 60) {
            $score += 2;
            $reasons[] = "Trajet long ({$duree} min)";
        } else { // > 60
            $score += 3;
            $reasons[] = "Trajet très long ({$duree} min)";
        }
    }

    // --- Moyen de transport
    if (!empty($trajet->moyen_transport)) {
        switch ($trajet->moyen_transport) {
            case 'À pied':
                $score += 2;
                $reasons[] = "Trajet à pied";
                break;

            case 'Vélo':
                $score += 1;
                $reasons[] = "Trajet à vélo";
                break;

            case 'Bus':
                $score += 2;
                $reasons[] = "Transport en bus (irrégulier)";
                break;

            case 'Voiture':
                $score += 0;
                break;

            case 'Autre':
                $score += 1;
                $reasons[] = "Moyen de transport instable";
                break;
        }
    }
}


            // limiter score max
            if ($score > $MAX_SCORE) $score = $MAX_SCORE;
             // éviter les extrêmes à 0% ou 100%
            $minPercent = 7;   // minimum 7%
            $maxPercent = 89;  // maximum 89%

            // convertir en pourcentage (0-100)
            $percent = (int) round( ($score / $MAX_SCORE) * 100 );
            // appliquer les limites
            if ($percent < $minPercent) $percent = $minPercent;
            if ($percent > $maxPercent) $percent = $maxPercent;

            // déterminer niveau en fonction du pourcentage
            if ($percent >= 66) $niveau = 'Élevé';
            elseif ($percent >= 33) $niveau = 'Moyen';
            else $niveau = 'Faible';

            // commentaire synthétique
            $commentaire = count($reasons) ? implode(' — ', $reasons) : 'Aucun facteur de risque majeur identifié';

            // sauvegarder en base (stocke le pourcentage et le niveau)
            Prediction::updateOrCreate(
                ['eleve_id' => $eleve->id],
                [
                    'score' => $percent,
                    'niveau_risque' => $niveau,
                    'model_version' => 'v1.0',
                    'computed_at' => now(),
                ]
            );

            return [
                'id' => $eleve->id,
                'nom' => $eleve->nom,
                'matricule'=> $eleve->matricule,
                'prenom' => $eleve->prenom,
                'classe'=> $eleve->classe,
                'score_percent' => $percent,
                'niveau_risque' => $niveau,
                'commentaire' => $commentaire,
            ];
        });

        return response()->json($predictions);
    }
}
