import tkinter as tk
from tkinter import ttk, messagebox
from pymongo import MongoClient
from pymongo.errors import PyMongoError
import matplotlib.pyplot as plt
from matplotlib.backends.backend_tkagg import FigureCanvasTkAgg
import config


def get_collection():
    client = MongoClient(config.MONGODB_URI, serverSelectionTimeoutMS=5000)
    client.admin.command("ping")
    db = client[config.DB_NAME]
    return client, db[getattr(config, "COLLECTION_NAME", "stagiaires")]


class Dashboard(tk.Tk):
    def __init__(self):
        super().__init__()
        self.title("Tableau de bord - Stagiaires")
        self.geometry("950x650")
        self.client, self.collection = get_collection()
        self.canvas = None
        self.create_widgets()
        self.protocol("WM_DELETE_WINDOW", self.on_close)

    def create_widgets(self):
        ttk.Label(self, text="Tableau de bord statistique",
                  font=("Arial", 18, "bold")).pack(pady=12)

        buttons = ttk.Frame(self)
        buttons.pack(pady=8)
        ttk.Button(buttons, text="Répartition par ville",
                   command=self.stats_par_ville).grid(row=0, column=0, padx=6)
        ttk.Button(buttons, text="Répartition par filière",
                   command=self.stats_par_filiere).grid(row=0, column=1, padx=6)
        ttk.Button(buttons, text="Âge moyen par ville",
                   command=self.age_moyen_ville).grid(row=0, column=2, padx=6)
        ttk.Button(buttons, text="Actualiser",
                   command=self.stats_par_ville).grid(row=0, column=3, padx=6)

        self.frame_graph = ttk.Frame(self)
        self.frame_graph.pack(expand=True, fill="both", padx=10, pady=10)

    def afficher_graphique(self, fig):
        if self.canvas is not None:
            self.canvas.get_tk_widget().destroy()
            self.canvas = None
        self.canvas = FigureCanvasTkAgg(fig, master=self.frame_graph)
        self.canvas.draw()
        self.canvas.get_tk_widget().pack(expand=True, fill="both")
        plt.close(fig)

    def execute_pipeline(self, pipeline):
        return list(self.collection.aggregate(pipeline))

    def stats_par_ville(self):
        pipeline = [
            {"$group": {"_id": "$ville", "total": {"$sum": 1}}},
            {"$sort": {"total": -1}}
        ]
        try:
            result = self.execute_pipeline(pipeline)
            if not result:
                messagebox.showinfo("Information", "Aucune donnée disponible.")
                return
            villes = [doc["_id"] or "Inconnue" for doc in result]
            totaux = [doc["total"] for doc in result]
            fig, ax = plt.subplots(figsize=(8, 5))
            ax.bar(villes, totaux)
            ax.set_title("Répartition des stagiaires par ville")
            ax.set_xlabel("Ville")
            ax.set_ylabel("Nombre de stagiaires")
            ax.tick_params(axis="x", rotation=30)
            fig.tight_layout()
            self.afficher_graphique(fig)
        except PyMongoError as exc:
            messagebox.showerror("MongoDB", str(exc))

    def stats_par_filiere(self):
        pipeline = [
            {"$group": {"_id": "$filiere", "total": {"$sum": 1}}},
            {"$sort": {"total": -1}}
        ]
        try:
            result = self.execute_pipeline(pipeline)
            if not result:
                messagebox.showinfo("Information", "Aucune donnée disponible.")
                return
            filieres = [doc["_id"] or "Inconnue" for doc in result]
            totaux = [doc["total"] for doc in result]
            fig, ax = plt.subplots(figsize=(7, 5))
            ax.pie(totaux, labels=filieres, autopct="%1.1f%%", startangle=90)
            ax.set_title("Répartition des stagiaires par filière")
            ax.axis("equal")
            fig.tight_layout()
            self.afficher_graphique(fig)
        except PyMongoError as exc:
            messagebox.showerror("MongoDB", str(exc))

    def age_moyen_ville(self):
        pipeline = [
            {"$match": {"age": {"$ne": None, "$type": "number"}}},
            {"$group": {"_id": "$ville", "age_moyen": {"$avg": "$age"}}},
            {"$sort": {"age_moyen": 1}}
        ]
        try:
            result = self.execute_pipeline(pipeline)
            if not result:
                messagebox.showinfo("Information", "Aucun âge renseigné.")
                return
            villes = [doc["_id"] or "Inconnue" for doc in result]
            moyennes = [doc["age_moyen"] for doc in result]
            fig, ax = plt.subplots(figsize=(8, 5))
            ax.plot(villes, moyennes, marker="o")
            ax.set_title("Âge moyen des stagiaires par ville")
            ax.set_xlabel("Ville")
            ax.set_ylabel("Âge moyen")
            ax.tick_params(axis="x", rotation=30)
            fig.tight_layout()
            self.afficher_graphique(fig)
        except PyMongoError as exc:
            messagebox.showerror("MongoDB", str(exc))

    def on_close(self):
        self.client.close()
        self.destroy()


if __name__ == "__main__":
    try:
        Dashboard().mainloop()
    except Exception as exc:
        messagebox.showerror("Erreur", f"Impossible de démarrer le dashboard :\n{exc}")
