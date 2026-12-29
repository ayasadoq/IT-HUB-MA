from pathlib import Path
from html import escape

parts = ['<svg xmlns="http://www.w3.org/2000/svg" width="1500" height="1300" viewBox="0 0 1500 1300">', '''
<defs>
  <marker id="arrow" markerWidth="9" markerHeight="9" refX="8" refY="4" orient="auto" markerUnits="strokeWidth"><path d="M0 0 L8 4 L0 8 Z" fill="#577089"/></marker>
</defs>
<rect width="1500" height="1300" fill="#101c2c"/>
<g font-family="Segoe UI,Arial,sans-serif">
''']

def label(x, y, text, size=16, color="#c5d3e3", weight=400):
    parts.append(f'<text x="{x}" y="{y}" font-size="{size}" fill="{color}" font-weight="{weight}">{escape(text)}</text>')

def band(y, h, title, subtitle, color):
    parts.append(f'<rect x="30" y="{y}" width="1440" height="{h}" rx="18" fill="#192a3d" stroke="#34495e"/>')
    parts.append(f'<rect x="30" y="{y+18}" width="5" height="{h-36}" rx="2" fill="{color}"/>')
    label(55, y+32, title, 21, color, 700)
    label(55, y+54, subtitle, 14)

def box(x, y, w, title, detail, color):
    parts.append(f'<rect x="{x}" y="{y}" width="{w}" height="68" rx="10" fill="#233a50" stroke="{color}" stroke-width="1.6"/>')
    label(x+12, y+27, title, 17, "#ffffff", 650)
    label(x+12, y+49, detail, 13, "#c5d3e3")

def arrow(points, dashed=False):
    coords = " ".join(f"{x},{y}" for x,y in points)
    dash = ' stroke-dasharray="6 5"' if dashed else ''
    parts.append(f'<polyline points="{coords}" fill="none" stroke="#7892ac" stroke-width="2" marker-end="url(#arrow)"{dash}/>')

label(35, 43, "IT-HUB-MA  /  Architecture DevOps", 32, "#ffffff", 700)
label(35, 72, "Livraison, exécution locale, supervision, reprise et cloud AWS", 17)
band(92, 220, "01  Livraison continue", "Jenkins orchestre les contrôles avant la mise à jour du cluster.", "#61b5ff")
for x,w,t,d in [(55,190,"GitHub","Branche surveillée"),(275,190,"Jenkins","Polling SCM"),(495,220,"SonarQube","Quality Gate"),(745,210,"Docker + PHP","Build et lint"),(985,205,"Trivy","CVE bloquantes + SBOM"),(1220,220,"Playwright","E2E + MySQL isolé")]:
    box(x,165,w,t,d,"#61b5ff")
for a,b in [(245,275),(465,495),(715,745),(955,985),(1190,1220)]:
    arrow([(a,199),(b,199)])
label(56, 275, "Déploiement après contrôles bloquants · image <build>-<commit> et variante Kustomize", 15)
band(340, 280, "02  Exécution Kubernetes", "Namespace it-hub · services, configuration, stockage persistant.", "#59d6a0")
for x,w,t,d in [(55,165,"Utilisateur","Navigateur"),(250,190,"Service web","NodePort 30080"),(470,225,"Deployment web","PHP / Apache"),(725,165,"Service db","DNS interne"),(920,235,"StatefulSet db","MySQL 8.0"),(1185,255,"PVC MySQL","Volume persistant")]:
    box(x,425,w,t,d,"#59d6a0")
for a,b in [(220,250),(440,470),(695,725),(890,920),(1155,1185)]:
    arrow([(a,459),(b,459)])
arrow([(1330,233),(1330,323),(580,323),(580,425)])
box(470,531,225,"Sondes HTTP","Live / Ready","#59d6a0")
box(725,531,255,"ConfigMap + Secrets","Variables des pods","#59d6a0")
arrow([(580,531),(580,493)],True)
arrow([(850,531),(850,510),(1030,510),(1030,493)],True)
arrow([(725,565),(710,565),(710,500),(650,500),(650,493)],True)
band(650, 220, "03  Observabilité", "Namespace monitoring · collecte des métriques, tableaux de bord et notifications.", "#c5a1ff")
for x,w,t,d in [(55,250,"Kubelet / KSM","Métriques des pods"),(340,230,"Prometheus","Collecte + règles"),(605,220,"Grafana","Visualisation"),(860,230,"Alertmanager","Routage des alertes"),(1125,315,"SMTP Gmail","Notifications par email")]:
    box(x,735,w,t,d,"#c5a1ff")
arrow([(305,769),(340,769)])
arrow([(570,758),(605,758)])
arrow([(455,803),(455,826),(975,826),(975,803)])
arrow([(1090,769),(1125,769)])
arrow([(1455,493),(1455,720),(180,720),(180,735)],True)
label(485, 850, "Prometheus évalue les règles et transmet les alertes.", 14)
band(900, 190, "04  Reprise et validation", "Sauvegarde locale et restauration dans un pod temporaire.", "#ffc875")
for x,w,t,d in [(55,280,"Script PowerShell","mysqldump transactionnel"),(390,300,"Archive SQL","Stockage local protégé"),(745,320,"MySQL temporaire","Restauration isolée"),(1120,320,"Vérification","Tables et nombres de lignes")]:
    box(x,980,w,t,d,"#ffc875")
for a,b in [(335,390),(690,745),(1065,1120)]:
    arrow([(a,1014),(b,1014)])
band(1110, 170, "05  Livraison AWS (sur demande)", "Infrastructure Terraform · même image que le cluster local.", "#ff9f6e")
for x,w,t,d in [(55,250,"Terraform","VPC, EKS, ECR, IAM"),(360,250,"Jenkins","DEPLOY_EKS activé"),(665,250,"Amazon ECR","Tags immuables"),(970,220,"Amazon EKS","Namespace it-hub-eks"),(1240,200,"Volume EBS","MySQL · gp3")]:
    box(x,1190,w,t,d,"#ff9f6e")
for a,b in [(610,665),(915,970),(1190,1240)]:
    arrow([(a,1224),(b,1224)])
parts.append('</g></svg>')
Path(__file__).with_name('architecture-it-hub-ma.svg').write_text(''.join(parts), encoding='utf-8')
