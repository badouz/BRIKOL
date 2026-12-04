"""Regenerate the student task brief (requires: python -m pip install reportlab)."""

from pathlib import Path

from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import mm
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import (
    BaseDocTemplate,
    Frame,
    KeepTogether,
    PageBreak,
    PageTemplate,
    Paragraph,
    Spacer,
    Table,
    TableStyle,
)


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "docs" / "BRIKOL-taches-etudiants.pdf"
FONT_DIR = Path("C:/Windows/Fonts")
pdfmetrics.registerFont(TTFont("Arial", str(FONT_DIR / "arial.ttf")))
pdfmetrics.registerFont(TTFont("Arial-Bold", str(FONT_DIR / "arialbd.ttf")))
pdfmetrics.registerFont(TTFont("Arial-Italic", str(FONT_DIR / "ariali.ttf")))
pdfmetrics.registerFontFamily("Arial", normal="Arial", bold="Arial-Bold", italic="Arial-Italic", boldItalic="Arial-Bold")

GREEN = colors.HexColor("#286548")
DEEP = colors.HexColor("#174833")
LIME = colors.HexColor("#D6ED76")
INK = colors.HexColor("#17241E")
MUTED = colors.HexColor("#65746B")
SAND = colors.HexColor("#F6F5EF")
LINE = colors.HexColor("#E3E9DF")
PALE = colors.HexColor("#EDF3EA")

styles = getSampleStyleSheet()
styles.add(ParagraphStyle(name="CoverKicker", fontName="Arial-Bold", fontSize=10, leading=14, textColor=GREEN, spaceAfter=12, tracking=1.3))
styles.add(ParagraphStyle(name="CoverTitle", fontName="Arial-Bold", fontSize=39, leading=43, textColor=INK, spaceAfter=14))
styles.add(ParagraphStyle(name="CoverSub", fontName="Arial", fontSize=15, leading=22, textColor=MUTED, spaceAfter=20))
styles.add(ParagraphStyle(name="Section", fontName="Arial-Bold", fontSize=21, leading=26, textColor=INK, spaceBefore=8, spaceAfter=12, keepWithNext=True))
styles.add(ParagraphStyle(name="Intro", fontName="Arial", fontSize=10, leading=15, textColor=MUTED, spaceAfter=10))
styles.add(ParagraphStyle(name="TaskTitle", fontName="Arial-Bold", fontSize=13, leading=17, textColor=INK, spaceAfter=5))
styles.add(ParagraphStyle(name="TaskBody", fontName="Arial", fontSize=9, leading=13, textColor=INK, spaceAfter=4))
styles.add(ParagraphStyle(name="Small", fontName="Arial", fontSize=8, leading=11, textColor=MUTED))
styles.add(ParagraphStyle(name="Label", fontName="Arial-Bold", fontSize=8, leading=11, textColor=GREEN, spaceBefore=3))
styles.add(ParagraphStyle(name="TableHead", fontName="Arial-Bold", fontSize=9, leading=12, textColor=colors.white))
styles.add(ParagraphStyle(name="TableBody", fontName="Arial", fontSize=8.5, leading=12, textColor=INK))
styles.add(ParagraphStyle(name="Callout", fontName="Arial-Bold", fontSize=11, leading=16, textColor=DEEP))


class BriefDocTemplate(BaseDocTemplate):
    def __init__(self, filename):
        super().__init__(filename, pagesize=A4, leftMargin=19 * mm, rightMargin=19 * mm, topMargin=22 * mm, bottomMargin=19 * mm, title="BRIKOL - Tâches étudiantes", author="BRIKOL")
        frame = Frame(self.leftMargin, self.bottomMargin, self.width, self.height, id="main", leftPadding=0, rightPadding=0, topPadding=0, bottomPadding=0)
        self.addPageTemplates(PageTemplate(id="all", frames=frame, onPage=self.draw_chrome))

    def draw_chrome(self, canvas, doc):
        canvas.saveState()
        width, height = A4
        canvas.setFillColor(GREEN)
        canvas.rect(0, height - 5 * mm, width, 5 * mm, stroke=0, fill=1)
        if doc.page > 1:
            canvas.setFont("Arial-Bold", 8)
            canvas.setFillColor(GREEN)
            canvas.drawString(19 * mm, height - 14 * mm, "BRIKOL  /  MISSIONS ÉTUDIANTES")
        canvas.setStrokeColor(LINE)
        canvas.line(19 * mm, 14 * mm, width - 19 * mm, 14 * mm)
        canvas.setFont("Arial", 8)
        canvas.setFillColor(MUTED)
        canvas.drawString(19 * mm, 9 * mm, "Laravel 12 · Blade · Sans npm ni React")
        canvas.drawRightString(width - 19 * mm, 9 * mm, f"{doc.page}")
        canvas.restoreState()


