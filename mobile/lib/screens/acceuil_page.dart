import 'package:material_ui/material_ui.dart';
import 'package:mobile/screens/auth_page.dart';

import 'package:mobile/theme/app_colors.dart';
import 'package:mobile/widgets/comparaison_row.dart';
import 'package:mobile/widgets/etape_row.dart';
import 'package:mobile/widgets/feature_card.dart';

//declaration de la classe qui heritera de statelesswidget (flutter la reconnais comme widget et l affichage est fixe)
class AcceuilPage extends StatelessWidget {
  // declare l ecran : un widget dont l affichage dont l affichage ne change pas tout seul
  const AcceuilPage({super.key});
  // contructeur: permet d ecrire pageacceuil() ailleurs dans le code

  @override
  //indique qu on redefinit la methode build de statelesswidget
  Widget build(BuildContext context) {
    // decrit ce que l ecran affiche et retourne un widget
    return Scaffold(
       // squelette de la page avec la couleur de fond de toute la page
      backgroundColor: AppColors.fond,
     // contenu de la page (safeArea evite la barre d etat)
    body: SafeArea(
      // rend le contenu defilable lorsque le contenu depasse l ecran
      child: SingleChildScrollView(
        // marge interieur ( L : left, T: top, R: right, B: bottom)
        padding: const EdgeInsets.fromLTRB(20, 32, 20, 40),
        // empile ses enfants du haut vers le bas
        child: Column(
          // etire ses enfant sur toute la largeur disponible
          crossAxisAlignment: CrossAxisAlignment.stretch,
          // liste des widget empiler dans la colonne
          children: [
            Center(
              child: Image.asset(
                'assets/images/mecapilot-logo-512.png',
                //largeur u logo en pixel, la hauteru s adapte
                width: 192,
              ),
            ),
            // espace vite de 12px entre le logo et le slogan
            const SizedBox(height: 12,),
            // affichage du slogan
            const Text('Votre véhicule entre de bonnes mains, et vous gardez le controle', 
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 14,
              fontWeight:  FontWeight.w500,
              color: AppColors.textSecondaire,
            ),
            ),
            // espace de 24px avant la prochaine case
            const SizedBox(height: 24),
            Container(
              padding: EdgeInsets.all(20),
              decoration: 
                BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(color: AppColors.bordure),
                  boxShadow: [
                    BoxShadow(
                      color: Color(0x0F123A8F),
                      blurRadius: 20,
                      offset: Offset(0, 4)
                    )
                  ]),
                
              child: Column(
               crossAxisAlignment: CrossAxisAlignment.start,
               children: [
                Text('Qui somme nous?', 
                style: TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.bold,
                  color: AppColors.bleu,
                ),
                ),
                SizedBox(height: 8),
                Text('Un garage qui travaille en toute transparence : devis ecrit, suivi de la reparation et historique complet de votre vehicule, depuis votre telephone.',
                 style: TextStyle(
                  fontSize: 14,
                  height: 1.6,
                  color: AppColors.textSecondaire,
                 )),
               ],
              ),
            ),
            SizedBox(height: 32),
            const Text(
              'Ce que vous pouvez faire',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                color: AppColors.text,
              ),
            ),
            const SizedBox(height: 16,),
            const FeatureCard(
              icone: Icons.calendar_month_outlined,
               titre: 'Prendre un rendez-vous',
                description: 'Choisissez un créneau libre pour votre vidange, vos freins et un diagnostic.',
              ),
            const SizedBox(height: 16,),
            const FeatureCard(
              icone: Icons.task_alt_outlined,
                titre: 'Valider votre devis',
                description: 'Recevez un devis PDF detaillé et acceptez-le en un geste.'
              ),
            const SizedBox(height: 12,),
            const FeatureCard(
              icone: Icons.photo_camera_outlined,
              titre: 'Suivre la reparation',
              description: 'Statut en direct et photos publiées par le mecanicien.'
            ),
            const SizedBox(height: 12,),
            const FeatureCard(
              icone: Icons.smartphone_outlined,
               titre: 'Payer par MoMo',
                description: 'MTN MoMo ou Orange Money, avec la facture et recu en PDF.',
              ),
            const SizedBox(height: 12,),
            const FeatureCard(
              icone: Icons.notifications_none_outlined,
               titre: 'Ne rien oublier',
                description: 'Rappels de vidange, d\'assurance et de visite technique.',
              ),
            const SizedBox(height: 32,),
            const Text('Ce qui change pour vous',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
              color: AppColors.text,
            ),
          ),
            const SizedBox(height: 14,),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 16),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(16),
                border: Border.all(color: AppColors.bordure),
                boxShadow: const[
                  BoxShadow(
                    color: Color(0x0F123A8F),
                    blurRadius: 20,
                    offset: Offset(0, 4),
                  ),
          ],
              ),
              child: Column(
                children: [
                  const ComparaisonRow(
                    avant: 'Devis donné al\'oral',
                    apres: 'Devis ecrit en PDF',
                  ),
                  const Divider(height: 1, color: AppColors.bordure,),
                  const ComparaisonRow(
                    avant: 'Aucune nouvelle du vehicule',
                    apres: 'Suiv et photos en direct',
                  ),
                  const Divider(height: 1, color:  AppColors.bordure,),
                  const ComparaisonRow(
                    avant: 'Carnet papier',
                    apres: 'Historique toujouurs a portée',
                  ),
                ],
              ),
            ),
            SizedBox(height: 32,),
            const Text('Comment cela marche t-il ?',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
              color: AppColors.text,
            ),
            ),
            const SizedBox(height: 14,),
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(16),
                border: Border.all(color: AppColors.bordure),
                boxShadow: const [
                    BoxShadow(
                      color: Color(0x0F123A8F),
                      blurRadius: 20,
                      offset: Offset(0, 4),
                    ),
                ],
              ),
              child: Column(
                children: [
                  const EtapeRow(
                    numero: '1',
                     texte: 'Créer votre compte et ajouter un votre vehicule',
                  ),
                  const SizedBox(height: 16,),
                  const EtapeRow(
                    numero: '2',
                    texte: 'Réserver, déposer, valider le devis',
                  ),
                  const SizedBox(height: 16,),
                  const EtapeRow(
                    numero: '3',
                    texte: 'Suivre, payer, récupérer votre vehicule',
                  ),
                ],
              ),
            ),
            const SizedBox(height: 32,),
            Text( 'Pret a simplifier l\'entretien de votre vehicule ? ',
              textAlign: TextAlign.center,
              style: TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w600,
                color: AppColors.text,
              ),
              ),
              const SizedBox(height: 16,),
              Row(
                children: [
                  Expanded(
                    child: ElevatedButton(
                        onPressed: () {
                           Navigator.push(
                          context, 
                          MaterialPageRoute(builder: (context) => const AuthPage(ongletInitial: 1,)),
                          );
                        },
                        style: ElevatedButton.styleFrom(
                          backgroundColor: AppColors.bleu,
                          foregroundColor: Colors.white,
                        elevation: 0,
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                          ),
                        textStyle:  const TextStyle(
                          fontSize: 14,
                          fontWeight: FontWeight.bold,
                          ),
                        ) ,
                        child: const Text('S\'inscrire'),
                        ),
                      ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: OutlinedButton(
                      onPressed: () {
                        Navigator.push(
                          context, 
                          MaterialPageRoute(builder: (context) => const AuthPage()),
                          );
                      },
                      style: OutlinedButton.styleFrom(
                        backgroundColor: Colors.white,
                        side: BorderSide(color: Color(0x4D123A8F),
                        ),
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                        textStyle: const TextStyle(
                          fontSize: 14,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      child: const Text('Se connecter'),
                      ),
                      ),
                ]
               
              )
          ],
        ),
      ),
      ),
       );
  }
}