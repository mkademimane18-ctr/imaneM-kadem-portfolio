import tkinter as tk
from tkinter import ttk, messagebox, filedialog
from pymongo import MongoClient
from pymongo.errors import PyMongoError
from bson.objectid import ObjectId
from openpyxl import Workbook
from openpyxl.styles import Font, PatternFill, Alignment
from reportlab.lib.pagesizes import A4, landscape
from reportlab.platypus import SimpleDocTemplate, Table, TableStyle
from reportlab.lib import colors
import re
import config


# ==========================================
# 1. CONNEXION A MONGODB ATLAS
# ==========================================

def get_collection():

    client = MongoClient(
        config.MONGODB_URI,
        serverSelectionTimeoutMS=5000
    )

    client.admin.command("ping")

    db = client[config.DB_NAME]

    collection = db[
        getattr(config, "COLLECTION_NAME", "stagiaires")
    ]

    return client, collection


# ==========================================
# 2. CLASSE PRINCIPALE
# ==========================================

class App(tk.Tk):

    def __init__(self):

        super().__init__()

        self.title("Gestion des stagiaires - MongoDB Atlas")
        self.geometry("1150x750")
        self.minsize(900, 650)

        try:

            self.client, self.collection = get_collection()

        except Exception as exc:

            messagebox.showerror(
                "Connexion MongoDB",
                f"Connexion impossible :\n{exc}"
            )

            self.destroy()
            return

        self.create_widgets()

        self.load_villes()
        self.load_stagiaires()

        self.protocol(
            "WM_DELETE_WINDOW",
            self.on_close
        )


    # ==========================================
    # 3. CREATION DE L'INTERFACE
    # ==========================================

    def create_widgets(self):

        title = ttk.Label(
            self,
            text="Gestion des stagiaires",
            font=("Arial", 20, "bold")
        )

        title.pack(pady=15)


        # FORMULAIRE

        form = ttk.LabelFrame(
            self,
            text="Informations du stagiaire",
            padding=12
        )

        form.pack(
            fill="x",
            padx=15,
            pady=5
        )

        labels = [
            "Nom",
            "Email",
            "Âge",
            "Ville",
            "Filière"
        ]

        self.entries = {}

        for i, label in enumerate(labels):

            row, col = divmod(i, 3)

            ttk.Label(
                form,
                text=label
            ).grid(
                row=row * 2,
                column=col,
                sticky="w",
                padx=8,
                pady=3
            )

            entry = ttk.Entry(
                form,
                width=30
            )

            entry.grid(
                row=row * 2 + 1,
                column=col,
                padx=8,
                pady=5,
                sticky="ew"
            )

            self.entries[label] = entry

        for col in range(3):
            form.columnconfigure(col, weight=1)


        # BOUTON AJOUTER

        ttk.Button(
            form,
            text="Ajouter stagiaire",
            command=self.add_stagiaire
        ).grid(
            row=4,
            column=0,
            columnspan=3,
            pady=10
        )


        # FILTRE PAR VILLE

        filter_frame = ttk.LabelFrame(
            self,
            text="Filtrer les stagiaires",
            padding=8
        )

        filter_frame.pack(
            fill="x",
            padx=15,
            pady=8
        )

        ttk.Label(
            filter_frame,
            text="Ville :"
        ).pack(side="left", padx=5)

        self.combo_ville = ttk.Combobox(
            filter_frame,
            state="readonly",
            width=25
        )

        self.combo_ville.pack(
            side="left",
            padx=5
        )

        self.combo_ville.bind(
            "<<ComboboxSelected>>",
            self.on_ville_changed
        )

        ttk.Button(
            filter_frame,
            text="Rafraîchir",
            command=self.refresh
        ).pack(
            side="left",
            padx=10
        )


        # RECHERCHE AVANCEE

        search_frame = ttk.LabelFrame(
            self,
            text="Recherche avancée",
            padding=8
        )

        search_frame.pack(
            fill="x",
            padx=15,
            pady=5
        )

        self.search_entry = ttk.Entry(
            search_frame,
            width=35
        )

        self.search_entry.pack(
            side="left",
            padx=5
        )

        self.search_field = ttk.Combobox(
            search_frame,
            values=[
                "nom",
                "email",
                "ville",
                "filiere"
            ],
            state="readonly",
            width=18
        )

        self.search_field.current(0)

        self.search_field.pack(
            side="left",
            padx=5
        )

        ttk.Button(
            search_frame,
            text="Rechercher",
            command=self.search_stagiaire
        ).pack(
            side="left",
            padx=5
        )

        ttk.Button(
            search_frame,
            text="Réinitialiser",
            command=self.refresh
        ).pack(
            side="left",
            padx=5
        )


        # TABLEAU

        columns = (
            "nom",
            "email",
            "age",
            "ville",
            "filiere"
        )

        self.tree = ttk.Treeview(
            self,
            columns=columns,
            show="headings",
            height=13
        )

        headings = {
            "nom": "Nom",
            "email": "Email",
            "age": "Âge",
            "ville": "Ville",
            "filiere": "Filière"
        }

        widths = {
            "nom": 150,
            "email": 250,
            "age": 70,
            "ville": 150,
            "filiere": 180
        }

        for col in columns:

            self.tree.heading(
                col,
                text=headings[col]
            )

            self.tree.column(
                col,
                width=widths[col],
                anchor="center"
            )

        self.tree.bind(
            "<<TreeviewSelect>>",
            self.select_stagiaire
        )

        # BOUTONS ACTIONS
        # Pack these before the expanding table so they remain visible.

        actions = ttk.Frame(self)
        actions.pack(pady=8)

        ttk.Button(
            actions,
            text="Modifier",
            command=self.update_stagiaire
        ).pack(side="left", padx=5)

        ttk.Button(
            actions,
            text="Supprimer",
            command=self.delete_stagiaire
        ).pack(side="left", padx=5)

        ttk.Button(
            actions,
            text="Vider le formulaire",
            command=self.clear_form
        ).pack(side="left", padx=5)

        ttk.Button(
            actions,
            text="Exporter Excel",
            command=self.export_excel
        ).pack(side="left", padx=5)

        ttk.Button(
            actions,
            text="Exporter PDF",
            command=self.export_pdf
        ).pack(side="left", padx=5)

        self.tree.pack(
            expand=True,
            fill="both",
            padx=15,
            pady=8
        )


    # ==========================================
    # 4. CHARGER LES VILLES
    # ==========================================

    def load_villes(self):

        try:

            villes = self.collection.distinct("ville")

            villes = sorted(
                v for v in villes if v
            )

            values = ["(Toutes)"] + villes

            self.combo_ville["values"] = values

            if self.combo_ville.get() not in values:
                self.combo_ville.current(0)

        except PyMongoError as exc:

            messagebox.showerror(
                "MongoDB",
                str(exc)
            )


    # ==========================================
    # 5. FILTRER PAR VILLE
    # ==========================================

    def on_ville_changed(self, event=None):

        self.load_stagiaires()


    # ==========================================
    # 6. AFFICHER LES STAGIAIRES
    # ==========================================

    def load_stagiaires(self):

        for item in self.tree.get_children():
            self.tree.delete(item)

        ville = self.combo_ville.get()

        if not ville or ville == "(Toutes)":

            query = {}

        else:

            query = {
                "ville": ville
            }

        try:

            stagiaires = self.collection.find(
                query
            ).sort("nom", 1)

            for stagiaire in stagiaires:

                self.tree.insert(
                    "",
                    tk.END,
                    iid=str(stagiaire["_id"]),
                    values=(
                        stagiaire.get("nom", ""),
                        stagiaire.get("email", ""),
                        stagiaire.get("age", ""),
                        stagiaire.get("ville", ""),
                        stagiaire.get("filiere", "")
                    )
                )

        except PyMongoError as exc:

            messagebox.showerror(
                "MongoDB",
                f"Erreur de lecture :\n{exc}"
            )


    # ==========================================
    # 7. RECHERCHE AVANCEE
    # ==========================================

    def search_stagiaire(self):

        keyword = self.search_entry.get().strip()

        field = self.search_field.get()

        if not keyword:

            messagebox.showwarning(
                "Recherche",
                "Saisissez un mot à rechercher."
            )

            return

        query = {
            field: {
                "$regex": re.escape(keyword),
                "$options": "i"
            }
        }

        for item in self.tree.get_children():
            self.tree.delete(item)

        try:

            stagiaires = self.collection.find(
                query
            ).sort("nom", 1)

            for stagiaire in stagiaires:

                self.tree.insert(
                    "",
                    tk.END,
                    iid=str(stagiaire["_id"]),
                    values=(
                        stagiaire.get("nom", ""),
                        stagiaire.get("email", ""),
                        stagiaire.get("age", ""),
                        stagiaire.get("ville", ""),
                        stagiaire.get("filiere", "")
                    )
                )

        except PyMongoError as exc:

            messagebox.showerror(
                "MongoDB",
                str(exc)
            )


    # ==========================================
    # 8. RECUPERER LES DONNEES DU FORMULAIRE
    # ==========================================

    def get_form_data(self):

        nom = self.entries["Nom"].get().strip()

        email = self.entries["Email"].get().strip()

        age_text = self.entries["Âge"].get().strip()

        ville = self.entries["Ville"].get().strip()

        filiere = self.entries["Filière"].get().strip()

        if not nom or not email:

            messagebox.showwarning(
                "Champs obligatoires",
                "Le nom et l'email sont obligatoires."
            )

            return None

        age = None

        if age_text:

            try:

                age = int(age_text)

                if age <= 0:
                    raise ValueError

            except ValueError:

                messagebox.showwarning(
                    "Âge invalide",
                    "Saisir un âge entier positif."
                )

                return None

        return {
            "nom": nom,
            "email": email,
            "age": age,
            "ville": ville,
            "filiere": filiere
        }


    # ==========================================
    # 9. AJOUTER UN STAGIAIRE
    # ==========================================

    def add_stagiaire(self):

        document = self.get_form_data()

        if document is None:
            return

        try:

            self.collection.insert_one(document)

            messagebox.showinfo(
                "Succès",
                "Stagiaire ajouté avec succès."
            )

            self.clear_form()
            self.refresh()

        except PyMongoError as exc:

            messagebox.showerror(
                "MongoDB",
                f"Ajout impossible :\n{exc}"
            )


    # ==========================================
    # 10. SELECTIONNER UN STAGIAIRE
    # ==========================================

    def select_stagiaire(self, event=None):

        selected = self.tree.selection()

        if not selected:
            return

        values = self.tree.item(
            selected[0],
            "values"
        )

        labels = [
            "Nom",
            "Email",
            "Âge",
            "Ville",
            "Filière"
        ]

        for label, value in zip(labels, values):

            self.entries[label].delete(
                0,
                tk.END
            )

            self.entries[label].insert(
                0,
                str(value)
            )


    # ==========================================
    # 11. MODIFIER UN STAGIAIRE
    # ==========================================

    def update_stagiaire(self):

        selected = self.tree.selection()

        if not selected:

            messagebox.showwarning(
                "Sélection",
                "Sélectionnez un stagiaire à modifier."
            )

            return

        document = self.get_form_data()

        if document is None:
            return

        try:

            result = self.collection.update_one(
                {
                    "_id": ObjectId(selected[0])
                },
                {
                    "$set": document
                }
            )

            if result.modified_count:

                messagebox.showinfo(
                    "Succès",
                    "Stagiaire modifié avec succès."
                )

            else:

                messagebox.showinfo(
                    "Information",
                    "Aucune modification détectée."
                )

            self.clear_form()
            self.refresh()

        except PyMongoError as exc:

            messagebox.showerror(
                "MongoDB",
                f"Modification impossible :\n{exc}"
            )


    # ==========================================
    # 12. SUPPRIMER UN STAGIAIRE
    # ==========================================

    def delete_stagiaire(self):

        selected = self.tree.selection()

        if not selected:

            messagebox.showwarning(
                "Sélection",
                "Sélectionnez un stagiaire à supprimer."
            )

            return

        confirm = messagebox.askyesno(
            "Confirmation",
            "Voulez-vous vraiment supprimer ce stagiaire ?"
        )

        if not confirm:
            return

        try:

            self.collection.delete_one(
                {
                    "_id": ObjectId(selected[0])
                }
            )

            messagebox.showinfo(
                "Succès",
                "Stagiaire supprimé avec succès."
            )

            self.clear_form()
            self.refresh()

        except PyMongoError as exc:

            messagebox.showerror(
                "MongoDB",
                f"Suppression impossible :\n{exc}"
            )


    # ==========================================
    # 13. VIDER LE FORMULAIRE
    # ==========================================

    def clear_form(self):

        for entry in self.entries.values():

            entry.delete(
                0,
                tk.END
            )

        self.tree.selection_remove(
            self.tree.selection()
        )


    # ==========================================
    # 14. RAFRAICHIR LES DONNEES
    # ==========================================

    def refresh(self):

        self.search_entry.delete(
            0,
            tk.END
        )

        self.combo_ville.current(0)

        self.load_villes()
        self.load_stagiaires()


    # ==========================================
    # 15. EXPORTER VERS EXCEL
    # ==========================================

    def export_excel(self):

        try:

            stagiaires = list(
                self.collection.find(
                    {},
                    {"_id": 0}
                )
            )

            if not stagiaires:

                messagebox.showwarning(
                    "Export",
                    "Aucun stagiaire à exporter."
                )

                return

            filepath = filedialog.asksaveasfilename(
                defaultextension=".xlsx",
                filetypes=[
                    ("Fichier Excel", "*.xlsx")
                ],
                title="Enregistrer le fichier Excel"
            )

            if not filepath:
                return

            wb = Workbook()

            ws = wb.active
            ws.title = "Stagiaires"

            headers = [
                "Nom",
                "Email",
                "Age",
                "Ville",
                "Filiere"
            ]

            ws.append(headers)

            for stagiaire in stagiaires:

                ws.append([
                    stagiaire.get("nom", ""),
                    stagiaire.get("email", ""),
                    stagiaire.get("age", ""),
                    stagiaire.get("ville", ""),
                    stagiaire.get("filiere", "")
                ])

            for cell in ws[1]:

                cell.font = Font(
                    bold=True,
                    color="FFFFFF"
                )

                cell.fill = PatternFill(
                    start_color="1F4E78",
                    end_color="1F4E78",
                    fill_type="solid"
                )

                cell.alignment = Alignment(
                    horizontal="center"
                )

            for column in ws.columns:

                max_length = max(
                    len(str(cell.value or ""))
                    for cell in column
                )

                ws.column_dimensions[
                    column[0].column_letter
                ].width = max_length + 4

            wb.save(filepath)

            messagebox.showinfo(
                "Succès",
                "Export Excel effectué avec succès !"
            )

        except Exception as exc:

            messagebox.showerror(
                "Erreur Excel",
                str(exc)
            )


    # ==========================================
    # 16. EXPORTER VERS PDF
    # ==========================================

    def export_pdf(self):

        try:

            stagiaires = list(
                self.collection.find(
                    {},
                    {"_id": 0}
                )
            )

            if not stagiaires:

                messagebox.showwarning(
                    "Export",
                    "Aucun stagiaire à exporter."
                )

                return

            filepath = filedialog.asksaveasfilename(
                defaultextension=".pdf",
                filetypes=[
                    ("Fichier PDF", "*.pdf")
                ],
                title="Enregistrer le fichier PDF"
            )

            if not filepath:
                return

            document = SimpleDocTemplate(
                filepath,
                pagesize=landscape(A4)
            )

            data = [
                [
                    "Nom",
                    "Email",
                    "Age",
                    "Ville",
                    "Filiere"
                ]
            ]

            for stagiaire in stagiaires:

                data.append([
                    str(stagiaire.get("nom", "")),
                    str(stagiaire.get("email", "")),
                    str(stagiaire.get("age", "")),
                    str(stagiaire.get("ville", "")),
                    str(stagiaire.get("filiere", ""))
                ])

            table = Table(
                data,
                repeatRows=1
            )

            table.setStyle(
                TableStyle([
                    (
                        "BACKGROUND",
                        (0, 0),
                        (-1, 0),
                        colors.HexColor("#1F4E78")
                    ),

                    (
                        "TEXTCOLOR",
                        (0, 0),
                        (-1, 0),
                        colors.white
                    ),

                    (
                        "FONTNAME",
                        (0, 0),
                        (-1, 0),
                        "Helvetica-Bold"
                    ),

                    (
                        "ALIGN",
                        (0, 0),
                        (-1, -1),
                        "CENTER"
                    ),

                    (
                        "GRID",
                        (0, 0),
                        (-1, -1),
                        0.5,
                        colors.grey
                    ),

                    (
                        "ROWBACKGROUNDS",
                        (0, 1),
                        (-1, -1),
                        [
                            colors.white,
                            colors.HexColor("#EAF2F8")
                        ]
                    ),

                    (
                        "PADDING",
                        (0, 0),
                        (-1, -1),
                        8
                    )
                ])
            )

            document.build([table])

            messagebox.showinfo(
                "Succès",
                "Export PDF effectué avec succès !"
            )

        except Exception as exc:

            messagebox.showerror(
                "Erreur PDF",
                str(exc)
            )


    # ==========================================
    # 17. FERMER LA CONNEXION
    # ==========================================

    def on_close(self):

        try:

            self.client.close()

        finally:

            self.destroy()


# ==========================================
# 18. LANCEMENT DU PROGRAMME
# ==========================================

if __name__ == "__main__":

    app = App()
    app.mainloop()