def P(text, style="TaskBody"):
    return Paragraph(text, styles[style])


def bullets(lines):
    return "<br/>".join(f"&#8226;&nbsp; {line}" for line in lines)


def task_card(code, title, goal, work, done, dependency="Tâche individuelle"):
    content = [
        P(f'<font color="#286548">{code} &nbsp; / &nbsp; {dependency.upper()}</font>', "Label"),
        P(title, "TaskTitle"),
        P(f"<b>Objectif.</b> {goal}", "TaskBody"),
        P(f"<b>À réaliser.</b><br/>{bullets(work)}", "TaskBody"),
        P(f"<b>Livrable attendu.</b> {done}", "TaskBody"),
    ]
    card = Table([[content]], colWidths=[172 * mm])
    card.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.white),
        ("BOX", (0, 0), (-1, -1), 0.65, LINE),
        ("LINEBEFORE", (0, 0), (0, -1), 3, GREEN),
        ("LEFTPADDING", (0, 0), (-1, -1), 12),
        ("RIGHTPADDING", (0, 0), (-1, -1), 12),
        ("TOPPADDING", (0, 0), (-1, -1), 9),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 8),
    ]))
    return KeepTogether([card, Spacer(1, 8)])


tasks = [
    ("T02", "Comptes, rôles et profils", "Permettre à chaque personne d'utiliser le bon espace.", ["Conserver l'inscription et la connexion par e-mail.", "Distinguer client, artisan et administrateur avec des permissions serveur.", "Créer le parcours d'inscription artisan avec le statut « en attente ».", "Compléter l'espace personnel et protéger les routes."], "Parcours d'accès par rôle, vues Blade et documentation des accès.", "Dépend de T01"),
    ("T03", "Catégories dans l'administration", "Donner à l'administrateur le contrôle du catalogue des métiers.", ["Créer les écrans liste, ajout, modification et désactivation.", "Gérer les libellés français et arabe, l'icône et l'ordre d'affichage.", "Valider les données et protéger les actions par rôle."], "CRUD Blade des catégories, validations et exemples de données.", "Dépend de T01"),
    ("T04", "Annuaire et recherche d'artisans", "Aider un client à trouver un artisan local pertinent.", ["Afficher les artisans validés par catégorie.", "Rechercher par métier, nom et quartier.", "Ajouter des filtres simples : note, disponibilité et tarif si disponibles.", "Gérer les résultats vides et la pagination."], "Page d'annuaire responsive avec recherche et filtres fonctionnels.", "Dépend de T01"),
    ("T05", "Fiche artisan et services", "Présenter clairement les informations utiles avant un contact.", ["Créer la fiche publique avec métier, description, expérience et quartiers.", "Lister les services, tarifs indicatifs ou mention « sur devis ».", "Ajouter l'affichage des photos du profil et des réalisations.", "Ne jamais afficher un artisan en attente comme validé."], "Fiche artisan Blade reliée aux données et règles de visibilité.", "Dépend de T01"),
    ("T06", "Demande de réservation client", "Permettre au client connecté d'expliquer son besoin à un artisan.", ["Construire un formulaire court : service, description, quartier, adresse et créneau.", "Valider les champs et enregistrer la demande au statut « en attente ».", "Afficher une confirmation et l'historique des demandes du client.", "Vérifier qu'un client ne consulte que ses propres demandes."], "Parcours Blade de création et suivi d'une demande.", "Dépend de T01, T04 et T05"),
    ("T07", "Gestion des demandes par l'artisan", "Donner à l'artisan un moyen clair de traiter les demandes reçues.", ["Lister les demandes à venir et leurs détails essentiels.", "Permettre accepter, refuser, proposer un autre créneau et terminer.", "Contrôler les transitions de statut côté serveur.", "Afficher au client le statut actualisé."], "Tableau de bord artisan et historique des statuts.", "Dépend de T01 et T06"),
    ("T08", "Tableau de bord et validation admin", "Fournir une vue de pilotage simple à une personne non technique.", ["Afficher les comptes, artisans en attente et demandes récentes.", "Valider ou suspendre un profil artisan et gérer le badge vérifié.", "Afficher des indicateurs calculés depuis la base, pas des nombres codés en dur.", "Protéger toutes les actions avec le rôle administrateur."], "Écrans de synthèse et de modération du back-office.", "Dépend de T01 et T02"),
    ("T09", "Ajout assisté et import CSV", "Aider un agent à inscrire des artisans sur le terrain.", ["Créer un formulaire court, confortable sur téléphone.", "Importer un CSV avec nom, téléphone, métier et quartier.", "Valider chaque ligne, signaler les erreurs et détecter les doublons par téléphone.", "Présenter un résumé avant de confirmer l'import."], "Module d'ajout et import avec rapport des lignes acceptées/refusées.", "Dépend de T01, T02 et T03"),
    ("T10", "Avis et modération", "Permettre un retour client fiable après une prestation terminée.", ["Autoriser un avis seulement après une réservation terminée appartenant au client.", "Enregistrer une note de 1 à 5 et un commentaire.", "Afficher les avis publiés et la moyenne sur la fiche artisan.", "Permettre à l'administration de masquer un avis signalé."], "Formulaire, affichage public et actions de modération.", "Dépend de T01, T05 et T06"),
    ("T11", "Notifications en arrière-plan", "Préparer des notifications fiables sans dépendre d'un compte externe.", ["Définir une interface de fournisseur de notification.", "Créer un job Laravel déclenché lors d'une nouvelle demande ou d'un changement d'état.", "Fournir un mode de démonstration qui écrit dans les logs ou une table locale.", "Tracer les succès et échecs; ne pas envoyer de vrais messages ni ajouter de secret au dépôt."], "Job et fournisseur simulé documentés, prêts à recevoir un fournisseur officiel plus tard.", "Dépend de T06 et T07"),
    ("T12", "Interface français / arabe et RTL", "Préparer une expérience lisible dans les deux langues du cahier des charges.", ["Rassembler les textes visibles dans les fichiers de langue Laravel.", "Ajouter une bascule français/arabe.", "Activer direction RTL et alignements adaptés en arabe.", "Vérifier les formulaires, navigation et vues mobile dans les deux sens."], "Écrans de base traduits et bascule de direction fonctionnelle.", "Tâche individuelle complémentaire"),
]


