<template>
    <!-- Tableau récapitulatif des notes(design revisité) -->
   <div v-if="toutesNotes.length" class="mt-4 table-responsive">
  <h2 class="mb-3 fw-semibold text-primary d-flex align-items-center gap-2">
    <i class="fas fa-table-list"></i>
    Toutes mes notes par année
  </h2>
  <div class="overflow-hidden rounded-2xl border border-gray-100 ">
  <table class=" modern-table min-w-full divide-y divide-gray-100 shadow-lg">
    <thead class="table-primary">
      <tr>
        <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">
          <i class="fas fa-calendar-alt me-1"></i>
          Année
        </th>
        <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">
          <i class="fas fa-chart-line me-1"></i>
          Trimestre 1
        </th>
        <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">
          <i class="fas fa-chart-line me-1"></i>
          Trimestre 2
        </th>
        <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">
          <i class="fas fa-chart-line me-1"></i>
          Trimestre 3
        </th>
        <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">
          <i class="fas fa-rotate-left me-1"></i>
          Redoublement
        </th>
        <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">
          <i class="fas fa-clock me-1"></i>
          Dernière mise à jour
        </th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="note in toutesNotes.slice().sort((a,b)=>b.annee - a.annee)" :key="note.id" class="transition-all">
        <td class="fw-medium text-dark">{{ note.annee }}</td>
        <td :class="{'text-muted': note.trimestre1 === null}">
          {{ note.trimestre1 !== null ? note.trimestre1 : "-" }}
        </td>
        <td :class="{'text-muted': note.trimestre2 === null}">
          {{ note.trimestre2 !== null ? note.trimestre2 : "-" }}
        </td>
        <td :class="{'text-muted': note.trimestre3 === null}">
          {{ note.trimestre3 !== null ? note.trimestre3 : "-" }}
        </td>
        <td>
          <span :class="note.redouble == 1 ? 'badge bg-warning text-dark' : 'badge bg-success'">
            {{ note.redouble == 1 ? "Oui" : "Non" }}
          </span>
        </td>
        <td class="text-muted small">
          <i class="fas fa-edit me-1"></i>
          {{ note.updated_at ? formatDate(note.updated_at) : "Jamais" }}
        </td>
      </tr>
    </tbody>
  </table> 
  </div> 
   </div>
    <!-- Message quand il n'y a aucune note -->
   <div v-else class="text-center mt-5 p-5 bg-light rounded-4 shadow-sm border border-gray-200">
  <i class="fas fa-book-open text-primary mb-3" style="font-size: 3rem;"></i>
  <h5 class="fw-semibold text-secondary mb-2">Aucune note enregistrée</h5>
  <p class="text-muted small">
    Vos résultats apparaîtront ici dès qu'ils seront disponibles.
  </p>
   </div>
        <!-- Tableau récapitulatif des notes 
<div v-if="toutesNotes.length" class="mt-4 table-responsive">
  <h5 class="mb-2">Toutes mes notes par année</h5>
  <table class="table table-bordered table-striped text-center">
    <thead class="table-light">
      <tr>
        <th>Année</th>
        <th>Trimestre 1</th>
        <th>Trimestre 2</th>
        <th>Trimestre 3</th>
        <th>Redoublement</th>
        <th>Dernière mise à jour</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="note in toutesNotes.slice().sort((a,b)=>b.annee - a.annee)" :key="note.id">
        <td>{{ note.annee }}</td>
        <td>{{ note.trimestre1 !== null ? note.trimestre1 : "-" }}</td>
        <td>{{ note.trimestre2 !== null ? note.trimestre2 : "-" }}</td>
        <td>{{ note.trimestre3 !== null ? note.trimestre3 : "-" }}</td>
        <td>{{ note.redouble == 1 ? "Oui" : "Non" }}</td>
        <td>{{ note.updated_at ? formatDate(note.updated_at) : "Jamais" }}</td>
      </tr>
    </tbody>
  </table>
</div>-->
        <!-- formulaire d'ajout des notes 
  <div class="container py-5">
    <div class="card shadow mx-auto" style="max-width:700px;border-radius:12px;">
      <div class="card-header bg-info text-white text-center">
        <h4 class="mb-0">Mes Résultats (Résumé)</h4>
      </div>
      <div class="card-body p-4">
        <form @submit.prevent="saveNotes">
           ***Année scolaire 
          <div class="mb-3">
            <label class="form-label">Année scolaire</label>
            <select v-model="notes.annee" class="form-select" required @change="loadForYear">
              <option disabled value="">Sélectionnez une année</option>
              <option v-for="year in annees" :key="year" :value="year">{{ year }}</option>
            </select>
          </div>
          ***Message si aucune note 
          <div v-if="aucuneNote" class="alert alert-warning text-center">
            Aucune note enregistrée pour cette année 📭 — veuillez enregistrer  ci-dessous.
          </div>
          ***Trimestre 1 
          <div class="mb-3">
            <label class="form-label">Note Trimestre 1</label>
            <input
              type="number"
              v-model.number="notes.trimestre1"
              min="0"
              max="20"
              step="0.1"
              class="form-control"
              placeholder="Ex: 12.5"
            />
          </div>
          *** Trimestre 2 
          <div class="mb-3">
            <label class="form-label">Note Trimestre 2</label>
            <input
              type="number"
              v-model.number="notes.trimestre2"
              min="0"
              max="20"
              step="0.1"
              class="form-control"
              placeholder="Ex: 13.0"
            />
          </div>
          ***Trimestre 3 
          <div class="mb-3">
            <label class="form-label">Note Trimestre 3</label>
            <input
              type="number"
              v-model.number="notes.trimestre3"
              min="0"
              max="20"
              step="0.1"
              class="form-control"
              placeholder="Ex: 14.0"
            />
          </div>
          *** Redouble 
          <div class="mb-3">
            <label class="form-label">Avez-vous déjà redoublé ?</label>
            <select v-model="notes.redouble" class="form-select" required>
              <option disabled value="">Sélectionnez</option>
              <option :value="0">Non</option>
              <option :value="1">Oui</option>
            </select>
          </div>
          *** Boutons
          <div class="text-center mt-4">
            <button class="btn btn-success px-4" type="submit">
              {{ notes.id ? "Mettre à jour" : "Enregistrer" }}
            </button>
            
          </div>
        </form>
      </div>--

      <div class="card-footer text-muted text-center">
        Dernière mise à jour :
        {{ notes.updated_at ? formatDate(notes.updated_at) : "Jamais" }}
      </div>
    </div>
  </div>-->
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
defineOptions({ layout: AuthenticatedLayout });
</script>

