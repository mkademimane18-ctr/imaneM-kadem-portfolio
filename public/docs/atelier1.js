//Ex1
const produits = [
    "PC HP",
    "PC Dell",
    "PC Lenovo",
    "Clavier Logitech",
    "Souris HP"
];
//q1
console.log(produits[0]);
console.log(produits[2]);
//q2
console.log(produits.length);
//q3
produits.push("Écran Samsung");
//q4
produits.unshift("Tablette Samsung");
//q5
produits.pop();
produits.shift();
//q6
console.log(produits.includes("PC Dell"));
//q7
console.log(produits.indexOf("PC Lenovo"));
//q8
for (let i = 0; i < produits.length; i++) {
    console.log(produits[i]);
}
//q9
produits.forEach(function(produit) {
    console.log(produit);
});
//q10
let index = produits.indexOf("Clavier Logitech");

produits.splice(index, 1);
//q11
produits.splice(1, 0, "Webcam Logitech");
//q12
produits.splice(0, 1, "PC Asus");
//q13
let resultat = produits.slice(0, 2);
//q14
let copie = produits.slice();
//q15
console.log(produits.join(", "));


//
const produit = {
    id: 1,
    nom: "PC HP",
    prix: 5000,
    categorie: "Informatique",
    stock: 10
};




//q16
console.log(produit.nom);
console.log(produit.prix);
//q17
produit.prix = 6000;
//q18
produit.marque = "HP";
//q19
delete produit.stock;
//q20
for (let propriete in produit) {
    console.log(propriete, produit[propriete]);
}
//q21
function calculerTVA(prix) {
    return prix * 1.20;
}

console.log(calculerTVA(5000));
//q22
function calculerTotal(prix, quantite) {
    return prix * quantite;
}
//q23
const calculerTotal = (prix, quantite) => {
    return prix * quantite;
};
//q24
function afficherProduit(produit) {
    console.log(produit.nom);
    console.log(produit.prix);
    console.log(produit.categorie);
}




const produits = [
    { id: 1, nom: "PC HP", prix: 5000, categorie: "Informatique", stock: 10 },
    { id: 2, nom: "PC Dell", prix: 6500, categorie: "Informatique", stock: 5 },
    { id: 3, nom: "Souris Logitech", prix: 150, categorie: "Accessoires", stock: 20 },
    { id: 4, nom: "Clavier HP", prix: 250, categorie: "Accessoires", stock: 15 },
    { id: 5, nom: "PC Lenovo", prix: 4500, categorie: "Informatique", stock: 8 },
    { id: 6, nom: "Écran Samsung", prix: 1800, categorie: "Informatique", stock: 0 }
];



//q25
const noms = produits.map(p => p.nom);

console.log(noms);
//q26
const prix = produits.map(p => p.prix);
//q27
const informations = produits.map(p =>
    `${p.nom} - ${p.prix} DH`
);
//q28
const resultat = produits.filter(p => p.prix > 1000);
//q29
const resultat = produits.filter(
    p => p.categorie === "Informatique"
);
//q30
const resultat = produits.filter(p => p.stock > 0);
//q31
const resultat = produits.filter(
    p => p.prix >= 200 && p.prix <= 5000
);
//q32
const resultat = produits.find(p => p.id === 3);
//q33
const resultat = produits.find(p => p.prix > 5000);
//q34
const { nom, prix } = produits[0];

console.log(nom);
console.log(prix);
//q35
const afficherProduit = ({ nom, prix }) => {
    console.log(nom, prix);
};
//q36
const copie = [...produits];
//q37
const nouveauxProduits = [
    ...produits,
    {
        id: 7,
        nom: "Webcam",
        prix: 300,
        categorie: "Accessoires",
        stock: 5
    }
];
//q38
const nouveauxProduits = produits.map(p =>
    p.id === 2 ? { ...p, prix: 6000 } : p
);
//q39
console.log(produits[1].prix);
//q40
const resultat = [...produits].sort(
    (a, b) => a.prix - b.prix
);
//q41
const resultat = [...produits].sort(
    (a, b) => b.prix - a.prix
);
//q42
const resultat = produits.slice().sort(
    (a, b) => a.prix - b.prix
);
//q43
const titre = document.getElementById("titre");
//q44
const recherche = document.querySelector("#recherche");
//q45
const cards = document.querySelectorAll(".card");
//q46
titre.textContent = "Mon catalogue";
//q47
titre.style.color = "blue";
//q48
titre.classList.add("active");
//q49
titre.classList.remove("active");
//q50
titre.classList.toggle("active");
//q51
const bouton = document.getElementById("ajouter");

bouton.addEventListener("click", function() {
    console.log("Bouton cliqué");
});
//q52
recherche.addEventListener("input", function() {
    console.log("Tu écris");
});
//q53
console.log(recherche.value);
//q54
recherche.addEventListener("input", function() {
    console.log(recherche.value);
});
//q55
const paragraphe = document.createElement("p");
//q56
paragraphe.textContent = "Nouveau produit";

document.body.appendChild(paragraphe);
//q57
async function chargerProduits() {

    const res = await fetch(
        "https://fakestoreapi.com/products"
    );

    const data = await res.json();

    console.log(data);
}
//
async function chargerProduits() {

    try {

        const res = await fetch(
            "https://fakestoreapi.com/products"
        );

        if (!res.ok) {
            throw new Error("Erreur de chargement");
        }

        const data = await res.json();

        console.log(data);

    } catch (erreur) {

        console.log(erreur.message);

    }
}
//
const html = produitsFormates.map(p => `
    <div class="card">
        <img src="${p.image}" alt="Produit">
        <h3>${p.nom}</h3>
        <p>Prix : ${p.prix} DH</p>
        <p>Catégorie : ${p.categorie}</p>
    </div>
`).join("");

document.getElementById("liste").innerHTML = html;
// export 1
export const produits = [
    { id: 1, nom: "PC HP", prix: 5000 },
    { id: 2, nom: "PC Dell", prix: 6500 }
];
//2
export function rechercherProduit(nom) {
    return produits.filter(p => p.nom.includes(nom));
}
import { produits } from "./produits.js";

export function rechercherProduit(nom) {
    return produits.filter(p => p.nom.includes(nom));
}
export function trierProduits() {
    return [...produits].sort(
        (a, b) => a.prix - b.prix
    );
}
//3
export default function afficherMessage() {
    console.log("Bienvenue");
}
//4
import { produits } from "./produits.js";

import {
    rechercherProduit,
    trierProduits
} from "./fonctions.js";

import afficherMessage from "./message.js";

console.log(produits);

console.log(rechercherProduit("PC"));

console.log(trierProduits());

afficherMessage();
//5
<script type="module" src="./js/main.js"></script>
//