def build_pdf():
    OUTPUT.parent.mkdir(parents=True, exist_ok=True)
    doc = BriefDocTemplate(str(OUTPUT))
    story = []

    story.extend([Spacer(1, 24 * mm), P("BRIKOL  ·  BEN GUERIR", "CoverKicker"), P("Les missions<br/>des étudiants.", "CoverTitle"), P("Un parcours de développement Laravel pour construire, étape par étape, une plateforme locale de mise en relation entre clients et artisans.", "CoverSub")])
    cover = Table([[P("<font color='#D6ED76'>BASE TECHNIQUE</font><br/><font color='white'><b>Laravel 12 + Blade</b></font><br/><font color='white'>CSS classique &middot; SQLite/MySQL &middot; Aucun npm, React ou bundler requis</font>", "Callout")]], colWidths=[172 * mm], rowHeights=[29 * mm])
    cover.setStyle(TableStyle([("BACKGROUND", (0, 0), (-1, -1), DEEP), ("BOX", (0, 0), (-1, -1), 0, DEEP), ("LEFTPADDING", (0, 0), (-1, -1), 15), ("VALIGN", (0, 0), (-1, -1), "MIDDLE")]))
    story.extend([cover, Spacer(1, 14 * mm)])
    story.append(P("11 missions individuelles + 1 socle de données commun à toute la classe", "Callout"))
    story.append(Spacer(1, 6 * mm))
    story.append(P("Chaque étudiant réalise le socle de migrations, puis prend en charge une mission fonctionnelle distincte. Le code est partagé par branches Git et intégré après revue.", "Intro"))
    story.append(Spacer(1, 28 * mm))
    story.append(P("Document de travail étudiant · Version 1.0 · Décembre 2026", "Small"))
    story.append(PageBreak())

    story.extend([P("Comment travailler en équipe", "Section"), P("Le cahier des charges BRIKOL décrit un annuaire d'artisans de Ben Guerir, des comptes par rôle, des demandes de réservation et un back-office. Ces missions cadrent un premier parcours pédagogique; elles ne supposent pas que toutes les fonctions avancées du cahier soient déjà développées.", "Intro")])
    rows = [
        [P("RÈGLE", "TableHead"), P("CE QUE L'ÉTUDIANT FAIT", "TableHead")],
        [P("Socle commun", "TableBody"), P("Chaque étudiant réalise et exécute T01 sur sa branche. L'équipe compare les schémas, puis fusionne une seule version cohérente des migrations.", "TableBody")],
        [P("Mission individuelle", "TableBody"), P("L'enseignant attribue une mission différente à chaque étudiant (T02 à T12). Une personne est responsable de chaque mission.", "TableBody")],
        [P("Branche et push", "TableBody"), P("Créer <b>feature/task-TXX-nom-court</b>, faire des commits lisibles et pousser sa branche. Ouvrir une Pull Request vers main; ne pas pousser directement sur main.", "TableBody")],
        [P("Livraison", "TableBody"), P("Inclure les vues Blade, règles serveur, validations, documentation et vérifications adaptées à la mission. Aucun secret, numéro personnel ou donnée réelle dans Git.", "TableBody")],
    ]
    table = Table(rows, colWidths=[34 * mm, 138 * mm], repeatRows=1)
    table.setStyle(TableStyle([("BACKGROUND", (0, 0), (-1, 0), GREEN), ("BACKGROUND", (0, 1), (-1, -1), colors.white), ("GRID", (0, 0), (-1, -1), .5, LINE), ("VALIGN", (0, 0), (-1, -1), "TOP"), ("LEFTPADDING", (0, 0), (-1, -1), 9), ("RIGHTPADDING", (0, 0), (-1, -1), 9), ("TOPPADDING", (0, 0), (-1, -1), 8), ("BOTTOMPADDING", (0, 0), (-1, -1), 8)]))
    story.extend([table, Spacer(1, 12), P("T01 · Mission commune obligatoire — migrations", "Section")])
    common = task_card("TOUS", "Modèle de données MVP", "Créer une base relationnelle cohérente pour que les missions individuelles puissent travailler sur les mêmes entités.", ["Compléter users avec téléphone et rôle; prévoir villes et quartiers.", "Créer catégories, profils artisans, services et leurs relations.", "Créer réservations liées au client, à l'artisan et au service; prévoir les statuts sous forme de chaînes extensibles.", "Créer avis liés à une réservation; prévoir clés étrangères, index, contraintes d'unicité et suppressions cohérentes.", "Fournir des seeders de démonstration sans données personnelles réelles.", "Vérifier le schéma sur une base SQLite neuve et documenter la commande de migration."], "Migrations et seeders Laravel, schéma expliqué dans une courte note, et exécution reproductible sur base vide.", "OBLIGATOIRE POUR TOUS")
    story.append(common)
    story.append(P("Important : chaque étudiant fait l'exercice complet sur sa branche. À l'intégration, l'équipe conserve un seul jeu de migrations commun; elle ne fusionne pas plusieurs copies concurrentes des mêmes tables.", "Intro"))
    story.append(PageBreak())

    story.extend([P("Missions fonctionnelles individuelles", "Section"), P("Attribuer une mission distincte à chaque étudiant. Les prérequis indiquent les missions qui doivent être intégrées avant de pouvoir terminer le travail.", "Intro")])
    for index, (code, title, goal, work, done, dependency) in enumerate(tasks):
        story.append(task_card(code, title, goal, work, done, dependency))
        if index in (3, 7):
            story.append(PageBreak())
    story.append(PageBreak())
    story.extend([P("Critères de livraison", "Section"), P("Une mission est prête à être relue lorsque les points suivants sont visibles dans la Pull Request :", "Intro")])
    checklist = [
        "La branche part de main à jour et ne contient que le travail de cette mission.",
        "Les règles métier et permissions sont vérifiées côté serveur, pas seulement cachées dans Blade.",
        "Les formulaires valident les entrées et affichent clairement les erreurs en français.",
        "Les vues restent utilisables sur petit écran et ne requièrent ni npm ni React.",
        "Les données d'exemple sont fictives; les clés, mots de passe et numéros privés ne sont jamais commités.",
        "La Pull Request décrit le résultat, la manière de le vérifier et les limites connues.",
    ]
    story.append(P(bullets(checklist), "TaskBody"))
    story.append(Spacer(1, 10))
    note = Table([[P("Rappel technique", "Callout")], [P("Démarrage local : <b>composer install</b>, copier <b>.env.example</b> vers <b>.env</b>, <b>php artisan key:generate</b>, <b>php artisan migrate --seed</b>, puis <b>php artisan serve</b>. Les styles sont écrits en CSS classique dans les vues/layouts Blade.", "TaskBody")]], colWidths=[172 * mm])
    note.setStyle(TableStyle([("BACKGROUND", (0, 0), (-1, 0), PALE), ("BACKGROUND", (0, 1), (-1, -1), colors.white), ("BOX", (0, 0), (-1, -1), .6, LINE), ("LEFTPADDING", (0, 0), (-1, -1), 12), ("RIGHTPADDING", (0, 0), (-1, -1), 12), ("TOPPADDING", (0, 0), (-1, -1), 9), ("BOTTOMPADDING", (0, 0), (-1, -1), 9)]))
    story.append(note)

    doc.build(story)
    print(OUTPUT)


if __name__ == "__main__":
    build_pdf()