<script>
import axios from "axios";
const currentYear = new Date().getFullYear();

export default {
  name: "Note",
  data() {
    return {
      notes: {
        id: null,
        trimestre1: null,
        trimestre2: null,
        trimestre3: null,
        redouble: "",
        annee: currentYear, // année par défaut = année en cours
        updated_at: null,
      },
      annees: [currentYear - 2, currentYear - 1, currentYear],
      toutesNotes: [],
      aucuneNote: false,
    };
  },
  created() {
    this.load();
  },
  methods: {
    // Charger toutes les notes
    load() {
      axios
        .get("/notes-data")
        .then(({ data }) => {
          this.toutesNotes = data || [];
          if (this.toutesNotes.length > 0) {
            const derniere = this.toutesNotes[0];
            this.setNotes(derniere);
            this.aucuneNote = false;
          } else {
            this.resetForm();
            this.aucuneNote = true;
          }
        })
        .catch((err) => console.error(err));
    },

    // Charger les notes d’une année choisie
    loadForYear() {
      const anneeChoisie = this.notes.annee;
      const noteTrouvee = this.toutesNotes.find((n) => n.annee == anneeChoisie);

      if (noteTrouvee) {
        this.setNotes(noteTrouvee);
        this.aucuneNote = false;
      } else {
        this.notes = {
          id: null,
          trimestre1: null,
          trimestre2: null,
          trimestre3: null,
          redouble: "",
          annee: anneeChoisie,
          updated_at: null,
        };
        this.aucuneNote = true;
      }
    },

    setNotes(note) {
      this.notes = {
        id: note.id,
        trimestre1: note.trimestre1,
        trimestre2: note.trimestre2,
        trimestre3: note.trimestre3,
        redouble: note.redouble != null ? Number(note.redouble) : "",
        annee: note.annee,
        updated_at: note.updated_at ?? null,
      };
    },

    // Enregistrer ou mettre à jour avec validation
    saveNotes() {
      const currentYear = new Date().getFullYear();

      // Validation de l'année
      if (!this.notes.annee) {
        alert("Veuillez sélectionner une année.");
        return;
      }

      // Si année passée → toutes les notes obligatoires
      if (this.notes.annee < currentYear) {
        if (
          this.notes.trimestre1 === null ||
          this.notes.trimestre2 === null ||
          this.notes.trimestre3 === null
        ) {
          alert(
            "⚠️ Pour une année passée, toutes les notes doivent être remplies."
          );
          return;
        }
      }

      // Payload pour l'enregistrement
      const payload = {
        trimestre1: this.notes.trimestre1,
        trimestre2: this.notes.trimestre2,
        trimestre3: this.notes.trimestre3,
        redouble: this.notes.redouble,
        annee: this.notes.annee,
      };

      const method = this.notes.id ? "put" : "post";
      const url = this.notes.id
        ? `/notes-data/${this.notes.id}`
        : "/notes-data";

      axios[method](url, payload)
        .then(({ data }) => {
          alert("✅ Résumé des notes enregistré !");
          this.load();
          this.aucuneNote = false; // car maintenant il y a une note
        })
        .catch((err) => {
          console.error(err.response?.data ?? err);
          alert("Erreur lors de l’enregistrement ❌");
        });
    },

    resetForm() {
      this.notes = {
        id: null,
        trimestre1: null,
        trimestre2: null,
        trimestre3: null,
        redouble: "",
        annee: currentYear,
        updated_at: null,
      };
    },

    formatDate(d) {
      return new Date(d).toLocaleString("fr-FR");
    },
  },
};
</script>

<style scoped>
.container {
  max-width: 900px;
}
.th{ 
  color: white;
}
.modern-table {
  width: 100%;
  border-collapse: separate; /* important pour que border-radius fonctionne */
  border-spacing: 0;
}

.modern-table thead {
  background: linear-gradient(135deg, #3730a3, #1e3a8a);
  border-radius: 50px;
  color: white;
  height: 60px;
  padding: 12px 16px;
}
.modern-table td {
  font-size: 1.2rem;   /* augmente la taille du texte */
  padding: 12px 16px;  /* espace intérieur plus grand */
  background-color: white;
}
</style>
