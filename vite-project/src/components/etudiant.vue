<template>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-m-10">
        <h3 class="text-center text-dark mt-2">laravel10 vuejs vite CRUD Andry</h3>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-4">
      <div class="card-header">
        {{ etudiant.id ? "Modifier l'étudiant" : "Ajouter un nouvel étudiant" }}
      </div>
      <div class="card-body">
        <form @submit.prevent="saveData">
          <div class="form-group">
            <label>Nom étudiant</label>
            <input type="text" v-model="etudiant.nom" class="form-control">
          </div>
          <div class="form-group">
            <label>Adresse étudiant</label>
            <input type="text" v-model="etudiant.adresse" class="form-control">
          </div>
          <div class="form-group">
            <label>Note étudiant</label>
            <input type="text" v-model="etudiant.note" class="form-control">
          </div>
          <button type="submit" class="btn btn-primary">
            {{ etudiant.id ? "Mettre à jour" : "Enregistrer" }}
          </button>
          <button v-if="etudiant.id" type="button" class="btn btn-secondary ml-2" @click="resetForm">
            Annuler
          </button>
        </form>
      </div>
    </div>

    <div class="col-md-6">
      <h2>Liste des étudiants</h2>
      <table class="table table-dark">
        <thead>
          <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Adresse</th>
            <th>Note</th>
            <th>Option</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="et in result" :key="et.id">
            <td>{{ et.id }}</td>
            <td>{{ et.nom }}</td>
            <td>{{ et.adresse }}</td>
            <td>{{ et.note }}</td>
            <td>
              <button class="btn btn-warning" @click="editData(et)">Modifier</button>
              <button class="btn btn-danger" @click="deleteData(et.id)">Supprimer</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Etudiant',
  data() {
    return {
      result: [],
      etudiant: { id: null, nom: '', adresse: '', note: '' }
    };
  },
  created() {
    this.etudiantload();
  },
  methods: {
    // READ
    etudiantload() {
      axios.get("http://127.0.0.1:8000/api/etu")
        .then(({ data }) => this.result = data);
    },

    // CREATE or UPDATE
    saveData() {
      if (this.etudiant.id) {
        // UPDATE
        axios.put(`http://127.0.0.1:8000/api/etu/${this.etudiant.id}`, this.etudiant)
          .then(() => {
            alert("Mise à jour réussie ✅");
            this.etudiantload();
            this.resetForm();
          });
      } else {
        // CREATE
        axios.post("http://127.0.0.1:8000/api/etu", this.etudiant)
          .then(() => {
            alert("Ajout réussi ✅");
            this.etudiantload();
            this.resetForm();
          });
      }
    },

    // Pré-remplir le formulaire
    editData(et) {
      this.etudiant = { ...et };
    },

    // DELETE
    deleteData(id) {
    if (confirm("⚠️ Voulez-vous vraiment supprimer cet étudiant ?")) {
      axios.delete(`http://127.0.0.1:8000/api/etu/${id}`)
        .then(() => {
          alert("Suppression réussie 🗑️");
          this.etudiantload();
        });
      }
    },

    // Reset du formulaire
    resetForm() {
      this.etudiant = { id: null, nom: '', adresse: '', note: '' };
    }
  }
};
</script>
